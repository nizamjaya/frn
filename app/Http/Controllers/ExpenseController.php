<?php

namespace App\Http\Controllers;

use App\Models\CashBook;
use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $accountId = $request->get('account_id');
        $search = $request->get('search');

        $baseQuery = Expense::query();
        if ($search) {
            $baseQuery->where('notes', 'like', "%{$search}%");
        }
        if ($from) {
            $baseQuery->whereDate('expense_date', '>=', $from);
        }
        if ($to) {
            $baseQuery->whereDate('expense_date', '<=', $to);
        }
        if ($accountId) {
            $baseQuery->where('account_id', $accountId);
        }

        $total = (clone $baseQuery)->sum('amount');
        $expenses = (clone $baseQuery)
            ->with('account')
            ->orderByDesc('expense_date')
            ->paginate(10)
            ->appends($request->query());
        $accounts = ChartOfAccount::where('type', 'expense')->orderBy('code')->get();

        return view('expenses.index', compact('expenses', 'from', 'to', 'accountId', 'total', 'accounts', 'search'));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $accountId = $request->get('account_id');
        $search = $request->get('search');

        $baseQuery = Expense::query();
        if ($search) {
            $baseQuery->where('notes', 'like', "%{$search}%");
        }
        if ($from) {
            $baseQuery->whereDate('expense_date', '>=', $from);
        }
        if ($to) {
            $baseQuery->whereDate('expense_date', '<=', $to);
        }
        if ($accountId) {
            $baseQuery->where('account_id', $accountId);
        }

        $total = (clone $baseQuery)->sum('amount');
        $expenses = (clone $baseQuery)
            ->with('account')
            ->orderByDesc('expense_date')
            ->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('expenses.export_pdf', compact('expenses', 'from', 'to', 'total'));
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->download('laporan-pengeluaran-' . now()->format('YmdHis') . '.pdf');
    }

    public function create()
    {
        $accounts = ChartOfAccount::where('type', 'expense')->orderBy('code')->get();
        $paymentAccounts = ChartOfAccount::where('type', 'asset')->orderBy('code')->get();

        return view('expenses.create', compact('accounts', 'paymentAccounts'));
    }

    public function store(Request $request)
    {
        // Server-side double submit protection
        $sessionKey = 'expense_submit_' . now()->format('Y-m-d-H');
        if (session()->has($sessionKey)) {
            return redirect()->route('expenses.index')
                ->with('error', '⚠️ Mohon tunggu, proses sedang berjalan...');
        }

        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'payment_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['currency'] = $data['currency'] ?? 'IDR';
        $data['user_id'] = auth()->id();

        // Set session flag to prevent double submit
        session()->put($sessionKey, true);

        return DB::transaction(function () use ($data, $sessionKey) {
            $expense = Expense::create($data);
            CashBook::updateOrCreate(
                [
                    'source_type' => 'expense',
                    'source_id' => $expense->id,
                ],
                [
                    'transaction_date' => $expense->expense_date,
                    'category' => 'cash_out',
                    'account_id' => $expense->account_id,
                    'cash_account_id' => $expense->payment_account_id,
                    'amount' => $expense->amount,
                    'currency' => $expense->currency,
                    'notes' => $expense->notes,
                ]
            );

            // Create Journal Entry
            $entry = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $expense->expense_date,
                'description' => 'Expense: ' . ($expense->notes ?? 'Pengeluaran'),
                'source_type' => 'expense',
                'source_id' => $expense->id,
            ]);

            // Debit: Expense Account
            if ($expense->account_id) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $expense->account_id,
                    'debit' => $expense->amount,
                    'credit' => 0,
                    'memo' => $expense->notes,
                ]);
            }

            // Credit: Payment Account (Asset)
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $expense->payment_account_id,
                'debit' => 0,
                'credit' => $expense->amount,
                'memo' => 'Pembayaran Pengeluaran',
            ]);

            // Clear session flag after successful save
            session()->forget($sessionKey);

            return redirect()->route('expenses.index')
                ->with('success', '✨ Pengeluaran berhasil ditambahkan!');
        });
    }

    public function show(Expense $expense)
    {
        $expense->load('account', 'cashBook', 'user');

        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $accounts = ChartOfAccount::where('type', 'expense')->orderBy('code')->get();
        $paymentAccounts = ChartOfAccount::where('type', 'asset')->orderBy('code')->get();

        return view('expenses.edit', compact('expense', 'accounts', 'paymentAccounts'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'payment_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['nullable', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $data['currency'] = $data['currency'] ?? $expense->currency;

        return DB::transaction(function () use ($data, $expense) {
            $expense->update($data);
            CashBook::updateOrCreate(
                [
                    'source_type' => 'expense',
                    'source_id' => $expense->id,
                ],
                [
                    'transaction_date' => $expense->expense_date,
                    'category' => 'cash_out',
                    'account_id' => $expense->account_id,
                    'cash_account_id' => $expense->payment_account_id,
                    'amount' => $expense->amount,
                    'currency' => $expense->currency,
                    'notes' => $expense->notes,
                ]
            );

            // Update Journal Entry
            $entry = JournalEntry::where('source_type', 'expense')
                ->where('source_id', $expense->id)
                ->first();

            if ($entry) {
                $entry->update([
                    'entry_date' => $expense->expense_date,
                    'description' => 'Expense: ' . ($expense->notes ?? 'Pengeluaran'),
                ]);
                
                // Re-create lines
                JournalEntryLine::where('journal_entry_id', $entry->id)->delete();
                
                // Debit: Expense Account
                if ($expense->account_id) {
                    JournalEntryLine::create([
                        'journal_entry_id' => $entry->id,
                        'account_id' => $expense->account_id,
                        'debit' => $expense->amount,
                        'credit' => 0,
                        'memo' => $expense->notes,
                    ]);
                }

                // Credit: Payment Account (Asset)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $expense->payment_account_id,
                    'debit' => 0,
                    'credit' => $expense->amount,
                    'memo' => 'Pembayaran Pengeluaran',
                ]);
            }

            return redirect()->route('expenses.index')
                ->with('success', '✏️ Pengeluaran berhasil diperbarui!');
        });
    }

    public function destroy(Expense $expense)
    {
        return DB::transaction(function () use ($expense) {
            CashBook::where([
                'source_type' => 'expense',
                'source_id' => $expense->id,
            ])->delete();
            
            JournalEntry::where([
                'source_type' => 'expense',
                'source_id' => $expense->id,
            ])->delete();

            $expense->delete();

            return redirect()->route('expenses.index')
                ->with('success', '🗑️ Pengeluaran berhasil dihapus!');
        });
    }
}
