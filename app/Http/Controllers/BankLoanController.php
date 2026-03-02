<?php

namespace App\Http\Controllers;

use App\Models\BankLoan;
use App\Models\BankLoanTransaction;
use App\Models\CashBook;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BankLoanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $status = $request->get('status');
        $query = BankLoan::with('transactions')->orderByDesc('disbursement_date');
        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('loan_no', 'like', "%$q%")
                    ->orWhere('bank_name', 'like', "%$q%");
            });
        }
        
        if ($status === 'lunas') {
            // Lunas: Outstanding <= 0
            $query->whereRaw('(
                (SELECT COALESCE(SUM(amount),0) FROM bank_loan_transactions WHERE bank_loan_id = bank_loans.id AND type = "disbursement") - 
                (SELECT COALESCE(SUM(amount),0) FROM bank_loan_transactions WHERE bank_loan_id = bank_loans.id AND type = "repayment")
            ) <= 0');
            // Ensure disbursed > 0 to match view logic for "Lunas"
            $query->whereRaw('(SELECT COALESCE(SUM(amount),0) FROM bank_loan_transactions WHERE bank_loan_id = bank_loans.id AND type = "disbursement") > 0');
        } elseif ($status === 'belum_lunas') {
             // Belum Lunas: Outstanding > 0 OR (Outstanding <= 0 AND Disbursed = 0)
             // Simplified to Outstanding > 0 for now as Disbursed=0 is rare/edge case
            $query->whereRaw('(
                (SELECT COALESCE(SUM(amount),0) FROM bank_loan_transactions WHERE bank_loan_id = bank_loans.id AND type = "disbursement") - 
                (SELECT COALESCE(SUM(amount),0) FROM bank_loan_transactions WHERE bank_loan_id = bank_loans.id AND type = "repayment")
            ) > 0');
        } elseif ($status) {
            // Fallback for other statuses if manually entered
            $query->where('status', $status);
        }

        $loans = $query->paginate(10)->appends($request->query());
        return view('bank_loans.index', compact('loans','q','status'));
    }

    public function create()
    {
        $accounts = ChartOfAccount::orderBy('code')->get();
        
        // Defaults
        $defaultCashAccount = $accounts->firstWhere('code', '1-102'); // Rekening Utama
        $defaultLoanAccount = $accounts->firstWhere('code', '2-101'); // Hutang Bank

        // Generate automatic loan number BL-YYYYMMDD-XXXX
        $prefix = 'BL-' . now()->format('Ymd') . '-';
        $lastLoan = BankLoan::where('loan_no', 'like', $prefix . '%')->orderByDesc('loan_no')->first();
        $nextSeq = $lastLoan ? (int)substr($lastLoan->loan_no, -4) + 1 : 1;
        $loanNo = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        
        return view('bank_loans.create', compact('accounts', 'loanNo', 'defaultCashAccount', 'defaultLoanAccount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'loan_no' => ['required', 'string', 'max:50', 'unique:bank_loans,loan_no'],
            'bank_name' => ['required', 'string', 'max:100'],
            'principal_amount' => ['required', 'numeric', 'min:0'],
            'disbursement_date' => ['required', 'date'],
            'status' => ['nullable', 'string'],
            'cash_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'loan_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['status'] = $data['status'] ?? 'active';
        
        // Add current time to disbursement date for BankLoan record
        $disbursementDate = \Carbon\Carbon::parse($data['disbursement_date']);
        if ($disbursementDate->isToday()) {
            $disbursementDate->setTimeFrom(now());
        } else {
            // For past dates, default to 00:00 or maybe noon? Or just keep date only.
            // If user wants "accurate time" for past dates, they can't provide it via date input.
            // But let's at least capture creation time if it's today.
            // For older dates, 00:00 is technically correct as per input.
            // However, to avoid "00:00" looking like a bug, maybe we can default to 09:00?
            // Or just leave it. The user complains about 00:00 likely for recent entries.
        }
        $data['disbursement_date'] = $disbursementDate;

        $loan = BankLoan::create($data);

        // Auto-create Disbursement Transaction
        if ($data['status'] === 'active' && $data['principal_amount'] > 0) {
            // Use the same date with time component
            $txDate = $disbursementDate;
            
            $tx = BankLoanTransaction::create([
                'bank_loan_id' => $loan->id,
                'transaction_date' => $txDate,
                'type' => 'disbursement',
                'amount' => $data['principal_amount'],
                'notes' => 'Pencairan Pinjaman Awal',
            ]);

            // Create CashBook Entry (Cash In)
            CashBook::create([
                'transaction_date' => $txDate,
                'category' => 'cash_in',
                'source_type' => 'bank_loan_tx',
                'source_id' => $tx->id,
                'account_id' => $loan->loan_account_id, // Liability Account
                'cash_account_id' => $loan->cash_account_id, // Cash Account
                'amount' => $data['principal_amount'],
                'currency' => 'IDR',
                'notes' => 'Pencairan Pinjaman ' . $loan->loan_no,
            ]);

            // Create Journal Entry
            $entry = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $txDate,
                'description' => 'Bank Loan ' . $loan->loan_no . ' Disbursement',
                'source_type' => 'bank_loan_tx',
                'source_id' => $tx->id,
            ]);

            // Debit: Cash (Asset)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $loan->cash_account_id,
                'debit' => $data['principal_amount'],
                'credit' => 0,
                'memo' => 'Pencairan kas pinjaman',
            ]);

            // Credit: Bank Loan (Liability)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $loan->loan_account_id,
                'debit' => 0,
                'credit' => $data['principal_amount'],
                'memo' => 'Kenaikan hutang bank',
            ]);
        }

        return redirect()->route('bank-loans.index')->with('success', 'Data pinjaman berhasil ditambahkan!');
    }

    public function show(BankLoan $bank_loan)
    {
        $bank_loan->load('transactions');
        $txIds = $bank_loan->transactions->pluck('id')->all();
        $journalsByTxId = JournalEntry::query()
            ->where('source_type', 'bank_loan_tx')
            ->whereIn('source_id', $txIds)
            ->get()
            ->keyBy('source_id');

        return view('bank_loans.show', compact('bank_loan', 'journalsByTxId'));
    }

    public function print(BankLoan $bank_loan)
    {
        $bank_loan->load('transactions');
        return view('bank_loans.print', compact('bank_loan'));
    }

    public function downloadPdf(BankLoan $bank_loan)
    {
        $bank_loan->load('transactions');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('bank_loans.pdf', compact('bank_loan'));
        $pdf->setPaper('A5', 'portrait');
        return $pdf->download('struk-pembayaran-'.$bank_loan->loan_no.'.pdf');
    }

    public function edit(BankLoan $bank_loan)
    {
        $accounts = ChartOfAccount::orderBy('code')->get();
        return view('bank_loans.edit', compact('bank_loan','accounts'));
    }

    public function update(Request $request, BankLoan $bank_loan)
    {
        $data = $request->validate([
            'loan_no' => ['required', 'string', 'max:50', 'unique:bank_loans,loan_no,' . $bank_loan->id],
            'bank_name' => ['required', 'string', 'max:100'],
            'principal_amount' => ['required', 'numeric', 'min:0'],
            'disbursement_date' => ['required', 'date'],
            'status' => ['nullable', 'string'],
            'cash_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'loan_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'notes' => ['nullable', 'string'],
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($data, $bank_loan) {
            // Update Bank Loan
            $bank_loan->update($data);

            // Update Disbursement Transaction (amount and date)
            $disbursementTx = $bank_loan->transactions()->where('type', 'disbursement')->first();
            if ($disbursementTx) {
                // Keep existing time component if date changes
                $txDate = \Carbon\Carbon::parse($data['disbursement_date']);
                $existingTxDate = \Carbon\Carbon::parse($disbursementTx->transaction_date);
                $txDate->setTimeFrom($existingTxDate);

                $disbursementTx->update([
                    'amount' => $data['principal_amount'],
                    'transaction_date' => $txDate,
                ]);

                // Update related CashBook
                $cashBook = CashBook::where([
                    'source_type' => 'bank_loan_tx',
                    'source_id' => $disbursementTx->id,
                ])->first();

                if ($cashBook) {
                    $cashBook->update([
                        'amount' => $data['principal_amount'],
                        'transaction_date' => $txDate,
                        'cash_account_id' => $data['cash_account_id'] ?? $cashBook->cash_account_id,
                        'account_id' => $data['loan_account_id'] ?? $cashBook->account_id,
                    ]);
                }

                // Update related JournalEntry
                $journal = JournalEntry::where([
                    'source_type' => 'bank_loan_tx',
                    'source_id' => $disbursementTx->id,
                ])->first();

                if ($journal) {
                    $journal->update([
                        'entry_date' => $txDate,
                        'description' => 'Bank Loan ' . $data['loan_no'] . ' Disbursement',
                    ]);

                    // Update Journal Lines (Debit Cash, Credit Liability)
                    // We need to re-create lines or update them carefully. 
                    // Simpler to delete and re-create since we know the structure for disbursement.
                    JournalEntryLine::where('journal_entry_id', $journal->id)->delete();

                    // Debit: Cash (Asset)
                    JournalEntryLine::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $data['cash_account_id'],
                        'debit' => $data['principal_amount'],
                        'credit' => 0,
                        'memo' => 'Pencairan kas pinjaman',
                    ]);

                    // Credit: Bank Loan (Liability)
                    JournalEntryLine::create([
                        'journal_entry_id' => $journal->id,
                        'account_id' => $data['loan_account_id'],
                        'debit' => 0,
                        'credit' => $data['principal_amount'],
                        'memo' => 'Kenaikan hutang bank',
                    ]);
                }
            }

            return redirect()->route('bank-loans.show', $bank_loan)->with('success', 'Data pinjaman dan laporan terkait berhasil diperbarui!');
        });
    }

    public function destroy(BankLoan $bank_loan)
    {
        // 1. Ambil semua transaksi terkait pinjaman ini
        $transactions = $bank_loan->transactions;

        foreach ($transactions as $tx) {
            // 2. Hapus data CashBook yang bersumber dari transaksi ini
            CashBook::where([
                'source_type' => 'bank_loan_tx',
                'source_id' => $tx->id,
            ])->delete();

            // 3. Hapus data JournalEntry yang bersumber dari transaksi ini
            // (JournalEntryLine akan terhapus otomatis via cascade database jika ada foreign key, 
            // tapi JournalEntry itu sendiri perlu dihapus manual jika tidak ada cascade dari bank_loan_tx -> journal_entries)
            // Cek JournalEntry relation... biasanya JournalEntry punya source_type/id.
            $journal = JournalEntry::where([
                'source_type' => 'bank_loan_tx',
                'source_id' => $tx->id,
            ])->first();

            if ($journal) {
                // Hapus baris jurnal dulu (jika tidak cascade)
                JournalEntryLine::where('journal_entry_id', $journal->id)->delete();
                $journal->delete();
            }
        }

        // 4. Hapus Bank Loan (Transactions akan terhapus via cascade database)
        $bank_loan->delete();

        return redirect()->route('bank-loans.index')->with('success', 'Data pinjaman dan seluruh laporan terkait berhasil dihapus bersih.');
    }

    public function storeTransaction(Request $request, BankLoan $bank_loan)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'type' => ['required', 'string', 'in:disbursement,repayment'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        if (($bank_loan->cash_account_id ?? null) === null ||
            ($bank_loan->loan_account_id ?? null) === null) {
            return back()->withErrors(['mapping' => 'Mapping akun kas/hutang belum diatur'])->withInput();
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($data, $bank_loan) {
            // Add time component
            $txDate = \Carbon\Carbon::parse($data['transaction_date']);
            $txDate->setTimeFrom(now());

            $tx = BankLoanTransaction::create([
                'bank_loan_id' => $bank_loan->id,
                'transaction_date' => $txDate,
                'type' => $data['type'],
                'amount' => $data['amount'],
                'notes' => $data['notes'] ?? null,
            ]);
            
            // Only create accounting records (CashBook, Journal) for Disbursement
            if ($data['type'] === 'disbursement') {
                $counterAccountId = $bank_loan->cash_account_id;
                
                CashBook::create([
                    'transaction_date' => $txDate,
                    'category' => 'cash_in',
                    'source_type' => 'bank_loan_tx',
                    'source_id' => $tx->id,
                    'account_id' => $bank_loan->loan_account_id, // Liability Account
                    'cash_account_id' => $counterAccountId, // Cash Account
                    'amount' => $data['amount'],
                    'currency' => 'IDR',
                    'notes' => 'Pencairan ' . $bank_loan->loan_no,
                ]);
                
                $entry = JournalEntry::create([
                    'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                    'entry_date' => $txDate,
                    'description' => 'Bank Loan ' . $bank_loan->loan_no . ' Disbursement',
                    'source_type' => 'bank_loan_tx',
                    'source_id' => $tx->id,
                ]);

                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $bank_loan->cash_account_id,
                    'debit' => $data['amount'],
                    'credit' => 0,
                    'memo' => 'Pencairan kas',
                ]);
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $bank_loan->loan_account_id,
                    'debit' => 0,
                    'credit' => $data['amount'],
                    'memo' => 'Kenaikan hutang bank',
                ]);
            }
            // Repayment is now purely administrative (no CashBook/Journal impact)
            
            return redirect()->route('bank-loans.show', $bank_loan)->with('success', 'Transaksi berhasil disimpan!');
        });
    }

    public function destroyTransaction(BankLoan $bank_loan, BankLoanTransaction $transaction)
    {
        CashBook::where([
            'source_type' => 'bank_loan_tx',
            'source_id' => $transaction->id,
        ])->delete();
        JournalEntry::where([
            'source_type' => 'bank_loan_tx',
            'source_id' => $transaction->id,
        ])->delete();
        $transaction->delete();
        return redirect()->route('bank-loans.show', $bank_loan)->with('success', 'Transaksi berhasil dihapus!');
    }
}
