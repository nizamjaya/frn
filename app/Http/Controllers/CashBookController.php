<?php

namespace App\Http\Controllers;

use App\Models\CashBook;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CashBookController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $cat = $request->get('category');
        $query = CashBook::with(['account', 'cashAccount'])->orderByDesc('transaction_date');
        if ($from) $query->whereDate('transaction_date', '>=', $from);
        if ($to) $query->whereDate('transaction_date', '<=', $to);
        if ($cat) $query->where('category', $cat);
        $entries = $query->paginate(10)->appends($request->query());
        
        // Menghitung total berdasarkan filter yang sedang aktif
        $summary = CashBook::query();
        if ($from) $summary->whereDate('transaction_date', '>=', $from);
        if ($to) $summary->whereDate('transaction_date', '<=', $to);

        $aggregates = $summary->selectRaw("
            COALESCE(SUM(CASE WHEN category = 'cash_in' THEN amount ELSE 0 END), 0) as cash_in,
            COALESCE(SUM(CASE WHEN category = 'cash_out' THEN amount ELSE 0 END), 0) as cash_out,
            COALESCE(SUM(CASE WHEN category = 'sales_deduction' THEN amount ELSE 0 END), 0) as sales_deduction,
            COALESCE(SUM(CASE WHEN category = 'administrative' THEN amount ELSE 0 END), 0) as administrative,
            COALESCE(SUM(CASE WHEN category = 'saving' THEN amount ELSE 0 END), 0) as saving_in,
            COALESCE(SUM(CASE WHEN category = 'saving_withdrawal' THEN amount ELSE 0 END), 0) as saving_out
        ")->first();
        
        $totalCashIn = $aggregates->cash_in;
        $totalCashOut = $aggregates->cash_out;
        $totalSalesDeduction = $aggregates->sales_deduction;
        $totalAdministrative = $aggregates->administrative;
        $totalSavingIn = $aggregates->saving_in;
        $totalSavingOut = $aggregates->saving_out;
        $totalSaving = $totalSavingIn - $totalSavingOut;
        
        // Total Kas Fisik = Cash In - Cash Out
        $total = $totalCashIn - $totalCashOut;
        
        return view('cash_books.index', compact('entries','from','to','cat','total','totalCashIn','totalCashOut','totalAdministrative','totalSalesDeduction','totalSaving'));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $cat = $request->get('category');
        $query = CashBook::with(['account', 'cashAccount'])->orderByDesc('transaction_date');
        if ($from) $query->whereDate('transaction_date', '>=', $from);
        if ($to) $query->whereDate('transaction_date', '<=', $to);
        if ($cat) $query->where('category', $cat);
        $entries = $query->get();
        
        // Calculate totals for PDF
        $totalCashIn = $entries->where('category', 'cash_in')->sum('amount');
        $totalCashOut = $entries->where('category', 'cash_out')->sum('amount');
        $totalSalesDeduction = $entries->where('category', 'sales_deduction')->sum('amount');
        $totalAdministrative = $entries->where('category', 'administrative')->sum('amount');
        $totalSavingIn = $entries->where('category', 'saving')->sum('amount');
        $totalSavingOut = $entries->where('category', 'saving_withdrawal')->sum('amount');
        $totalSaving = $totalSavingIn - $totalSavingOut;
        $total = $totalCashIn - $totalCashOut;
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('cash_books.export_pdf', compact('entries','from','to','cat','total','totalCashIn','totalCashOut','totalAdministrative','totalSalesDeduction','totalSaving'));
        $pdf->setPaper('a4', 'landscape');
        
        return $pdf->download('laporan-kas-harian-' . now()->format('YmdHis') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $cat = $request->get('category');
        $query = CashBook::with(['account', 'cashAccount'])->orderByDesc('transaction_date');
        if ($from) $query->whereDate('transaction_date', '>=', $from);
        if ($to) $query->whereDate('transaction_date', '<=', $to);
        if ($cat) $query->where('category', $cat);
        $entries = $query->get();
        
        $filename = 'laporan-kas-harian-' . now()->format('YmdHis') . '.xls';
        
        return response()->streamDownload(function() use ($entries) {
            echo "<html><body>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Tanggal</th><th>Kategori</th><th>Akun Kas</th><th>Lawan Akun</th><th>Keterangan</th><th>Masuk</th><th>Keluar</th></tr></thead>";
            echo "<tbody>";
            foreach ($entries as $e) {
                $date = \Carbon\Carbon::parse($e->transaction_date)->format('d/m/Y');
                $category = strtoupper(str_replace('_', ' ', $e->category));
                $cashAccount = optional($e->cashAccount)->name;
                $account = optional($e->account)->name ?? '-';
                $notes = $e->notes;
                
                $in = 0;
                $out = 0;
                
                if (in_array($e->category, ['cash_in', 'saving'])) {
                    $in = $e->amount;
                } else {
                    $out = $e->amount;
                }
                
                $inFormatted = number_format($in, 2, ',', '.');
                $outFormatted = number_format($out, 2, ',', '.');
                
                echo "<tr>
                    <td>{$date}</td>
                    <td>{$category}</td>
                    <td>{$cashAccount}</td>
                    <td>{$account}</td>
                    <td>{$notes}</td>
                    <td>Rp {$inFormatted}</td>
                    <td>Rp {$outFormatted}</td>
                </tr>";
            }
            echo "</tbody></table>";
            echo "</body></html>";
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ]);
    }

    public function create()
    {
        $accounts = ChartOfAccount::orderBy('code')->get();
        $cashAccounts = ChartOfAccount::where('type', 'asset')->orderBy('code')->get();
        return view('cash_books.create', compact('accounts', 'cashAccounts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'category' => ['required', Rule::in(['cash_in','cash_out','administrative','saving','saving_withdrawal'])],
            'account_id' => ['nullable', 'integer', 'exists:chart_of_accounts,id'],
            'cash_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['currency'] = $data['currency'] ?? 'IDR';
        
        return DB::transaction(function () use ($data) {
            $cashBook = CashBook::create($data);

            // Create Journal Entry
            $entry = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $cashBook->transaction_date,
                'description' => 'Cash Book: ' . ($cashBook->notes ?? $cashBook->category),
                'source_type' => 'cash_book',
                'source_id' => $cashBook->id,
            ]);

            if ($data['category'] === 'cash_in' || $data['category'] === 'saving') {
                // Debit: Cash Account
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $cashBook->cash_account_id,
                    'debit' => $cashBook->amount,
                    'credit' => 0,
                    'memo' => 'Penerimaan Kas' . ($data['category'] === 'saving' ? ' (Tabungan)' : ''),
                ]);
                // Credit: Contra Account (Revenue/etc)
                if ($cashBook->account_id) {
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $cashBook->account_id,
                        'debit' => 0,
                        'credit' => $cashBook->amount,
                        'memo' => $cashBook->notes,
                    ]);
                }
            } else {
                // Debit: Contra Account (Expense/etc)
                if ($cashBook->account_id) {
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $cashBook->account_id,
                        'debit' => $cashBook->amount,
                        'credit' => 0,
                        'memo' => $cashBook->notes,
                    ]);
                }
                // Credit: Cash Account
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $cashBook->cash_account_id,
                    'debit' => 0,
                    'credit' => $cashBook->amount,
                    'memo' => 'Pengeluaran Kas',
                ]);
            }

            return redirect()->route('cash-books.index');
        });
    }

    public function edit(CashBook $cash_book)
    {
        if (!empty($cash_book->source_type) && $cash_book->source_type !== 'manual_withdraw') {
            return redirect()->route('cash-books.index');
        }
        $accounts = ChartOfAccount::orderBy('code')->get();
        $cashAccounts = ChartOfAccount::where('type', 'asset')->orderBy('code')->get();
        return view('cash_books.edit', compact('cash_book','accounts', 'cashAccounts'));
    }

    public function update(Request $request, CashBook $cash_book)
    {
        if (!empty($cash_book->source_type) && $cash_book->source_type !== 'manual_withdraw') {
            return redirect()->route('cash-books.index');
        }
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'category' => ['required', Rule::in(['cash_in','cash_out','administrative','saving','saving_withdrawal'])],
            'account_id' => ['nullable', 'integer', 'exists:chart_of_accounts,id'],
            'cash_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['currency'] = $data['currency'] ?? $cash_book->currency;
        
        return DB::transaction(function () use ($data, $cash_book) {
            $cash_book->update($data);

            // Update Journal Entry
            $entry = JournalEntry::where('source_type', 'cash_book')
                ->where('source_id', $cash_book->id)
                ->first();
            
            if ($entry) {
                $entry->update([
                    'entry_date' => $cash_book->transaction_date,
                    'description' => 'Cash Book: ' . ($cash_book->notes ?? $cash_book->category),
                ]);

                JournalEntryLine::where('journal_entry_id', $entry->id)->delete();

                if ($data['category'] === 'cash_in' || $data['category'] === 'saving') {
                    // Debit: Cash Account
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $cash_book->cash_account_id,
                        'debit' => $cash_book->amount,
                        'credit' => 0,
                        'memo' => 'Penerimaan Kas' . ($data['category'] === 'saving' ? ' (Tabungan)' : ''),
                    ]);
                    // Credit: Contra Account
                    if ($cash_book->account_id) {
                        JournalEntryLine::create([
                            'journal_entry_id' => $entry->id,
                            'account_id' => $cash_book->account_id,
                            'debit' => 0,
                            'credit' => $cash_book->amount,
                            'memo' => $cash_book->notes,
                        ]);
                    }
                } else {
                    // Debit: Contra Account
                    if ($cash_book->account_id) {
                        JournalEntryLine::create([
                            'journal_entry_id' => $entry->id,
                            'account_id' => $cash_book->account_id,
                            'debit' => $cash_book->amount,
                            'credit' => 0,
                            'memo' => $cash_book->notes,
                        ]);
                    }
                    // Credit: Cash Account
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $cash_book->cash_account_id,
                        'debit' => 0,
                        'credit' => $cash_book->amount,
                        'memo' => 'Pengeluaran Kas',
                    ]);
                }
            }

            return redirect()->route('cash-books.index');
        });
    }

    public function destroy(CashBook $cash_book)
    {
        if (!empty($cash_book->source_type) && $cash_book->source_type !== 'manual_withdraw') {
            return redirect()->route('cash-books.index');
        }
        return DB::transaction(function () use ($cash_book) {
            JournalEntry::where([
                'source_type' => 'cash_book',
                'source_id' => $cash_book->id,
            ])->delete();
            
            $cash_book->delete();
            return redirect()->route('cash-books.index');
        });
    }
}

