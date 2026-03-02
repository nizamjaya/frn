<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\StockBalance;
use App\Models\SaleItem;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\CustomerCredit;
use App\Models\CreditApplication;
use App\Models\BankLoan;
use App\Models\BankLoanTransaction;
use App\Models\CashBook;
use App\Models\InventoryMovement;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            // 1. Transaction Summaries
            $totalSales = Sale::sum('total_amount');
            $totalPurchases = Purchase::sum('total_amount');
            
            // 2. Stock Health
            $totalStockValue = StockBalance::sum(DB::raw('quantity_on_hand * avg_cost'));
            $totalStockKg = StockBalance::sum('quantity_on_hand');

            // 3. Daily Inventory Movement
            $today = now()->format('Y-m-d');
            $totalInToday = InventoryMovement::whereDate('movement_date', $today)
                ->where('movement_type', 'IN')
                ->sum('quantity');
            
            $totalOutToday = InventoryMovement::whereDate('movement_date', $today)
                ->where('movement_type', 'OUT')
                ->sum('quantity');

            // 4. Daily Expenses & Purchases
            $totalExpensesToday = Expense::whereDate('expense_date', $today)->sum('amount');
            $totalPurchasesToday = Purchase::whereDate('purchase_date', $today)->sum('total_amount');
            $totalOutflowsToday = $totalExpensesToday + $totalPurchasesToday;

            // 5. Selisih Transaksi Harian
            $totalSalesToday = Sale::whereDate('sale_date', $today)->sum('total_amount');
            $cashInflowToday = $totalPurchasesToday - $totalSalesToday - $totalExpensesToday;

        // Fast Moving: Top 5 materials sold in last 30 days (by frequency/count of items)
        $fastMoving = SaleItem::select('material_id', DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('material_id')
            ->orderByDesc('count')
            ->limit(5)
            ->with('material')
            ->get();

        // Active Materials in last 90 days
        $activeMaterialIds = SaleItem::where('created_at', '>=', now()->subDays(90))
            ->pluck('material_id')->unique();

        // Slow Moving: Materials with sales in last 90 days but not in fast moving (simplified logic: just show top sold in 90 days excluding top 30 days? Or just listing materials with low transaction count?)
        // Let's define Slow Moving as: Materials with < 5 transactions in last 90 days but > 0
        $slowMoving = SaleItem::select('material_id', DB::raw('count(*) as count'))
            ->where('created_at', '>=', now()->subDays(90))
            ->groupBy('material_id')
            ->having('count', '<', 5)
            ->limit(5)
            ->with('material')
            ->get();

        // Dead Moving: Stock > 0 but no sales in last 90 days
        $deadMoving = StockBalance::where('quantity_on_hand', '>', 0)
            ->whereNotIn('material_id', $activeMaterialIds)
            ->with('material')
            ->limit(5)
            ->get();

        // 3. Active Partners (Last 90 days)
        $activeSuppliersCount = Supplier::join('purchases', 'suppliers.id', '=', 'purchases.supplier_id')
            ->where('purchases.purchase_date', '>=', now()->subDays(90))
            ->distinct('suppliers.id')
            ->count('suppliers.id');

        $activeCustomersCount = Customer::join('sales', 'customers.id', '=', 'sales.customer_id')
            ->where('sales.sale_date', '>=', now()->subDays(90))
            ->distinct('customers.id')
            ->count('customers.id');

        // 6. Top Active Partners with Transaction Details (Last 90 Days) - Optimized
        $activeSuppliers = Purchase::where('purchase_date', '>=', now()->subDays(90))
            ->join('suppliers', 'purchases.supplier_id', '=', 'suppliers.id')
            ->select('suppliers.name', DB::raw('COUNT(*) as transaction_count'))
            ->groupBy('suppliers.id', 'suppliers.name')
            ->orderByDesc('transaction_count')
            ->limit(3)
            ->get();

        $activeCustomers = Sale::where('sale_date', '>=', now()->subDays(90))
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->select('customers.name', DB::raw('COUNT(*) as transaction_count'))
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('transaction_count')
            ->limit(3)
            ->get();

        // 4. Financials
        $totalExpenses = Expense::sum('amount');
        // Simple Profit approximation: Revenue - Cost (Purchases) - Expenses
        // Note: This is Cash/Transaction flow based, not true accounting Profit which uses COGS.
        // For accurate COGS, we would need to sum SaleItem Cost.
        // Let's try to get COGS if possible. SaleItem doesn't store cost.
        // We will stick to Sales - Purchases - Expenses for now, but label it "Net Cash Flow Est." or just "Laba Rugi (Est)"
        $profitLoss = $totalSales - $totalPurchases - $totalExpenses;

        // Unpaid Debts (Hutang Dagang) - Hanya yang belum lunas
        $unpaidDebts = Purchase::where('status', '!=', 'paid')
            ->sum(DB::raw('total_amount - (SELECT COALESCE(SUM(amount), 0) FROM purchase_payments WHERE purchase_payments.purchase_id = purchases.id)'));

        // Unpaid Receivables (Piutang Dagang) - Hanya yang belum lunas
        $unpaidReceivables = Sale::where('status', '!=', 'paid')
            ->sum(DB::raw('total_amount - (SELECT COALESCE(SUM(amount), 0) FROM sale_payments WHERE sale_payments.sale_id = sales.id)'));

        // Customer Credit (Sisa Hutang Bon Customer / Deposit)
        $customerCreditBalance = CustomerCredit::sum('amount') - CreditApplication::sum('amount_applied');

        // Bank Loan (Sisa Hutang Bank)
        $bankLoanBalance = BankLoanTransaction::where('type', 'disbursement')->sum('amount') - 
                           BankLoanTransaction::where('type', 'repayment')->sum('amount');

        // Current Cash Balance (Saldo Kas)
        $cashBalance = CashBook::sum(DB::raw("CASE WHEN category = 'cash_in' THEN amount ELSE -amount END"));
        
        // Total Kas untuk Dashboard (Sama seperti di CashBookController)
        $totalCashIn = CashBook::where('category', 'cash_in')->sum('amount');
        $totalCashOut = CashBook::where('category', 'cash_out')->sum('amount');
        $total = $totalCashIn - $totalCashOut;

        return view('dashboard', compact(
            'user',
            'totalSales',
            'totalPurchases',
            'totalStockValue',
            'totalStockKg',
            'totalInToday',
            'totalOutToday',
            'totalOutflowsToday',
            'cashInflowToday',
            'fastMoving',
            'slowMoving',
            'deadMoving',
            'activeSuppliersCount',
            'activeCustomersCount',
            'activeSuppliers',
            'activeCustomers',
            'profitLoss',
            'unpaidDebts',
            'unpaidReceivables',
            'customerCreditBalance',
            'bankLoanBalance',
            'cashBalance',
            'total'
        ));
        
        } catch (\Exception $e) {
            // Log error and return with default values
            \Log::error('Dashboard error: ' . $e->getMessage());
            
            return view('dashboard', [
                'user' => Auth::user(),
                'totalSales' => 0,
                'totalPurchases' => 0,
                'totalStockValue' => 0,
                'totalStockKg' => 0,
                'totalInToday' => 0,
                'totalOutToday' => 0,
                'totalOutflowsToday' => 0,
                'cashInflowToday' => 0,
                'fastMoving' => collect(),
                'slowMoving' => collect(),
                'deadMoving' => collect(),
                'activeSuppliersCount' => 0,
                'activeCustomersCount' => 0,
                'activeSuppliers' => collect(),
                'activeCustomers' => collect(),
                'profitLoss' => 0,
                'unpaidDebts' => 0,
                'unpaidReceivables' => 0,
                'customerCreditBalance' => 0,
                'bankLoanBalance' => 0,
                'cashBalance' => 0,
                'total' => 0,
            ]);
        }
    }
}

