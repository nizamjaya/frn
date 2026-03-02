<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\Material;
use App\Models\InventoryMovement;
use App\Models\StockBalance;
use App\Models\PriceList;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['supplier', 'payments'])
            ->orderByDesc('purchase_date')
            ->orderByDesc('created_at');

        // Filter by Search (Number or Supplier Name)
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Date Range
        if ($startDate = $request->get('start_date')) {
            $query->whereDate('purchase_date', '>=', $startDate);
        }
        if ($endDate = $request->get('end_date')) {
            $query->whereDate('purchase_date', '<=', $endDate);
        }

        // Filter by Status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $purchases = $query->paginate(10)->appends($request->query());
        $nowBali = now('Asia/Makassar');
        return view('purchases.index', compact('purchases', 'nowBali'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        foreach ([['code'=>'GDG-UTAMA','name'=>'Gudang Utama'],['code'=>'GDG-A','name'=>'Gudang A'],['code'=>'GDG-B','name'=>'Gudang B']] as $def) {
            if (!Warehouse::where('code', $def['code'])->exists()) {
                Warehouse::create(['code' => $def['code'], 'name' => $def['name'], 'location' => null]);
            }
        }
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        $accounts = ChartOfAccount::orderBy('code')->get();
        return view('purchases.create', compact('suppliers', 'warehouses', 'materials', 'accounts'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'chart_of_account_id' => ['nullable', 'integer', 'exists:chart_of_accounts,id'],
            'currency' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'in:draft,partial,paid'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'items.*.quantity_weight' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $status = $data['status'] ?? 'draft';
        $currency = $data['currency'] ?? 'IDR';

        return DB::transaction(function () use ($data, $status, $currency) {
            $number = $this->makeNumber();
            $purchase = Purchase::create([
                'number' => $number,
                'purchase_date' => $data['purchase_date'],
                'supplier_id' => $data['supplier_id'],
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'total_weight' => 0,
                'total_amount' => 0,
                'currency' => $currency,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $totalWeight = 0;
            $totalAmount = 0;
            $changedMaterials = [];
            foreach ($data['items'] as $item) {
                $amount = round($item['quantity_weight'] * $item['unit_price'], 2);
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'material_id' => $item['material_id'],
                    'quantity_weight' => $item['quantity_weight'],
                    'unit_price' => $item['unit_price'],
                    'amount' => $amount,
                ]);
                $totalWeight += $item['quantity_weight'];
                $totalAmount += $amount;

                PriceList::updateOrCreate(
                    [
                        'material_id' => $item['material_id'],
                        'price_type' => 'buy',
                        'effective_date' => $purchase->purchase_date,
                    ],
                    [
                        'price' => $item['unit_price'],
                        'currency' => $currency,
                    ]
                );

                if (!empty($purchase->warehouse_id)) {
                    InventoryMovement::create([
                        'movement_date' => $purchase->purchase_date,
                        'warehouse_id' => $purchase->warehouse_id,
                        'material_id' => $item['material_id'],
                        'quantity' => $item['quantity_weight'],
                        'unit_cost' => $item['unit_price'],
                        'amount' => $amount,
                        'movement_type' => 'IN',
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                    ]);
                    $changedMaterials[$item['material_id']] = true;
                }
            }
            $purchase->update([
                'total_weight' => $totalWeight,
                'total_amount' => $totalAmount,
            ]);
            if (!empty($purchase->warehouse_id)) {
                foreach (array_keys($changedMaterials) as $mid) {
                    StockBalance::recalcPair($purchase->warehouse_id, $mid);
                }
            }

            // Create Journal Entry
            $journal = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $purchase->purchase_date,
                'description' => 'Pembelian ' . $purchase->number,
                'source_type' => 'purchase',
                'source_id' => $purchase->id,
            ]);
            
            // Accounts
            // Inventory: Asset
            $invAcc = ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Persediaan%')->first()
                      ?? ChartOfAccount::where('type', 'ASSET')->first();
            
            // AP: Liability
            $apAcc = ChartOfAccount::where('code', '2101')->first()
                     ?? ChartOfAccount::where('type', 'LIABILITY')->where('name', 'like', '%Hutang%')->first()
                     ?? ChartOfAccount::where('type', 'LIABILITY')->first();

            if ($invAcc && $apAcc) {
                // Debit Inventory
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $invAcc->id,
                    'debit' => $totalAmount,
                    'credit' => 0,
                    'memo' => 'Persediaan Pembelian',
                ]);
                // Credit AP
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $apAcc->id,
                    'debit' => 0,
                    'credit' => $totalAmount,
                    'memo' => 'Hutang Usaha',
                ]);

                // Handle 'paid' status immediately
                if ($purchase->status === 'paid') {
                    // Find default Cash/Bank Account
                    $paymentAcc = ChartOfAccount::where('code', '1-101')->first() 
                                  ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Kas%')->first()
                                  ?? ChartOfAccount::where('type', 'ASSET')->first();
                    
                    if ($paymentAcc) {
                        // Create Payment Record
                        $payment = \App\Models\PurchasePayment::create([
                            'purchase_id' => $purchase->id,
                            'user_id' => auth()->id(),
                            'payment_date' => $purchase->purchase_date,
                            'method' => 'MANUAL_FULL',
                            'amount' => $totalAmount,
                            'notes' => 'Pembayaran Langsung (Cash)',
                        ]);

                        // Create CashBook Entry (Cash Out)
                        $purchaseAccount = ChartOfAccount::where('code', '5-101')->first();
                        $purchaseAccountId = $purchaseAccount ? $purchaseAccount->id : ($data['chart_of_account_id'] ?? $apAcc->id);

                        \App\Models\CashBook::create([
                            'transaction_date' => $purchase->purchase_date,
                            'category' => 'cash_out',
                            'source_type' => 'purchase',
                            'source_id' => $purchase->id,
                            'account_id' => $purchaseAccountId,
                            'cash_account_id' => $paymentAcc->id,
                            'amount' => $totalAmount,
                            'currency' => $purchase->currency,
                            'notes' => 'Pembayaran Pembelian ' . $purchase->number,
                        ]);

                        // Create Payment Journal Entry
                        $payJournal = JournalEntry::create([
                            'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                            'entry_date' => $purchase->purchase_date,
                            'description' => 'Pembayaran Pembelian ' . $purchase->number,
                            'source_type' => 'purchase_payment',
                            'source_id' => $payment->id,
                        ]);

                        // Debit AP
                        JournalEntryLine::create([
                            'journal_entry_id' => $payJournal->id,
                            'account_id' => $apAcc->id,
                            'debit' => $totalAmount,
                            'credit' => 0,
                            'memo' => 'Pembayaran Hutang Usaha',
                        ]);

                        // Credit Cash
                        JournalEntryLine::create([
                            'journal_entry_id' => $payJournal->id,
                            'account_id' => $paymentAcc->id,
                            'debit' => 0,
                            'credit' => $totalAmount,
                            'memo' => 'Pengeluaran Kas/Bank',
                        ]);
                    }
                }
            }

            return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian berhasil dibuat!');
        });
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.material', 'warehouse', 'payments.user', 'creator']);
        $paid = (float) $purchase->payments()->sum('amount');
        $remaining = max(0, (float)$purchase->total_amount - $paid);
        return view('purchases.show', compact('purchase','paid','remaining'));
    }

    public function edit(Purchase $purchase)
    {
        if (in_array($purchase->status, ['partial', 'paid'])) {
            return redirect()->route('purchases.show', $purchase);
        }
        $suppliers = Supplier::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        $purchase->load('items');
        return view('purchases.edit', compact('purchase', 'suppliers', 'warehouses', 'materials'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        if (in_array($purchase->status, ['partial', 'paid'])) {
            return redirect()->route('purchases.show', $purchase);
        }

        $data = $request->validate([
            'purchase_date' => ['required', 'date'],
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'currency' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'in:draft,partial,paid'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'items.*.quantity_weight' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $status = $data['status'] ?? $purchase->status;
        $currency = $data['currency'] ?? $purchase->currency;

        return DB::transaction(function () use ($data, $status, $currency, $purchase) {
            $purchase->update([
                'purchase_date' => $data['purchase_date'],
                'supplier_id' => $data['supplier_id'],
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'currency' => $currency,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
            ]);

            PurchaseItem::where('purchase_id', $purchase->id)->delete();
            InventoryMovement::where([
                'reference_type' => 'purchase',
                'reference_id' => $purchase->id,
            ])->delete();

            // Delete old Journal Entry
            $oldJournal = JournalEntry::where([
                'source_type' => 'purchase',
                'source_id' => $purchase->id,
            ])->first();
            if ($oldJournal) {
                JournalEntryLine::where('journal_entry_id', $oldJournal->id)->delete();
                $oldJournal->delete();
            }

            $totalWeight = 0;
            $totalAmount = 0;
            $changedMaterials = [];
            foreach ($data['items'] as $item) {
                $amount = round($item['quantity_weight'] * $item['unit_price'], 2);
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'material_id' => $item['material_id'],
                    'quantity_weight' => $item['quantity_weight'],
                    'unit_price' => $item['unit_price'],
                    'amount' => $amount,
                ]);
                $totalWeight += $item['quantity_weight'];
                $totalAmount += $amount;

                PriceList::updateOrCreate(
                    [
                        'material_id' => $item['material_id'],
                        'price_type' => 'buy',
                        'effective_date' => $purchase->purchase_date,
                    ],
                    [
                        'price' => $item['unit_price'],
                        'currency' => $currency,
                    ]
                );

                if (!empty($purchase->warehouse_id)) {
                    InventoryMovement::create([
                        'movement_date' => $purchase->purchase_date,
                        'warehouse_id' => $purchase->warehouse_id,
                        'material_id' => $item['material_id'],
                        'quantity' => $item['quantity_weight'],
                        'unit_cost' => $item['unit_price'],
                        'amount' => $amount,
                        'movement_type' => 'IN',
                        'reference_type' => 'purchase',
                        'reference_id' => $purchase->id,
                    ]);
                    $changedMaterials[$item['material_id']] = true;
                }
            }
            $purchase->update([
                'total_weight' => $totalWeight,
                'total_amount' => $totalAmount,
            ]);
            if (!empty($purchase->warehouse_id)) {
                foreach (array_keys($changedMaterials) as $mid) {
                    StockBalance::recalcPair($purchase->warehouse_id, $mid);
                }
            }

            // Create Journal Entry
            $journal = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $purchase->purchase_date,
                'description' => 'Pembelian ' . $purchase->number,
                'source_type' => 'purchase',
                'source_id' => $purchase->id,
            ]);
            
            // Accounts
            // Inventory: Asset
            $invAcc = ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Persediaan%')->first()
                      ?? ChartOfAccount::where('type', 'ASSET')->first();
            
            // AP: Liability
            $apAcc = ChartOfAccount::where('code', '2101')->first()
                     ?? ChartOfAccount::where('type', 'LIABILITY')->where('name', 'like', '%Hutang%')->first()
                     ?? ChartOfAccount::where('type', 'LIABILITY')->first();

            if ($invAcc && $apAcc) {
                // Debit Inventory
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $invAcc->id,
                    'debit' => $totalAmount,
                    'credit' => 0,
                    'memo' => 'Persediaan Pembelian',
                ]);
                // Credit AP
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $apAcc->id,
                    'debit' => 0,
                    'credit' => $totalAmount,
                    'memo' => 'Hutang Usaha',
                ]);

                // Handle 'paid' status immediately (if changed to paid)
                if ($purchase->status === 'paid') {
                    // Find default Cash/Bank Account
                    $paymentAcc = ChartOfAccount::where('code', '1-101')->first() 
                                  ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Kas%')->first()
                                  ?? ChartOfAccount::where('type', 'ASSET')->first();
                    
                    if ($paymentAcc) {
                        // Create Payment Record
                        $payment = \App\Models\PurchasePayment::create([
                            'purchase_id' => $purchase->id,
                            'user_id' => auth()->id(),
                            'payment_date' => $purchase->purchase_date,
                            'method' => 'MANUAL_FULL',
                            'amount' => $totalAmount,
                            'notes' => 'Pembayaran Langsung (Cash) via Update',
                        ]);

                        // Create CashBook Entry (Cash Out)
                        $purchaseAccount = ChartOfAccount::where('code', '5-101')->first();
                        $purchaseAccountId = $purchaseAccount ? $purchaseAccount->id : ($data['chart_of_account_id'] ?? $apAcc->id);

                        \App\Models\CashBook::create([
                            'transaction_date' => $purchase->purchase_date,
                            'category' => 'cash_out',
                            'source_type' => 'purchase',
                            'source_id' => $purchase->id,
                            'account_id' => $purchaseAccountId,
                            'cash_account_id' => $paymentAcc->id,
                            'amount' => $totalAmount,
                            'currency' => $purchase->currency,
                            'notes' => 'Pembayaran Pembelian ' . $purchase->number,
                        ]);

                        // Create Payment Journal Entry
                        $payJournal = JournalEntry::create([
                            'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                            'entry_date' => $purchase->purchase_date,
                            'description' => 'Pembayaran Pembelian ' . $purchase->number,
                            'source_type' => 'purchase_payment',
                            'source_id' => $payment->id,
                        ]);

                        // Debit AP
                        JournalEntryLine::create([
                            'journal_entry_id' => $payJournal->id,
                            'account_id' => $apAcc->id,
                            'debit' => $totalAmount,
                            'credit' => 0,
                            'memo' => 'Pembayaran Hutang Usaha',
                        ]);

                        // Credit Cash
                        JournalEntryLine::create([
                            'journal_entry_id' => $payJournal->id,
                            'account_id' => $paymentAcc->id,
                            'debit' => 0,
                            'credit' => $totalAmount,
                            'memo' => 'Pengeluaran Kas/Bank',
                        ]);
                    }
                }
            }

            return redirect()->route('purchases.show', $purchase)->with('success', 'Pembelian berhasil diperbarui!');
        });
    }

    public function destroy(Purchase $purchase)
    {
        if (in_array($purchase->status, ['partial', 'paid'])) {
            return redirect()->route('purchases.show', $purchase);
        }
        return DB::transaction(function () use ($purchase) {
            InventoryMovement::where([
                'reference_type' => 'purchase',
                'reference_id' => $purchase->id,
            ])->delete();
            $purchase->delete();
            return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dihapus!');
        });
    }

    public function invoice(Request $request, Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.material', 'warehouse', 'payments.user', 'creator']);
        $paid = (float) $purchase->payments()->sum('amount');
        $remaining = max(0, (float)$purchase->total_amount - $paid);
        $now = now();

        if ($request->has('export_pdf')) {
            $pdf = Pdf::loadView('purchases.invoice_pdf', compact('purchase', 'paid', 'remaining', 'now'));
            $pdf->setPaper('a4', 'portrait');
            return $pdf->download('invoice-' . $purchase->number . '.pdf');
        }

        return view('purchases.invoice', compact('purchase','paid','remaining','now'));
    }

    public function paymentForm(Purchase $purchase)
    {
        $purchase->load(['supplier','payments.user','creator']);
        $paid = (float) $purchase->payments()->sum('amount');
        $remaining = max(0, (float)$purchase->total_amount - $paid);

        // Get Cash/Bank Accounts
        $paymentAccounts = ChartOfAccount::where('type', 'ASSET')
            ->where(function($q) {
                $q->where('name', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Bank%')
                  ->orWhere('code', 'like', '1-1%');
            })
            ->orderBy('code')
            ->get();
            
        // Default to "Uang Drawer" (1-101) or "Celengan" (1-105) or first available
        $defaultAccount = $paymentAccounts->firstWhere('code', '1-101') 
                         ?? $paymentAccounts->firstWhere('code', '1-105') 
                         ?? $paymentAccounts->first();
        $defaultAccountId = $defaultAccount ? $defaultAccount->id : null;
        
        // Placeholder for Supplier DP Balance (Not yet implemented in system)
        $dpBalance = 0;

        return view('purchases.payment', compact('purchase','paid','remaining', 'paymentAccounts', 'defaultAccountId', 'dpBalance'));
    }

    public function pay(Request $request, Purchase $purchase)
    {
        $data = $request->validate([
            'method' => ['required', 'string', 'in:MANUAL_FULL,MANUAL_PARTIAL,DP_OFFSET'],
            'amount' => ['nullable', 'numeric', 'min:0.01'],
            'payment_account_id' => ['nullable', 'required_unless:method,DP_OFFSET', 'exists:chart_of_accounts,id'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);
        $paid = (float) $purchase->payments()->sum('amount');
        $remaining = max(0, (float)$purchase->total_amount - $paid);
        $amount = (float) ($data['amount'] ?? 0);
        if ($data['method'] === 'MANUAL_FULL') {
            $amount = $remaining;
        } elseif ($data['method'] === 'MANUAL_PARTIAL' || $data['method'] === 'DP_OFFSET') {
            if ($amount <= 0) {
                return back()->withErrors(['amount' => 'Jumlah harus lebih dari 0'])->withInput();
            }
            if ($amount > $remaining) {
                return back()->withErrors(['amount' => 'Jumlah melebihi sisa tagihan'])->withInput();
            }
        }
        return DB::transaction(function () use ($purchase, $data, $amount, $remaining) {
            $payment = \App\Models\PurchasePayment::create([
                'purchase_id' => $purchase->id,
                'user_id' => auth()->id(),
                'payment_date' => now(),
                'method' => $data['method'],
                'amount' => $amount,
                'notes' => $data['notes'] ?? null,
            ]);
            
            // Update status if fully paid
            $newPaid = (float) $purchase->payments()->sum('amount');
            if ($newPaid >= $purchase->total_amount - 0.01) {
                $purchase->update(['status' => 'paid']);
            } elseif ($purchase->status === 'draft') {
                $purchase->update(['status' => 'partial']);
            }

            if ($data['method'] !== 'DP_OFFSET') {
                // Find AP Account
                $apAcc = ChartOfAccount::where('code', '2101')->first()
                         ?? ChartOfAccount::where('type', 'LIABILITY')->where('name', 'like', '%Hutang%')->first()
                         ?? ChartOfAccount::where('type', 'LIABILITY')->first();
                         
                if (!$apAcc) {
                     throw new \Exception("Akun Hutang (AP) tidak ditemukan. Harap buat akun Liability terlebih dahulu.");
                }

                $purchaseAccount = ChartOfAccount::where('code', '5-101')->first();
                $cashBookAccountId = $purchaseAccount ? $purchaseAccount->id : $apAcc->id;

                \App\Models\CashBook::create([
                    'transaction_date' => now(),
                    'category' => 'cash_out',
                    'source_type' => 'purchase',
                    'source_id' => $purchase->id,
                    'account_id' => $cashBookAccountId, // Debit Purchase (5-101) instead of AP for CashBook view
                    'cash_account_id' => $data['payment_account_id'],
                    'amount' => $amount,
                    'currency' => $purchase->currency,
                    'notes' => $data['notes'] ?? ('Pembayaran pembelian ' . $purchase->number),
                ]);

                // Create Journal Entry
                $entry = JournalEntry::create([
                    'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                    'entry_date' => now(),
                    'description' => 'Pembayaran Pembelian ' . $purchase->number,
                    'source_type' => 'purchase_payment',
                    'source_id' => $payment->id,
                ]);

                // Debit: AP Account
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $apAcc->id,
                    'debit' => $amount,
                    'credit' => 0,
                    'memo' => 'Pembayaran Hutang Usaha',
                ]);

                // Credit: Payment Account (Asset/Cash/Bank)
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id' => $data['payment_account_id'],
                    'debit' => 0,
                    'credit' => $amount,
                    'memo' => 'Pengeluaran Kas/Bank',
                ]);
            }
            
            return redirect()->route('purchases.show', $purchase)->with('success', 'Pembayaran berhasil disimpan!');
        });
    }


    private function makeNumber(): string
    {
        do {
            $number = 'PB-' . date('ymd') . '-' . Str::upper(Str::random(5));
        } while (Purchase::where('number', $number)->exists());
        return $number;
    }
}
