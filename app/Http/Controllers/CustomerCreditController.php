<?php

namespace App\Http\Controllers;

use App\Models\CustomerCredit;
use App\Models\CreditApplication;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\CashBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerCreditController extends Controller
{
    public function index(Request $request)
    {
        $customer_id = $request->get('customer_id');
        $type = $request->get('type');
        $applied = $request->get('applied');
        $query = CustomerCredit::with(['customer', 'applications'])->orderByDesc('credit_date');
        if ($customer_id) $query->where('customer_id', $customer_id);
        if ($type) $query->where('type', $type);
        if ($applied !== null && $applied !== '') $query->where('is_applied', (bool)$applied);
        $credits = $query->paginate(10)->appends($request->query());
        $customers = Customer::orderBy('name')->get();
        return view('customer_credits.index', compact('credits','customers','customer_id','type','applied'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        // Asset accounts for receiving money (Cash/Bank)
        $assetAccounts = ChartOfAccount::where('type', 'asset')->orderBy('code')->get();
        // Liability accounts for recording the credit (Customer Deposit)
        $liabilityAccounts = ChartOfAccount::where('type', 'liability')->orderBy('code')->get();
        return view('customer_credits.create', compact('customers', 'assetAccounts', 'liabilityAccounts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'credit_date' => ['required', 'date'],
            'type' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'], // Liability Account
            'asset_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'], // Asset Account (Cash/Bank)
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['is_applied'] = false;

        // Tambahkan waktu sekarang ke tanggal credit_date agar tidak 00:00
        // Jika user memilih hari ini, gunakan jam sekarang.
        // Jika user memilih hari lain, tetap gunakan jam sekarang atau set ke jam kerja?
        // Amannya gunakan jam sekarang untuk mencerminkan kapan input dilakukan, tapi tanggal tetap sesuai input user.
        $transactionDate = \Carbon\Carbon::parse($data['credit_date'])->setTimeFrom(now());

        return DB::transaction(function () use ($data, $transactionDate) {
            $credit = CustomerCredit::create($data);

            // Create CashBook Entry (Cash In)
            // Fix: Use correct field mapping. 'account_id' in CashBook is the account that receives the money (Asset), 
            // or the source? Usually account_id refers to the classification account.
            // For Cash In:
            // account_id = Account that explains the income (here: Liability/Customer Deposit Account)
            // cash_account_id = Account where money is stored (Asset/Cash/Bank)
            
            CashBook::create([
                'transaction_date' => $transactionDate,
                'category' => 'cash_in',
                'source_type' => 'customer_credit',
                'source_id' => $credit->id,
                'account_id' => $data['account_id'], // Liability Account (Credit side)
                'cash_account_id' => $data['asset_account_id'], // Asset Account (Debit side)
                'amount' => $data['amount'],
                'currency' => 'IDR',
                'notes' => 'Deposit/Bon Customer: ' . ($data['notes'] ?? '-'),
            ]);

            // Create Journal Entry
            $entry = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $data['credit_date'], // Jurnal biasanya per tanggal saja, tapi bisa juga pakai datetime
                'description' => 'Deposit/Bon Customer: ' . ($data['notes'] ?? '-'),
                'source_type' => 'customer_credit',
                'source_id' => $credit->id,
            ]);

            // Debit: Asset (Cash/Bank)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $data['asset_account_id'],
                'debit' => $data['amount'],
                'credit' => 0,
                'memo' => 'Penerimaan Deposit/Bon',
            ]);

            // Credit: Liability (Customer Deposit)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $data['account_id'],
                'debit' => 0,
                'credit' => $data['amount'],
                'memo' => 'Kewajiban Deposit/Bon',
            ]);

            return redirect()->route('customer-credits.index')->with('success', 'Bon Customer berhasil disimpan.');
        });
    }

    public function show(CustomerCredit $customer_credit)
    {
        $customer_credit->load(['customer', 'applications.sale']);
        return view('customer_credits.show', compact('customer_credit'));
    }

    public function edit(CustomerCredit $customer_credit)
    {
        if ($customer_credit->applications()->exists()) {
            return redirect()->route('customer-credits.index');
        }
        $customers = Customer::orderBy('name')->get();
        return view('customer_credits.edit', compact('customer_credit','customers'));
    }

    public function update(Request $request, CustomerCredit $customer_credit)
    {
        if ($customer_credit->applications()->exists()) {
            return redirect()->route('customer-credits.index')->with('error', 'Bon Customer tidak dapat diubah karena sudah digunakan.');
        }
        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'credit_date' => ['required', 'date'],
            'type' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        return DB::transaction(function () use ($data, $customer_credit) {
            $customer_credit->update($data);

            // Update CashBook
            $cashBook = CashBook::where('source_type', 'customer_credit')
                ->where('source_id', $customer_credit->id)
                ->first();
            
            if ($cashBook) {
                // Preserve time from existing cashbook entry or use created_at/now
                $existingDate = \Carbon\Carbon::parse($cashBook->transaction_date);
                $newTransactionDate = \Carbon\Carbon::parse($data['credit_date']);
                
                // If existing time is not 00:00, keep it. Otherwise try created_at, else now.
                if ($existingDate->format('H:i') !== '00:00') {
                    $newTransactionDate->setTimeFrom($existingDate);
                } else {
                    $createdAt = \Carbon\Carbon::parse($customer_credit->created_at);
                    if ($createdAt->format('H:i') !== '00:00') {
                         $newTransactionDate->setTimeFrom($createdAt);
                    } else {
                         $newTransactionDate->setTimeFrom(now());
                    }
                }

                $cashBook->update([
                    'transaction_date' => $newTransactionDate,
                    'amount' => $data['amount'],
                    'notes' => 'Deposit/Bon Customer: ' . $data['notes'],
                ]);
            }

            // Update JournalEntry
            $journalEntry = JournalEntry::where('source_type', 'customer_credit')
                ->where('source_id', $customer_credit->id)
                ->first();

            if ($journalEntry) {
                // Apply same time logic to JournalEntry
                $journalDate = isset($newTransactionDate) ? $newTransactionDate : \Carbon\Carbon::parse($data['credit_date'])->setTimeFrom(now());

                $journalEntry->update([
                    'entry_date' => $journalDate,
                    'description' => 'Deposit/Bon Customer: ' . ($data['notes'] ?? '-'),
                ]);

                // Update Debit Line (Asset)
                JournalEntryLine::where('journal_entry_id', $journalEntry->id)
                    ->where('debit', '>', 0)
                    ->update(['debit' => $data['amount']]);

                // Update Credit Line (Liability)
                JournalEntryLine::where('journal_entry_id', $journalEntry->id)
                    ->where('credit', '>', 0)
                    ->update(['credit' => $data['amount']]);
            }

            return redirect()->route('customer-credits.index')->with('success', 'Bon Customer berhasil diperbarui.');
        });
    }

    public function destroy(CustomerCredit $customer_credit)
    {
        if ($customer_credit->applications()->exists()) {
            return redirect()->route('customer-credits.index')->with('error', 'Bon Customer tidak dapat dihapus karena sudah digunakan.');
        }
        
        return DB::transaction(function () use ($customer_credit) {
            // Delete CashBook
            CashBook::where('source_type', 'customer_credit')
                ->where('source_id', $customer_credit->id)
                ->delete();

            // Delete JournalEntry
            $journalEntry = JournalEntry::where('source_type', 'customer_credit')
                ->where('source_id', $customer_credit->id)
                ->first();
            
            if ($journalEntry) {
                JournalEntryLine::where('journal_entry_id', $journalEntry->id)->delete();
                $journalEntry->delete();
            }

            $customer_credit->delete();
            return redirect()->route('customer-credits.index')->with('success', 'Bon Customer berhasil dihapus.');
        });
    }

    public function applyForm(CustomerCredit $customer_credit)
    {
        $sales = Sale::where('customer_id', $customer_credit->customer_id)->orderByDesc('sale_date')->limit(20)->get();
        $applied_sum = $customer_credit->applications()->sum('amount_applied');
        $remaining_credit = max(0, (float)$customer_credit->amount - (float)$applied_sum);
        return view('customer_credits.apply', compact('customer_credit','sales','remaining_credit'));
    }

    public function apply(Request $request, CustomerCredit $customer_credit)
    {
        $data = $request->validate([
            'sale_number' => ['required', 'string'],
            'amount_applied' => ['required', 'numeric', 'min:0.01'],
        ]);
        
        $sale = Sale::where('number', $data['sale_number'])->first();
        if (!$sale) {
            return back()->withErrors(['sale_number' => 'Nomor penjualan tidak ditemukan'])->withInput();
        }
        if ($sale->customer_id !== $customer_credit->customer_id) {
            return back()->withErrors(['sale_number' => 'Penjualan bukan milik customer kredit ini'])->withInput();
        }
        
        $credit_used = $customer_credit->applications()->sum('amount_applied');
        $credit_remaining = (float)$customer_credit->amount - (float)$credit_used;
        
        if ($data['amount_applied'] > $credit_remaining) {
            return back()->withErrors(['amount_applied' => 'Jumlah melebihi sisa kredit: ' . number_format($credit_remaining, 2)])->withInput();
        }

        // Calculate sale remaining based on ALL payments (cash + credit)
        $sale_paid = $sale->payments()->sum('amount');
        $sale_remaining = (float)$sale->total_amount - (float)$sale_paid;

        if ($data['amount_applied'] > $sale_remaining + 0.01) { // Add small buffer for float precision
            return back()->withErrors(['amount_applied' => 'Jumlah melebihi sisa tagihan penjualan: ' . number_format($sale_remaining, 2)])->withInput();
        }

        DB::transaction(function () use ($customer_credit, $sale, $data, $credit_remaining) {
            // 1. Create SalePayment (Record this first to ensure it's captured)
            $payment = SalePayment::create([
                'sale_id' => $sale->id,
                'user_id' => auth()->id() ?? 1, // Fallback to ID 1 if auth fails
                'payment_date' => now(),
                'method' => 'CUT_CREDIT',
                'amount' => $data['amount_applied'],
                'notes' => 'Potong Bon/Deposit: ID ' . $customer_credit->id,
            ]);

            // 2. Create CreditApplication
            CreditApplication::create([
                'customer_credit_id' => $customer_credit->id,
                'sale_id' => $sale->id,
                'amount_applied' => $data['amount_applied'],
                'applied_at' => now(),
            ]);

            $new_remaining = $credit_remaining - (float)$data['amount_applied'];
            if ($new_remaining <= 0.00001) {
                $customer_credit->update(['is_applied' => true]);
            }

            // 3. Prepare Accounts for Journal and CashBook
            // Ensure we have valid accounts.
            $liabilityAccId = $customer_credit->account_id 
                ?? ChartOfAccount::where('type', 'liability')->orderBy('id')->value('id');

            // Find AR Account (Piutang Usaha) to Credit (reduce AR)
            $arAccId = ChartOfAccount::where('code', '1-103')->value('id')
                ?? ChartOfAccount::where('type', 'asset')->where('name', 'like', '%Piutang%')->value('id')
                ?? ChartOfAccount::where('type', 'asset')->value('id');

            // 4. Create Journal Entry
            $entry = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => now(),
                'description' => 'Pembayaran Penjualan ' . $sale->number . ' (Potong Bon)',
                'source_type' => 'sale_payment',
                'source_id' => $payment->id,
            ]);

            // Debit Liability (Use Deposit)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $liabilityAccId,
                'debit' => $data['amount_applied'],
                'credit' => 0,
                'memo' => 'Potong Bon/Deposit',
            ]);

            // Credit AR (Reduce Receivable)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $arAccId,
                'debit' => 0,
                'credit' => $data['amount_applied'],
                'memo' => 'Pelunasan Piutang via Bon',
            ]);

            // 5. Create CashBook Entries
            // Entry 1: Administrative Expense (Reduction of Liability)
            CashBook::create([
                'transaction_date' => now(),
                'category' => 'administrative',
                'source_type' => 'sale_payment',
                'source_id' => $payment->id,
                'account_id' => $liabilityAccId,
                'cash_account_id' => null, // Non-cash transaction
                'amount' => $data['amount_applied'],
                'currency' => $sale->currency,
                'notes' => 'Penggunaan Deposit untuk Penjualan ' . $sale->number,
            ]);

            // Entry 2: Cash In (Recorded as Sales Income via Credit)
            // Note: This is virtual cash in, mirroring the payment receipt
            // Since we are cutting credit (Deposit), it's not really "Cash In" to a cash account.
            // But if we want to record it in CashBook for tracking, we can.
            // However, typical CashBook tracks actual Cash/Bank.
            // If we record it, we should probably use a dummy account or just skip if it's non-cash.
            // But the previous code recorded it. Let's keep it but ensure account_id is correct.
            // It was using revenueAccId. Now we should use arAccId to show AR reduction?
            // Actually, "Potong Bon" is a non-cash transaction.
            // Ideally it shouldn't be in CashBook unless CashBook is used for ALL ledger entries (which is Jurnal).
            // But let's leave it as "administrative" or similar if we want to show it.
            // The previous code had 2 entries: administrative and cash_in.
            // Entry 1 (Administrative): Debit Liability.
            // Entry 2 (Cash In): Credit Revenue (Old).
            // Since we changed Credit to AR, this "Cash In" is actually "AR Payment".
            // Let's update the account_id to arAccId.
            CashBook::create([
                'transaction_date' => now(),
                'category' => 'cash_in',
                'source_type' => 'sale_payment',
                'source_id' => $payment->id,
                'account_id' => $arAccId,
                'cash_account_id' => null, // Non-cash transaction
                'amount' => $data['amount_applied'],
                'currency' => $sale->currency,
                'notes' => 'Penerimaan Pembayaran Penjualan ' . $sale->number . ' (via Bon)',
            ]);

            // 6. Update Sale Status
            // Re-fetch payment sum to include the one we just created
            $totalPaid = $sale->payments()->sum('amount');
            $remainingSale = max(0, (float)$sale->total_amount - $totalPaid);
            
            $newStatus = $sale->status;
            if ($totalPaid <= 0.001) {
                $newStatus = 'draft';
            } elseif ($remainingSale > 0.001) {
                $newStatus = 'partial';
            } else {
                $newStatus = 'paid';
            }
            $sale->update(['status' => $newStatus]);
        });

        return redirect()->route('customer-credits.index')->with('success', 'Bon berhasil diaplikasikan. Nota Penjualan, Jurnal, dan CashBook telah diperbarui.');
    }
}

