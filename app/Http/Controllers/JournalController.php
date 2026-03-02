<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->get('from');
        $to = $request->get('to');
        $query = JournalEntry::with('lines')
            ->orderByDesc('entry_date')
            ->orderByDesc('created_at');
        if ($from) $query->whereDate('entry_date', '>=', $from);
        if ($to) $query->whereDate('entry_date', '<=', $to);
        $entries = $query->paginate(10)->appends($request->query());
        return view('journals.index', compact('entries','from','to'));
    }

    public function show(JournalEntry $journal)
    {
        $journal->load('lines.account');
        return view('journals.show', compact('journal'));
    }

    public function create()
    {
        $accounts = ChartOfAccount::orderBy('code')->get();
        return view('journals.create', compact('accounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'entry_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
            'lines' => ['required', 'array', 'min:2'],
        ]);

        $rawLines = $request->input('lines');
        $validLines = [];
        
        foreach ($rawLines as $index => $line) {
            // Skip empty lines (no account, no debit, no credit, no memo)
            if (empty($line['account_id']) && empty($line['debit']) && empty($line['credit']) && empty($line['memo'])) {
                continue;
            }
            
            // If line has some data, validate it
            if (empty($line['account_id'])) {
                return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' harus memiliki akun.'])->withInput();
            }
            
            $debit = (float)($line['debit'] ?? 0);
            $credit = (float)($line['credit'] ?? 0);
            
            if ($debit < 0 || $credit < 0) {
                 return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' nilai tidak boleh negatif.'])->withInput();
            }
            
            if ($debit == 0 && $credit == 0) {
                 return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' harus memiliki Debit atau Kredit.'])->withInput();
            }

            $validLines[] = [
                'account_id' => (int)$line['account_id'],
                'debit' => $debit,
                'credit' => $credit,
                'memo' => $line['memo'] ?? null,
            ];
        }

        if (count($validLines) < 2) {
            return back()->withErrors(['lines' => 'Minimal harus ada 2 baris jurnal yang terisi lengkap.'])->withInput();
        }

        $sumDebit = array_sum(array_column($validLines, 'debit'));
        $sumCredit = array_sum(array_column($validLines, 'credit'));

        if (abs($sumDebit - $sumCredit) > 0.01) {
            return back()->withErrors(['lines' => 'Jurnal tidak seimbang. Total Debit: ' . number_format($sumDebit, 2) . ', Total Kredit: ' . number_format($sumCredit, 2)])->withInput();
        }

        $entry = JournalEntry::create([
            'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
            'entry_date' => $request->input('entry_date'),
            'description' => $request->input('description') ?? null,
            'source_type' => null,
            'source_id' => null,
        ]);

        foreach ($validLines as $ln) {
            JournalEntryLine::create([
                'journal_entry_id' => $entry->id,
                'account_id' => $ln['account_id'],
                'debit' => $ln['debit'],
                'credit' => $ln['credit'],
                'memo' => $ln['memo'],
            ]);
        }
        return redirect()->route('journals.index');
    }

    public function edit(JournalEntry $journal)
    {
        if (!empty($journal->source_type)) {
            return redirect()->route('journals.index');
        }
        $accounts = ChartOfAccount::orderBy('code')->get();
        $journal->load('lines');
        return view('journals.edit', compact('journal','accounts'));
    }

    public function update(Request $request, JournalEntry $journal)
    {
        if (!empty($journal->source_type)) {
            return redirect()->route('journals.index');
        }
        $request->validate([
            'entry_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:255'],
            'lines' => ['required', 'array', 'min:2'],
        ]);

        $rawLines = $request->input('lines');
        $validLines = [];
        
        foreach ($rawLines as $index => $line) {
            // Skip empty lines (no account, no debit, no credit, no memo)
            if (empty($line['account_id']) && empty($line['debit']) && empty($line['credit']) && empty($line['memo'])) {
                continue;
            }
            
            // If line has some data, validate it
            if (empty($line['account_id'])) {
                return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' harus memiliki akun.'])->withInput();
            }
            
            $debit = (float)($line['debit'] ?? 0);
            $credit = (float)($line['credit'] ?? 0);
            
            if ($debit < 0 || $credit < 0) {
                 return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' nilai tidak boleh negatif.'])->withInput();
            }
            
            if ($debit == 0 && $credit == 0) {
                 return back()->withErrors(['lines' => 'Baris ke-' . ($index + 1) . ' harus memiliki Debit atau Kredit.'])->withInput();
            }

            $validLines[] = [
                'account_id' => (int)$line['account_id'],
                'debit' => $debit,
                'credit' => $credit,
                'memo' => $line['memo'] ?? null,
            ];
        }

        if (count($validLines) < 2) {
            return back()->withErrors(['lines' => 'Minimal harus ada 2 baris jurnal yang terisi lengkap.'])->withInput();
        }

        $sumDebit = array_sum(array_column($validLines, 'debit'));
        $sumCredit = array_sum(array_column($validLines, 'credit'));

        if (abs($sumDebit - $sumCredit) > 0.01) {
            return back()->withErrors(['lines' => 'Jurnal tidak seimbang. Total Debit: ' . number_format($sumDebit, 2) . ', Total Kredit: ' . number_format($sumCredit, 2)])->withInput();
        }

        $journal->update([
            'entry_date' => $request->input('entry_date'),
            'description' => $request->input('description') ?? null,
        ]);
        JournalEntryLine::where('journal_entry_id', $journal->id)->delete();
        foreach ($validLines as $ln) {
            JournalEntryLine::create([
                'journal_entry_id' => $journal->id,
                'account_id' => $ln['account_id'],
                'debit' => $ln['debit'],
                'credit' => $ln['credit'],
                'memo' => $ln['memo'],
            ]);
        }
        return redirect()->route('journals.index');
    }

    public function destroy(JournalEntry $journal)
    {
        if (!empty($journal->source_type)) {
            return redirect()->route('journals.index');
        }
        $journal->delete();
        return redirect()->route('journals.index');
    }
}
