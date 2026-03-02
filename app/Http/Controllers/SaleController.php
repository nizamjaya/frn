<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Customer;
use App\Models\CustomerCredit;
use App\Models\CreditApplication;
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

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'payments.deductions']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->orderByDesc('sale_date')
                       ->orderByDesc('created_at')
                       ->paginate(10)
                       ->withQueryString();
        
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        $expenseAccounts = ChartOfAccount::where('type', 'EXPENSE')->orderBy('code')->get();
        return view('sales.create', compact('customers', 'warehouses', 'materials', 'expenseAccounts'));
    }

    public function getCustomerBalance($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['balance' => 0]);
        }
        
        // Hitung Saldo Bon (Hutang Customer ke Kita)
        // Logika: Total Sales - Total Pembayaran
        $totalSales = Sale::where('customer_id', $customer->id)->sum('total_amount');
        $totalPayments = \App\Models\SalePayment::whereHas('sale', function($q) use ($customer) {
            $q->where('customer_id', $customer->id);
        })->sum('amount');
        
        $balance = $totalSales - $totalPayments;
        
        // Alternatif: Cek CustomerCredit jika ada deposit (saldo positif kita bawa uang customer)
        // Tapi "Bon" biasanya hutang.
        
        return response()->json([
            'balance' => $balance,
            'credit_limit' => $customer->credit_limit
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sale_date' => ['required', 'date'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'currency' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'in:draft,partial,paid'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'items.*.quantity_weight' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'array'],
            'deductions.*.type' => ['required', 'string', 'in:Biaya Bongkar,Bon Sopir,Potongan Lain-lain'],
            'deductions.*.account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'deductions.*.amount' => ['required', 'numeric', 'min:0'],
        ]);

        $status = $data['status'] ?? 'draft';
        $currency = $data['currency'] ?? 'IDR';

        // Check Credit Limit
        $totalNewAmount = 0;
        foreach ($data['items'] as $item) {
            $totalNewAmount += round($item['quantity_weight'] * $item['unit_price'], 2);
        }
        
        // Subtract deductions from effective debt calculation?
        // Usually credit limit applies to the Net Amount (Tagihan)
        $totalDeduction = 0;
        if (isset($data['deductions'])) {
            foreach ($data['deductions'] as $d) {
                $totalDeduction += $d['amount'];
            }
        }
        $totalNewAmount -= $totalDeduction;

        $customer = Customer::find($data['customer_id']);
        if ($customer && $customer->credit_limit > 0) {
            // Calculate current outstanding debt (Total Sales - Total Payments)
            $totalSales = Sale::where('customer_id', $customer->id)->sum('total_amount');
            $totalPayments = \App\Models\SalePayment::whereHas('sale', function($q) use ($customer) {
                $q->where('customer_id', $customer->id);
            })->sum('amount');
            
            $currentDebt = $totalSales - $totalPayments;

            if (($currentDebt + $totalNewAmount) > $customer->credit_limit) {
                $remainingLimit = max(0, $customer->credit_limit - $currentDebt);
                return back()->withErrors(['customer_id' => 'Limit kredit customer terlampaui! Limit: Rp ' . number_format($customer->credit_limit, 0, ',', '.') . '. Utang saat ini: Rp ' . number_format($currentDebt, 0, ',', '.') . '. Sisa limit: Rp ' . number_format($remainingLimit, 0, ',', '.') . '. Total transaksi ini: Rp ' . number_format($totalNewAmount, 0, ',', '.')])->withInput();
            }
        }

        return DB::transaction(function () use ($data, $status, $currency) {
            $number = $this->makeNumber();
            $sale = Sale::create([
                'number' => $number,
                'sale_date' => $data['sale_date'],
                'customer_id' => $data['customer_id'],
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'user_id' => auth()->id(),
                'total_weight' => 0,
                'total_amount' => 0,
                'currency' => $currency,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
            ]);

            $totalWeight = 0;
            $totalAmount = 0;
            $totalCost = 0;
            $totalDeduction = 0;
            $changedMaterials = [];
            foreach ($data['items'] as $item) {
                $amount = round($item['quantity_weight'] * $item['unit_price'], 2);
                SaleItem::create([
                    'sale_id' => $sale->id,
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
                        'price_type' => 'sell',
                        'effective_date' => $sale->sale_date,
                    ],
                    [
                        'price' => $item['unit_price'],
                        'currency' => $currency,
                    ]
                );

                if (!empty($sale->warehouse_id)) {
                    // Get Cost Price from StockBalance
                    $stock = StockBalance::where('warehouse_id', $sale->warehouse_id)
                        ->where('material_id', $item['material_id'])
                        ->first();
                    $costPrice = $stock ? $stock->avg_cost : 0;
                    $totalCostItem = round($item['quantity_weight'] * $costPrice, 2);

                    InventoryMovement::create([
                        'movement_date' => $sale->sale_date,
                        'warehouse_id' => $sale->warehouse_id,
                        'material_id' => $item['material_id'],
                        'quantity' => $item['quantity_weight'] * -1,
                        'unit_cost' => $costPrice,
                        'amount' => $totalCostItem * -1,
                        'movement_type' => 'OUT',
                        'reference_type' => 'sale',
                        'reference_id' => $sale->id,
                    ]);
                    $changedMaterials[$item['material_id']] = true;
                    $totalCost += $totalCostItem;
                }
            }


            // Adjust Total Amount (Net)
            $netAmount = $totalAmount - $totalDeduction;

            $sale->update([
                'total_weight' => $totalWeight,
                'total_amount' => $netAmount,
            ]);
            if (!empty($sale->warehouse_id)) {
                foreach (array_keys($changedMaterials) as $mid) {
                    StockBalance::recalcPair($sale->warehouse_id, $mid);
                }
            }

            // Create Journal Entry
            $journal = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $sale->sale_date,
                'description' => 'Penjualan ' . $sale->number,
                'source_type' => 'sale',
                'source_id' => $sale->id,
            ]);

            // Find Accounts
            $arAcc = ChartOfAccount::where('code', '1102')->first() 
                     ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Piutang%')->first()
                     ?? ChartOfAccount::where('type', 'ASSET')->first();
            
            $revAcc = ChartOfAccount::where('type', 'REVENUE')->where('name', 'like', '%Penjualan%')->first()
                      ?? ChartOfAccount::where('type', 'REVENUE')->first();
            
            $cogsAcc = ChartOfAccount::where('type', 'EXPENSE')->where('name', 'like', '%HPP%')->first()
                       ?? ChartOfAccount::where('type', 'EXPENSE')->where('name', 'like', '%Pokok%')->first()
                       ?? ChartOfAccount::where('type', 'EXPENSE')->first();
            
            $invAcc = ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Persediaan%')->first()
                      ?? ChartOfAccount::where('type', 'ASSET')->first();

            if ($arAcc && $revAcc) {
                // Debit AR
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $arAcc->id,
                    'debit' => $netAmount,
                    'credit' => 0,
                    'memo' => 'Piutang Penjualan',
                ]);
                // Credit Revenue
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $revAcc->id,
                    'debit' => 0,
                    'credit' => $netAmount,
                    'memo' => 'Pendapatan Penjualan',
                ]);
            }
            
            if ($totalCost > 0 && $cogsAcc && $invAcc) {
                // Debit COGS
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $cogsAcc->id,
                    'debit' => $totalCost,
                    'credit' => 0,
                    'memo' => 'HPP Penjualan',
                ]);
                // Credit Inventory
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $invAcc->id,
                    'debit' => 0,
                    'credit' => $totalCost,
                    'memo' => 'Pengurangan Persediaan',
                ]);
            }

            // Handle Immediate Payment if Status is Paid
            if ($status === 'paid' && $netAmount > 0) {
                 // Create Payment
                 $payment = \App\Models\SalePayment::create([
                    'sale_id' => $sale->id,
                    'user_id' => auth()->id(),
                    'payment_date' => $sale->sale_date,
                    'method' => 'CASH', // Default to CASH for quick sales
                    'amount' => $netAmount,
                    'notes' => 'Pembayaran Langsung (Cash Sales)',
                ]);

                // Determine Accounts
                $saleAccount = ChartOfAccount::where('code', '4-101')->first();
                $saleAccountId = $saleAccount ? $saleAccount->id : ($arAcc ? $arAcc->id : null);

                // Find a default cash account
                $cashAcc = ChartOfAccount::where('code', '1-101')->first() 
                           ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Kas%')->first();
                
                if ($saleAccountId && $cashAcc) {
                    \App\Models\CashBook::create([
                        'transaction_date' => $sale->sale_date,
                        'category' => 'cash_in',
                        'source_type' => 'sale_payment',
                        'source_id' => $payment->id,
                        'account_id' => $saleAccountId,
                        'cash_account_id' => $cashAcc->id,
                        'amount' => $netAmount,
                        'currency' => $currency,
                        'notes' => 'Pembayaran Penjualan ' . $sale->number,
                    ]);
                    
                    // Create Payment Journal (Debit Cash, Credit AR)
                    $paymentJournal = JournalEntry::create([
                        'number' => 'JRNL-PAY-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                        'entry_date' => $sale->sale_date,
                        'description' => 'Pembayaran Penjualan ' . $sale->number,
                        'source_type' => 'sale_payment',
                        'source_id' => $payment->id,
                    ]);
                    
                    // Debit Cash
                     JournalEntryLine::create([
                        'journal_entry_id' => $paymentJournal->id,
                        'account_id' => $cashAcc->id,
                        'debit' => $netAmount,
                        'credit' => 0,
                        'memo' => 'Penerimaan Kas',
                    ]);
                    
                    // Credit AR (to close the AR opened by Sale)
                    if ($arAcc) {
                         JournalEntryLine::create([
                            'journal_entry_id' => $paymentJournal->id,
                            'account_id' => $arAcc->id,
                            'debit' => 0,
                            'credit' => $netAmount,
                            'memo' => 'Pelunasan Piutang',
                        ]);
                    }
                }
            }

            return redirect()->route('sales.show', $sale)->with('success', 'Penjualan berhasil dibuat.');
        });
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'items.material', 'warehouse', 'payments.user', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        if (in_array($sale->status, ['partial', 'paid'])) {
            return redirect()->route('sales.show', $sale);
        }
        $customers = Customer::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('name')->get();
        $materials = Material::orderBy('name')->get();
        $sale->load('items');
        return view('sales.edit', compact('sale', 'customers', 'warehouses', 'materials'));
    }

    public function update(Request $request, Sale $sale)
    {
        if (in_array($sale->status, ['partial', 'paid'])) {
            return redirect()->route('sales.show', $sale);
        }

        $data = $request->validate([
            'sale_date' => ['required', 'date'],
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'warehouse_id' => ['nullable', 'integer', 'exists:warehouses,id'],
            'currency' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'in:draft,partial,paid'],
            'notes' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.material_id' => ['required', 'integer', 'exists:materials,id'],
            'items.*.quantity_weight' => ['required', 'numeric', 'min:0.001'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $status = $data['status'] ?? $sale->status;
        $currency = $data['currency'] ?? $sale->currency;

        // Check Credit Limit (Update)
        $totalNewAmount = 0;
        foreach ($data['items'] as $item) {
            $totalNewAmount += round($item['quantity_weight'] * $item['unit_price'], 2);
        }

        $customer = Customer::find($data['customer_id']);
        if ($customer && $customer->credit_limit > 0) {
            // Calculate current outstanding debt (Total Sales - Total Payments) excluding THIS sale
            $totalSales = Sale::where('customer_id', $customer->id)->where('id', '!=', $sale->id)->sum('total_amount');
            $totalPayments = \App\Models\SalePayment::whereHas('sale', function($q) use ($customer, $sale) {
                $q->where('customer_id', $customer->id)->where('id', '!=', $sale->id);
            })->sum('amount');
            
            // Also subtract payments made for THIS sale, because if we update the amount, the old payments still exist and reduce the debt.
            // Wait, if I increase the sale amount, the payments stay the same.
            // So Effective Debt = (Debt from Other Sales) + (New Amount of This Sale - Payments of This Sale)
            // Which simplifies to: (Total Sales Excl This) - (Total Payments Excl This) + (New Amount - Payments of This)
            // Which is: (Total Sales Excl This) - (Total Payments ALL) + New Amount.
            
            $totalPaymentsAll = \App\Models\SalePayment::whereHas('sale', function($q) use ($customer) {
                $q->where('customer_id', $customer->id);
            })->sum('amount');

            $debtExclThisSale = $totalSales - $totalPaymentsAll; // Note: this is technically "Debt from other sales" minus "Payments for this sale" which is weird.
            
            // Let's stick to standard definition:
            // Total Debt = (Sum of All Sales Amounts) - (Sum of All Payments)
            // New Total Debt = (Sum of Other Sales + New Amount) - (Sum of All Payments)
            
            $currentDebt = ($totalSales + $totalNewAmount) - $totalPaymentsAll;

            if ($currentDebt > $customer->credit_limit) {
                $remainingLimit = max(0, $customer->credit_limit - ($totalSales - $totalPaymentsAll)); // Remaining before this update (approx)
                // Actually accurate remaining limit before update is: Limit - (TotalSalesIncludingThisOldAmount - TotalPayments)
                return back()->withErrors(['customer_id' => 'Limit kredit customer terlampaui! Limit: Rp ' . number_format($customer->credit_limit, 0, ',', '.') . '. Total utang setelah perubahan: Rp ' . number_format($currentDebt, 0, ',', '.')])->withInput();
            }
        }

        return DB::transaction(function () use ($data, $status, $currency, $sale) {
            $sale->update([
                'sale_date' => $data['sale_date'],
                'customer_id' => $data['customer_id'],
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'currency' => $currency,
                'status' => $status,
                'notes' => $data['notes'] ?? null,
            ]);

            SaleItem::where('sale_id', $sale->id)->delete();
            InventoryMovement::where([
                'reference_type' => 'sale',
                'reference_id' => $sale->id,
            ])->delete();

            // Delete old Journal Entry
            $oldJournal = JournalEntry::where([
                'source_type' => 'sale',
                'source_id' => $sale->id,
            ])->first();
            if ($oldJournal) {
                JournalEntryLine::where('journal_entry_id', $oldJournal->id)->delete();
                $oldJournal->delete();
            }

            $totalWeight = 0;
            $totalAmount = 0;
            $totalCost = 0;
            $changedMaterials = [];
            foreach ($data['items'] as $item) {
                $amount = round($item['quantity_weight'] * $item['unit_price'], 2);
                SaleItem::create([
                    'sale_id' => $sale->id,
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
                        'price_type' => 'sell',
                        'effective_date' => $sale->sale_date,
                    ],
                    [
                        'price' => $item['unit_price'],
                        'currency' => $currency,
                    ]
                );

                if (!empty($sale->warehouse_id)) {
                    // Get Cost Price from StockBalance
                    $stock = StockBalance::where('warehouse_id', $sale->warehouse_id)
                        ->where('material_id', $item['material_id'])
                        ->first();
                    $costPrice = $stock ? $stock->avg_cost : 0;
                    $totalCostItem = round($item['quantity_weight'] * $costPrice, 2);

                    InventoryMovement::create([
                        'movement_date' => $sale->sale_date,
                        'warehouse_id' => $sale->warehouse_id,
                        'material_id' => $item['material_id'],
                        'quantity' => $item['quantity_weight'] * -1,
                        'unit_cost' => $costPrice,
                        'amount' => $totalCostItem * -1,
                        'movement_type' => 'OUT',
                        'reference_type' => 'sale',
                        'reference_id' => $sale->id,
                    ]);
                    $changedMaterials[$item['material_id']] = true;
                    $totalCost += $totalCostItem;
                }
            }
            $sale->update([
                'total_weight' => $totalWeight,
                'total_amount' => $totalAmount,
            ]);
            if (!empty($sale->warehouse_id)) {
                foreach (array_keys($changedMaterials) as $mid) {
                    StockBalance::recalcPair($sale->warehouse_id, $mid);
                }
            }

            // Create Journal Entry
            $journal = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => $sale->sale_date,
                'description' => 'Penjualan ' . $sale->number,
                'source_type' => 'sale',
                'source_id' => $sale->id,
            ]);

            // Find Accounts
            $arAcc = ChartOfAccount::where('code', '1102')->first() 
                     ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Piutang%')->first()
                     ?? ChartOfAccount::where('type', 'ASSET')->first();
            
            $revAcc = ChartOfAccount::where('type', 'REVENUE')->where('name', 'like', '%Penjualan%')->first()
                      ?? ChartOfAccount::where('type', 'REVENUE')->first();
            
            $cogsAcc = ChartOfAccount::where('type', 'EXPENSE')->where('name', 'like', '%HPP%')->first()
                       ?? ChartOfAccount::where('type', 'EXPENSE')->where('name', 'like', '%Pokok%')->first()
                       ?? ChartOfAccount::where('type', 'EXPENSE')->first();
            
            $invAcc = ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Persediaan%')->first()
                      ?? ChartOfAccount::where('type', 'ASSET')->first();

            if ($arAcc && $revAcc) {
                // Debit AR
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $arAcc->id,
                    'debit' => $totalAmount,
                    'credit' => 0,
                    'memo' => 'Piutang Penjualan',
                ]);
                // Credit Revenue
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $revAcc->id,
                    'debit' => 0,
                    'credit' => $totalAmount,
                    'memo' => 'Pendapatan Penjualan',
                ]);
            }
            
            if ($totalCost > 0 && $cogsAcc && $invAcc) {
                // Debit COGS
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $cogsAcc->id,
                    'debit' => $totalCost,
                    'credit' => 0,
                    'memo' => 'HPP Penjualan',
                ]);
                // Credit Inventory
                JournalEntryLine::create([
                    'journal_entry_id' => $journal->id,
                    'account_id' => $invAcc->id,
                    'debit' => 0,
                    'credit' => $totalCost,
                    'memo' => 'Pengurangan Persediaan',
                ]);
            }

            // Handle Immediate Payment if Status is Paid (Update)
            if ($status === 'paid' && $netAmount > 0) {
                $existingPayment = \App\Models\SalePayment::where('sale_id', $sale->id)->exists();
                
                if (!$existingPayment) {
                     // Create Payment
                     $payment = \App\Models\SalePayment::create([
                        'sale_id' => $sale->id,
                        'user_id' => auth()->id(),
                        'payment_date' => $sale->sale_date,
                        'method' => 'CASH', // Default to CASH
                        'amount' => $netAmount,
                        'notes' => 'Pembayaran Langsung (Cash Sales) via Update',
                    ]);
    
                    // Determine Accounts
                    $saleAccount = ChartOfAccount::where('code', '4-101')->first();
                    $saleAccountId = $saleAccount ? $saleAccount->id : ($arAcc ? $arAcc->id : null);
    
                    // Find a default cash account
                    $cashAcc = ChartOfAccount::where('code', '1-101')->first() 
                               ?? ChartOfAccount::where('type', 'ASSET')->where('name', 'like', '%Kas%')->first()
                               ?? ChartOfAccount::where('type', 'ASSET')->first();
                    
                    if ($saleAccountId && $cashAcc) {
                        \App\Models\CashBook::create([
                            'transaction_date' => $sale->sale_date,
                            'category' => 'cash_in',
                            'source_type' => 'sale_payment',
                            'source_id' => $payment->id,
                            'account_id' => $saleAccountId,
                            'cash_account_id' => $cashAcc->id,
                            'amount' => $netAmount,
                            'currency' => $currency,
                            'notes' => 'Pembayaran Penjualan ' . $sale->number,
                        ]);
                        
                        // Create Payment Journal
                        $paymentJournal = JournalEntry::create([
                            'number' => 'JRNL-PAY-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                            'entry_date' => $sale->sale_date,
                            'description' => 'Pembayaran Penjualan ' . $sale->number,
                            'source_type' => 'sale_payment',
                            'source_id' => $payment->id,
                        ]);
                        
                        // Debit Cash
                         JournalEntryLine::create([
                            'journal_entry_id' => $paymentJournal->id,
                            'account_id' => $cashAcc->id,
                            'debit' => $netAmount,
                            'credit' => 0,
                            'memo' => 'Penerimaan Kas',
                        ]);
                        
                        // Credit AR
                        if ($arAcc) {
                             JournalEntryLine::create([
                                'journal_entry_id' => $paymentJournal->id,
                                'account_id' => $arAcc->id,
                                'debit' => 0,
                                'credit' => $netAmount,
                                'memo' => 'Pelunasan Piutang',
                            ]);
                        }
                    }
                }
            }

            return redirect()->route('sales.show', $sale)->with('success', 'Penjualan berhasil diperbarui.');
        });
    }

    public function destroy(Sale $sale)
    {
        if (in_array($sale->status, ['partial', 'paid'])) {
            return redirect()->route('sales.show', $sale);
        }
        return DB::transaction(function () use ($sale) {
            InventoryMovement::where([
                'reference_type' => 'sale',
                'reference_id' => $sale->id,
            ])->delete();
            $sale->delete();
            return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus.');
        });
    }

    public function invoice(Request $request, Sale $sale)
    {
        $sale->load(['customer', 'items.material', 'warehouse', 'payments.user', 'user']);
        $paid = (float) $sale->payments()->sum('amount');
        $remaining = max(0, (float)$sale->total_amount - $paid);
        $now = now();

        if ($request->has('export_pdf')) {
            $pdf = Pdf::loadView('sales.invoice_pdf', compact('sale', 'paid', 'remaining', 'now'));
            $pdf->setPaper('a4', 'portrait');
            return $pdf->download('invoice-' . $sale->number . '.pdf');
        }

        return view('sales.invoice', compact('sale','paid','remaining','now'));
    }

    private function makeNumber(): string
    {
        do {
            $number = 'PJ-' . date('ymd') . '-' . Str::upper(Str::random(5));
        } while (Sale::where('number', $number)->exists());
        return $number;
    }

    public function paymentForm(Sale $sale)
    {
        $sale->load(['customer','payments.user', 'user']);
        $paid = (float) $sale->payments()->sum('amount');
        
        // Calculate deductions
        $deductionsAmount = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
            $q->where('sale_id', $sale->id);
        })->sum('amount');
        
        $totalPaid = $paid + $deductionsAmount;
        $remaining = max(0, (float)$sale->total_amount - $totalPaid);

        // Get Cash/Bank Accounts
        $depositAccounts = ChartOfAccount::where('type', 'ASSET')
            ->where(function($q) {
                $q->where('name', 'like', '%Kas%')
                  ->orWhere('name', 'like', '%Bank%')
                  ->orWhere('code', 'like', '1-1%');
            })->orderBy('code')->get();

        // Default to "Uang Drawer" (1-101) or "Celengan" (1-105) or first available
        $defaultAccount = $depositAccounts->firstWhere('code', '1-101') 
                         ?? $depositAccounts->firstWhere('code', '1-105') 
                         ?? $depositAccounts->first();
        $defaultAccountId = $defaultAccount ? $defaultAccount->id : null;
            
        $revenueAccounts = ChartOfAccount::where('type', 'REVENUE')->orderBy('code')->get();
        
        // Ambil akun Expense dan Liability (untuk Potong DP/Bon)
        $deductionAccounts = ChartOfAccount::whereIn('type', ['EXPENSE', 'LIABILITY'])
            ->orderBy('type')
            ->orderBy('code')
            ->get();
        
        // Calculate available credit for this customer
        $customerCredits = CustomerCredit::where('customer_id', $sale->customer_id)
            ->where('is_applied', false)
            ->get();
            
        $creditBalance = 0;
        foreach($customerCredits as $credit) {
            $applied = $credit->applications()->sum('amount_applied');
            $creditBalance += ($credit->amount - $applied);
        }

        return view('sales.payment', compact('sale', 'paid', 'remaining', 'creditBalance', 'depositAccounts', 'defaultAccountId', 'revenueAccounts', 'deductionAccounts'));
    }

    public function pay(Request $request, Sale $sale)
    {
        $paid = (float) $sale->payments()->sum('amount');
        
        // Calculate existing deductions
        $existingDeductions = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
            $q->where('sale_id', $sale->id);
        })->sum('amount');
        
        $totalPaid = $paid + $existingDeductions;
        $remaining = max(0, $sale->total_amount - $totalPaid);
        
        $data = $request->validate([
            'method' => ['required', 'string'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_account_id' => ['nullable', 'required_if:method,CASH_TRANSFER', 'exists:chart_of_accounts,id'],
            'revenue_account_id' => ['nullable', 'exists:chart_of_accounts,id'],
            'notes' => ['nullable', 'string'],
            'deductions' => ['nullable', 'array'],
            'deductions.*.type' => ['required', 'string', 'in:Biaya Bongkar,Bon Sopir,Potongan Lain-lain,Potong DP/Bon'],
            'deductions.*.account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'deductions.*.amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $cashAmount = (float) ($data['amount'] ?? 0);
        
        // Calculate total deductions for this transaction
        $currentDeductionTotal = 0;
        if (isset($data['deductions'])) {
            foreach ($data['deductions'] as $d) {
                $currentDeductionTotal += $d['amount'];
            }
        }
        
        $totalTransactionValue = $cashAmount + $currentDeductionTotal;

        // Map CASH_TRANSFER to MANUAL_PARTIAL logic internally
        $internalMethod = 'MANUAL_PARTIAL';
        
        if ($totalTransactionValue <= 0) {
            return back()->withErrors(['amount' => 'Jumlah pembayaran atau potongan harus lebih dari 0'])->withInput();
        }
        // Allow slight floating point tolerance
        if ($totalTransactionValue > ($remaining + 0.01)) {
            return back()->withErrors(['amount' => 'Total pembayaran + potongan melebihi sisa tagihan'])->withInput();
        }
        
        // Handle "Potong DP/Bon" Deduction Validation
        // If there are deductions of type "Potong DP/Bon", check if customer has enough credit
        $potongBonAmount = 0;
        if (isset($data['deductions'])) {
            foreach ($data['deductions'] as $d) {
                if ($d['type'] === 'Potong DP/Bon') {
                    $potongBonAmount += $d['amount'];
                }
            }
        }
        
        if ($potongBonAmount > 0) {
             // Check available credit
            $customerCredits = CustomerCredit::where('customer_id', $sale->customer_id)
                ->where('is_applied', false)
                ->orderBy('credit_date', 'asc')
                ->get();
                
            $available = 0;
            foreach($customerCredits as $credit) {
                $applied = $credit->applications()->sum('amount_applied');
                $available += ($credit->amount - $applied);
            }
            
            if ($potongBonAmount > $available) {
                return back()->withErrors(['amount' => 'Saldo bon customer tidak mencukupi untuk potongan. Tersedia: Rp ' . number_format($available, 2)])->withInput();
            }
        }

        return DB::transaction(function () use ($sale, $data, $cashAmount, $internalMethod, $currentDeductionTotal, $potongBonAmount) {
            // Create Payment Record
            $payment = \App\Models\SalePayment::create([
                'sale_id' => $sale->id,
                'user_id' => auth()->id(),
                'payment_date' => now(),
                'method' => $internalMethod,
                'amount' => $cashAmount, // Only the actual payment/cut amount
                'notes' => $data['notes'] ?? null,
            ]);
            
            // Store Deductions
            if (isset($data['deductions'])) {
                foreach ($data['deductions'] as $d) {
                    \App\Models\SalePaymentDeduction::create([
                        'sale_payment_id' => $payment->id,
                        'deduction_type' => $d['type'],
                        'amount' => $d['amount'],
                        'chart_of_account_id' => $d['account_id'],
                        'notes' => null,
                    ]);
                }
            }

            // Create Journal Entry
            $journal = JournalEntry::create([
                'number' => 'JRNL-' . now()->format('Ymd-His') . '-' . Str::upper(Str::random(4)),
                'entry_date' => now(),
                'description' => 'Pembayaran Penjualan ' . $sale->number . ($currentDeductionTotal > 0 ? ' (dengan potongan)' : ''),
                'source_type' => 'sale_payment',
                'source_id' => $payment->id,
            ]);
            
            // Credit AR (Total Reduction of Debt)
            $arAccountId = ChartOfAccount::where('code', '1102')->value('id'); // Piutang Usaha
            if (!$arAccountId) $arAccountId = ChartOfAccount::where('type', 'ASSET')->orderBy('id')->value('id');
            // Fallback extreme jika tidak ada ASSET sama sekali, ambil akun apapun
            if (!$arAccountId) $arAccountId = ChartOfAccount::value('id');
            
            if (!$arAccountId) {
                 throw new \Exception("Tidak ada data Akun (Chart of Account) di sistem. Harap buat akun terlebih dahulu.");
            }
            
            JournalEntryLine::create([
                'journal_entry_id' => $journal->id,
                'account_id' => $arAccountId,
                'debit' => 0,
                'credit' => $cashAmount + $currentDeductionTotal,
            ]);
            
            
            // Debit Payment Source (Cash/Transfer)
            // Use NET Amount (Actual Cash Received) as per user request "CASH IN = 700"
            if ($cashAmount > 0) {
                 // Debit Deposit Account
                 if (!empty($data['deposit_account_id'])) {
                     
                     JournalEntryLine::create([
                         'journal_entry_id' => $journal->id,
                         'account_id' => $data['deposit_account_id'],
                         'debit' => $cashAmount,
                         'credit' => 0,
                     ]);

                     $saleAccount = ChartOfAccount::where('code', '4-101')->first();
                     $saleAccountId = $saleAccount ? $saleAccount->id : $arAccountId;

                     \App\Models\CashBook::create([
                         'transaction_date' => now(),
                         'category' => 'cash_in',
                         'source_type' => 'sale_payment',
                         'source_id' => $payment->id,
                         'account_id' => $saleAccountId,
                         'cash_account_id' => $data['deposit_account_id'],
                         'amount' => $cashAmount,
                         'currency' => $sale->currency,
                         'notes' => $data['notes'] ?? ('Pembayaran Penjualan ' . $sale->number),
                     ]);
                 }
            }
            
            // Handle Deductions (Expense/Liability)
            if (isset($data['deductions'])) {
                foreach ($data['deductions'] as $d) {
                    
                    // Khusus untuk Potongan DP/Bon (Non-Cash / Liability Adjustment)
                    if ($d['type'] === 'Potong DP/Bon') {
                        // Debit Liability Account (Reducing Liability)
                        // Add Lines to current Journal
                        JournalEntryLine::create([
                            'journal_entry_id' => $journal->id,
                            'account_id' => $d['account_id'], // Liability Account
                            'debit' => $d['amount'],
                            'credit' => 0,
                            'memo' => 'Potongan DP/Bon',
                        ]);
                        
                        // Create CashBook entry for Administrative (Non-Cash) tracking
                        if (!empty($data['deposit_account_id'])) {
                             \App\Models\CashBook::create([
                                 'transaction_date' => now(),
                                 'category' => 'administrative',
                                 'source_type' => 'sale_payment',
                                 'source_id' => $payment->id,
                                 'account_id' => $d['account_id'], // Liability Account
                                 'cash_account_id' => $data['deposit_account_id'],
                                 'amount' => $d['amount'],
                                 'currency' => $sale->currency,
                                 'notes' => 'Potong DP/Bon (Administratif) - ' . $sale->number,
                             ]);
                        }
                    } 
                    // Untuk potongan fisik (Biaya Bongkar, Bon Sopir, dll) -> Expense
                    else if (in_array($d['type'], ['Biaya Bongkar', 'Bon Sopir', 'Potongan Lain-lain'])) {
                        
                        // Create Expense Record
                        if (!empty($data['deposit_account_id'])) {
                            \App\Models\Expense::create([
                                'expense_date' => now(),
                                'account_id' => $d['account_id'],
                                'payment_account_id' => $data['deposit_account_id'], 
                                'amount' => $d['amount'],
                                'currency' => $sale->currency,
                                'notes' => $d['type'] . ' Penjualan ' . $sale->number,
                            ]);
                            
                            // Add Debit Expense to the Main Journal
                            JournalEntryLine::create([
                                'journal_entry_id' => $journal->id,
                                'account_id' => $d['account_id'],
                                'debit' => $d['amount'],
                                'credit' => 0,
                                'memo' => $d['type'],
                            ]);

                            // DO NOT Credit Cash for the Expense here, because we are using Net Cash In method.
                            // The expense is deducted at source, so it never entered the Cash Account.
                            
                            // Create CashBook Entry for this Expense (Sales Deduction)
                            // Mark as 'sales_deduction' so it can be displayed as CASH OUT but excluded from physical cash balance
                            \App\Models\CashBook::create([
                                'transaction_date' => now(),
                                'category' => 'sales_deduction', // New category
                                'source_type' => 'expense',
                                'source_id' => $payment->id, 
                                'account_id' => $d['account_id'], 
                                'cash_account_id' => $data['deposit_account_id'],
                                'amount' => $d['amount'],
                                'currency' => $sale->currency,
                                'notes' => $d['type'] . ' (Potongan Penjualan ' . $sale->number . ')',
                            ]);
                        }
                    }
                }
            }
            
            // Update CustomerCredit if "Potong DP/Bon" was used
            if ($potongBonAmount > 0) {
                $toPay = $potongBonAmount;
                $customerCredits = CustomerCredit::where('customer_id', $sale->customer_id)
                    ->where('is_applied', false)
                    ->orderBy('credit_date', 'asc')
                    ->get();
                    
                foreach($customerCredits as $credit) {
                    if ($toPay <= 0) break;
                    $applied = $credit->applications()->sum('amount_applied');
                    $rem = $credit->amount - $applied;
                    if ($rem > 0) {
                        $use = min($rem, $toPay);
                        CreditApplication::create([
                            'customer_credit_id' => $credit->id,
                            'sale_id' => $sale->id,
                            'amount_applied' => $use,
                            'applied_at' => now(),
                        ]);
                        if (abs($rem - $use) < 0.001) $credit->update(['is_applied' => true]);
                        
                        // Note: Journal Entry for this liability reduction is ALREADY created above 
                        // via the Deduction Journal Entry Line (Debit Liability Account selected by user).
                        // We assume user selected the correct Liability Account in the Deduction form.
                        
                        $toPay -= $use;
                    }
                }
            }

            // Update Sale Status
            $newPaid = $sale->payments()->sum('amount');
            $newDeductions = \App\Models\SalePaymentDeduction::whereHas('salePayment', function($q) use ($sale) {
                $q->where('sale_id', $sale->id);
            })->sum('amount');
            
            $totalCovered = $newPaid + $newDeductions;
            
            if ($totalCovered >= ($sale->total_amount - 0.1)) {
                $sale->update(['status' => 'paid']);
            } else {
                $sale->update(['status' => 'partial']);
            }

            return redirect()->route('sales.show', $sale)->with('success', 'Pembayaran berhasil disimpan.');
        });
    }
}
