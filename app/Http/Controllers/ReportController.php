<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function profitAndLoss(Request $request)
    {
        try {
            $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
            $to = $request->get('to', now()->endOfMonth()->format('Y-m-d'));

            // Get all revenue and expense accounts
            $accounts = ChartOfAccount::whereIn('type', ['revenue', 'expense'])
                ->orderBy('code')
                ->get();

            $data = [
                'revenue' => [],
                'expense' => [],
            ];

            $totalRevenue = 0;
            $totalExpense = 0;

            // Pre-calculate balances for all accounts in the period to avoid N+1 queries
            $balances = JournalEntryLine::join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.entry_id')
                ->whereBetween('journal_entries.entry_date', [$from, $to])
                ->select('account_id', DB::raw('SUM(credit) - SUM(debit) as balance'))
                ->groupBy('account_id')
                ->pluck('balance', 'account_id');

        foreach ($accounts as $account) {
            // Get balance from pre-calculated array
            $balance = $balances[$account->id] ?? 0;

            if ($account->type === 'revenue') {
                // Revenue is naturally Credit balance
                // If positive, it's income.
                $amount = $balance;
                if ($amount != 0) {
                    $data['revenue'][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'amount' => $amount
                    ];
                    $totalRevenue += $amount;
                }
            } elseif ($account->type === 'expense') {
                // Expense is naturally Debit balance
                // So we negate the (Credit - Debit) to get positive expense amount
                $amount = -$balance;
                if ($amount != 0) {
                    $data['expense'][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'amount' => $amount
                    ];
                    $totalExpense += $amount;
                }
            }
        }

        $netIncome = $totalRevenue - $totalExpense;

        return view('reports.profit_loss', compact('data', 'totalRevenue', 'totalExpense', 'netIncome', 'from', 'to'));
        
        } catch (\Exception $e) {
            \Log::error('Profit & Loss report error: ' . $e->getMessage());
            
            // Return empty report with error message
            return view('reports.profit_loss', [
                'data' => ['revenue' => [], 'expense' => []],
                'totalRevenue' => 0,
                'totalExpense' => 0,
                'netIncome' => 0,
                'from' => $from ?? now()->startOfMonth()->format('Y-m-d'),
                'to' => $to ?? now()->endOfMonth()->format('Y-m-d')
            ]);
        }
    }

    public function balanceSheet(Request $request)
    {
        $asOf = $request->get('as_of', now()->format('Y-m-d'));

        $accounts = ChartOfAccount::whereIn('type', ['asset', 'liability', 'equity'])
            ->orderBy('code')
            ->get();

        $data = [
            'asset' => [],
            'liability' => [],
            'equity' => [],
        ];

        $totals = [
            'asset' => 0,
            'liability' => 0,
            'equity' => 0,
        ];

        // Pre-calculate balances for all accounts up to asOf date
        $balances = JournalEntryLine::join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.entry_id')
            ->where('journal_entries.entry_date', '<=', $asOf)
            ->select('account_id', DB::raw('SUM(debit) - SUM(credit) as net_debit'))
            ->groupBy('account_id')
            ->pluck('net_debit', 'account_id');

        foreach ($accounts as $account) {
            // Balance Sheet is cumulative from beginning of time until $asOf
            $balance = $balances[$account->id] ?? 0;

            if ($account->type === 'asset') {
                // Asset: Debit normal
                $amount = $balance;
                if (abs($amount) > 0.001) {
                    $data['asset'][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'amount' => $amount
                    ];
                    $totals['asset'] += $amount;
                }
            } else {
                // Liability & Equity: Credit normal
                $amount = -$balance;
                if (abs($amount) > 0.001) {
                    $data[$account->type][] = [
                        'code' => $account->code,
                        'name' => $account->name,
                        'amount' => $amount
                    ];
                    $totals[$account->type] += $amount;
                }
            }
        }

        // Calculate Retained Earnings (Net Income from all time until $asOf)
        // Revenue (Credit - Debit) - Expense (Debit - Credit)
        // equivalent to SUM(Credit - Debit) for all revenue/expense accounts
        $retainedEarnings = JournalEntryLine::join('chart_of_accounts', 'chart_of_accounts.id', '=', 'journal_entry_lines.account_id')
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.entry_id')
            ->whereIn('chart_of_accounts.type', ['revenue', 'expense'])
            ->where('journal_entries.entry_date', '<=', $asOf)
            ->selectRaw('SUM(credit) - SUM(debit) as net_income')
            ->value('net_income') ?? 0;

        // Add Retained Earnings to Equity
        if (abs($retainedEarnings) > 0.001) {
            $data['equity'][] = [
                'code' => 'RE-CALC',
                'name' => 'Laba Ditahan (Retained Earnings)',
                'amount' => $retainedEarnings
            ];
            $totals['equity'] += $retainedEarnings;
        }

        return view('reports.balance_sheet', compact('data', 'totals', 'asOf'));
    }
}
