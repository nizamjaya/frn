<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Purchase;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TransactionReportController extends Controller
{
    public function index(Request $request)
    {
        // Filter params
        $search = $request->get('search');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // Defaults if not set: Current Month
        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        // --- Sales Query ---
        $salesQuery = Sale::query();
        if ($startDate) $salesQuery->whereDate('sale_date', '>=', $startDate);
        if ($endDate) $salesQuery->whereDate('sale_date', '<=', $endDate);
        if ($search) {
            $salesQuery->where(function($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        $totalSales = $salesQuery->sum('total_amount');
        $salesCount = $salesQuery->count();
        
        // Sales by Status dengan Payment Detail
        $salesByStatus = [];
        $salesCountByStatus = [];
        $salesWithDeductions = [];
        
        // Get all sales with their payments
        $allSales = $salesQuery->with('payments')->get();
        
        // Calculate status based on payments
        foreach ($allSales as $sale) {
            $totalPaid = 0;
            $hasDeductions = false;
            
            // Calculate total paid including DP_OFFSET/BON deductions
            foreach ($sale->payments as $payment) {
                $totalPaid += $payment->amount;
                // Check for deduction methods (DP_OFFSET, BON, etc.)
                if (in_array($payment->method, ['DP_OFFSET', 'BON', 'POTONG_BON'])) {
                    $hasDeductions = true;
                }
            }
            
            $remainingAmount = $sale->total_amount - $totalPaid;
            
            // Status logic: Lunas jika sisa <= 0 atau status = 'lunas'
            if ($sale->status === 'lunas' || $remainingAmount <= 0) {
                $status = 'lunas';
            } elseif ($totalPaid == 0) {
                $status = 'belum_lunas';
            } else {
                $status = 'bayar_sebagian';
            }
            
            if (!isset($salesByStatus[$status])) {
                $salesByStatus[$status] = 0;
                $salesCountByStatus[$status] = 0;
            }
            
            $salesByStatus[$status] += $sale->total_amount;
            $salesCountByStatus[$status]++;
            
            // Track transactions with deductions
            if ($hasDeductions && $status === 'lunas') {
                $salesWithDeductions[] = [
                    'number' => $sale->number,
                    'total_amount' => $sale->total_amount,
                    'total_paid' => $totalPaid,
                    'remaining' => $remainingAmount,
                    'payments' => $sale->payments->toArray()
                ];
            }
        }
        
        // Calculate remaining amounts per status
        $salesRemainingByStatus = [];
        foreach ($allSales as $sale) {
            $totalPaid = 0;
            
            // Calculate total paid including DP_OFFSET/BON deductions
            foreach ($sale->payments as $payment) {
                $totalPaid += $payment->amount;
            }
            
            $remainingAmount = max(0, $sale->total_amount - $totalPaid);
            
            // Status logic: Lunas jika sisa <= 0 atau status = 'lunas'
            if ($sale->status === 'lunas' || $remainingAmount <= 0) {
                $status = 'lunas';
            } elseif ($totalPaid == 0) {
                $status = 'belum_lunas';
            } else {
                $status = 'bayar_sebagian';
            }
            
            if (!isset($salesRemainingByStatus[$status])) {
                $salesRemainingByStatus[$status] = 0;
            }
            
            $salesRemainingByStatus[$status] += $remainingAmount;
        }

        // --- Purchases Query ---
        $purchasesQuery = Purchase::query();
        if ($startDate) $purchasesQuery->whereDate('purchase_date', '>=', $startDate);
        if ($endDate) $purchasesQuery->whereDate('purchase_date', '<=', $endDate);
        if ($search) {
            $purchasesQuery->where(function($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }
        $totalPurchases = $purchasesQuery->sum('total_amount');
        $purchasesCount = $purchasesQuery->count();
        
        // Purchases by Status dengan Payment Detail
        $purchasesByStatus = [];
        $purchasesCountByStatus = [];
        $purchasesWithDeductions = [];
        
        // Get all purchases with their payments
        $allPurchases = $purchasesQuery->with('payments')->get();
        
        // Calculate status based on payments
        foreach ($allPurchases as $purchase) {
            $totalPaid = 0;
            $hasDeductions = false;
            
            // Calculate total paid including DP_OFFSET/BON deductions
            foreach ($purchase->payments as $payment) {
                $totalPaid += $payment->amount;
                // Check for deduction methods (DP_OFFSET, BON, etc.)
                if (in_array($payment->method, ['DP_OFFSET', 'BON', 'POTONG_BON'])) {
                    $hasDeductions = true;
                }
            }
            
            $remainingAmount = $purchase->total_amount - $totalPaid;
            
            // Status logic: Lunas jika sisa <= 0 atau status = 'lunas'
            if ($purchase->status === 'lunas' || $remainingAmount <= 0) {
                $status = 'lunas';
            } elseif ($totalPaid == 0) {
                $status = 'belum_lunas';
            } else {
                $status = 'bayar_sebagian';
            }
            
            if (!isset($purchasesByStatus[$status])) {
                $purchasesByStatus[$status] = 0;
                $purchasesCountByStatus[$status] = 0;
            }
            
            $purchasesByStatus[$status] += $purchase->total_amount;
            $purchasesCountByStatus[$status]++;
            
            // Track transactions with deductions
            if ($hasDeductions && $status === 'lunas') {
                $purchasesWithDeductions[] = [
                    'number' => $purchase->number,
                    'total_amount' => $purchase->total_amount,
                    'total_paid' => $totalPaid,
                    'remaining' => $remainingAmount,
                    'payments' => $purchase->payments->toArray()
                ];
            }
        }
        
        // Calculate remaining amounts per status
        $purchasesRemainingByStatus = [];
        foreach ($allPurchases as $purchase) {
            $totalPaid = 0;
            
            // Calculate total paid including DP_OFFSET/BON deductions
            foreach ($purchase->payments as $payment) {
                $totalPaid += $payment->amount;
            }
            
            $remainingAmount = max(0, $purchase->total_amount - $totalPaid);
            
            // Status logic: Lunas jika sisa <= 0 atau status = 'lunas'
            if ($purchase->status === 'lunas' || $remainingAmount <= 0) {
                $status = 'lunas';
            } elseif ($totalPaid == 0) {
                $status = 'belum_lunas';
            } else {
                $status = 'bayar_sebagian';
            }
            
            if (!isset($purchasesRemainingByStatus[$status])) {
                $purchasesRemainingByStatus[$status] = 0;
            }
            
            $purchasesRemainingByStatus[$status] += $remainingAmount;
        }

        return view('transaction-reports.index', compact(
            'totalSales', 
            'salesCount', 
            'totalPurchases', 
            'purchasesCount', 
            'salesByStatus',
            'salesCountByStatus',
            'salesRemainingByStatus',
            'salesWithDeductions',
            'purchasesByStatus',
            'purchasesCountByStatus',
            'purchasesRemainingByStatus',
            'purchasesWithDeductions',
            'startDate', 
            'endDate', 
            'search'
        ));
    }
}
