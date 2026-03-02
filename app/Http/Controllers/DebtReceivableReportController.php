<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\CustomerCredit;
use App\Models\CreditApplication;
use App\Models\BankLoan;
use App\Models\BankLoanTransaction;
use App\Models\Supplier;
use App\Models\Customer;

class DebtReceivableReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Get filter parameters
            $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
            $endDate = $request->get('end_date', now()->format('Y-m-d'));
            $customerId = $request->get('customer_id');
            $transactionType = $request->get('transaction_type');

            // 1. Hutang Pembelian (Accounts Payable) - Hanya yang belum lunas
            $purchaseDebtsQuery = Purchase::with(['supplier', 'payments'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('purchase_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            $purchaseDebts = $purchaseDebtsQuery->get()->map(function ($purchase) {
                $totalPaid = $purchase->payments->sum('amount');
                $remaining = $purchase->total_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'id' => $purchase->id,
                    'type' => 'Pembelian',
                    'date' => $purchase->purchase_date,
                    'number' => $purchase->number,
                    'partner' => $purchase->supplier ? $purchase->supplier->name : 'Unknown',
                    'partner_id' => $purchase->supplier_id,
                    'total_amount' => $purchase->total_amount,
                    'paid_amount' => $totalPaid,
                    'remaining_amount' => $remaining,
                    'status' => $totalPaid == 0 ? 'unpaid' : ($remaining > 0 ? 'partial' : 'paid'),
                    'days_overdue' => $remaining > 0 && $purchase->due_date ? 
                        now()->diffInDays($purchase->due_date) : 0
                ];
            });
            
            // Filter out null values (hanya yang belum lunas)
            $purchaseDebts = $purchaseDebts->filter();

            // 2. Piutang Penjualan (Accounts Receivable)
            $saleReceivablesQuery = Sale::with(['customer', 'payments'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('sale_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            if ($customerId) {
                $saleReceivablesQuery->where('customer_id', $customerId);
            }

            $saleReceivables = $saleReceivablesQuery->get()->map(function ($sale) {
                $totalPaid = $sale->payments->sum('amount');
                $remaining = $sale->total_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'id' => $sale->id,
                    'type' => 'Penjualan',
                    'date' => $sale->sale_date,
                    'number' => $sale->number,
                    'partner' => $sale->customer ? $sale->customer->name : 'Unknown',
                    'partner_id' => $sale->customer_id,
                    'total_amount' => $sale->total_amount,
                    'paid_amount' => $totalPaid,
                    'remaining_amount' => $remaining,
                    'status' => $totalPaid == 0 ? 'unpaid' : ($remaining > 0 ? 'partial' : 'paid'),
                    'days_overdue' => $remaining > 0 && $sale->due_date ? 
                        now()->diffInDays($sale->due_date) : 0
                ];
            });
            
            // Filter out null values (hanya yang belum lunas)
            $saleReceivables = $saleReceivables->filter();

            // 3. Hutang Bank
            $bankLoanQuery = BankLoan::with(['transactions'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('disbursement_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            $bankLoans = $bankLoanQuery->get()->map(function ($loan) {
                $totalPaid = $loan->transactions
                    ->where('type', 'repayment')
                    ->sum('amount');
                $remaining = $loan->principal_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'id' => $loan->id,
                    'type' => 'Pinjaman Bank',
                    'date' => $loan->disbursement_date,
                    'number' => $loan->loan_no,
                    'partner' => $loan->bank_name,
                    'total_amount' => $loan->principal_amount,
                    'paid_amount' => $totalPaid,
                    'remaining_amount' => $remaining,
                    'status' => $totalPaid == 0 ? 'unpaid' : ($remaining > 0 ? 'partial' : 'paid'),
                    'days_overdue' => $remaining > 0 && $loan->due_date ? 
                        now()->diffInDays($loan->due_date) : 0
                ];
            });
            
            // Filter out null values (hanya yang belum lunas)
            $bankLoans = $bankLoans->filter();

            // 4. Bon Customer (Customer Credits)
            $customerCreditsQuery = CustomerCredit::with(['customer', 'applications'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('credit_date', [$startDate, $endDate])
                          ->orWhere('is_applied', false);
                });

            if ($customerId) {
                $customerCreditsQuery->where('customer_id', $customerId);
            }

            $customerCredits = $customerCreditsQuery->get()->map(function ($credit) {
                $totalApplied = $credit->applications->sum('amount_applied');
                $remaining = $credit->amount - $totalApplied;
                
                // Hanya include jika masih ada sisa
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'id' => $credit->id,
                    'type' => 'Bon Customer',
                    'date' => $credit->credit_date,
                    'number' => 'BC-' . str_pad($credit->id, 6, '0', STR_PAD_LEFT),
                    'partner' => $credit->customer ? $credit->customer->name : 'Unknown',
                    'partner_id' => $credit->customer_id,
                    'total_amount' => $credit->amount,
                    'paid_amount' => $totalApplied,
                    'remaining_amount' => $remaining,
                    'status' => $remaining > 0 ? 'active' : 'settled',
                    'days_overdue' => 0 // Bon customer doesn't have due date
                ];
            });
            
            // Filter out null values (hanya yang belum lunas)
            $customerCredits = $customerCredits->filter();

            // Combine all debts and receivables
            $allTransactions = collect()
                ->merge($purchaseDebts)
                ->merge($bankLoans)
                ->merge($saleReceivables)
                ->merge($customerCredits)
                ->sortByDesc('date');

            // Filter by transaction type if specified
            if ($transactionType) {
                $allTransactions = $allTransactions->filter(function ($transaction) use ($transactionType) {
                    switch ($transactionType) {
                        case 'pembelian':
                            return $transaction['type'] === 'Pembelian';
                        case 'pinjaman_bank':
                            return $transaction['type'] === 'Pinjaman Bank';
                        case 'penjualan':
                            return $transaction['type'] === 'Penjualan';
                        case 'bon_customer':
                            return $transaction['type'] === 'Bon Customer';
                        default:
                            return true;
                    }
                });
            }

            // Calculate summaries based on filtered data
            $filteredPurchaseDebts = $allTransactions->where('type', 'Pembelian');
            $filteredBankLoans = $allTransactions->where('type', 'Pinjaman Bank');
            $filteredSaleReceivables = $allTransactions->where('type', 'Penjualan');
            $filteredCustomerCredits = $allTransactions->where('type', 'Bon Customer');

            $totalHutang = $filteredPurchaseDebts->sum('remaining_amount') + 
                           $filteredBankLoans->sum('remaining_amount');
            $totalPiutang = $filteredSaleReceivables->sum('remaining_amount') + 
                            $filteredCustomerCredits->sum('remaining_amount');

            $hutangDetails = [
                'pembelian' => $filteredPurchaseDebts->sum('remaining_amount'),
                'bank_loan' => $filteredBankLoans->sum('remaining_amount'),
                'total' => $totalHutang
            ];

            $piutangDetails = [
                'penjualan' => $filteredSaleReceivables->sum('remaining_amount'),
                'customer_credit' => $filteredCustomerCredits->sum('remaining_amount'),
                'total' => $totalPiutang
            ];

            // Get filter options
            $customers = Customer::orderBy('name')->get(['id', 'name']);

            return view('reports.debt_receivable', compact(
                'allTransactions',
                'hutangDetails',
                'piutangDetails',
                'totalHutang',
                'totalPiutang',
                'startDate',
                'endDate',
                'customerId',
                'customers'
            ));

        } catch (\Exception $e) {
            \Log::error('Debt Receivable Report Error: ' . $e->getMessage());
            
            return view('reports.debt_receivable', [
                'allTransactions' => collect(),
                'hutangDetails' => ['pembelian' => 0, 'bank_loan' => 0, 'total' => 0],
                'piutangDetails' => ['penjualan' => 0, 'customer_credit' => 0, 'total' => 0],
                'totalHutang' => 0,
                'totalPiutang' => 0,
                'customers' => collect(),
                'startDate' => now()->subDays(30)->format('Y-m-d'),
                'endDate' => now()->format('Y-m-d'),
                'customerId' => null
            ]);
        }
    }

    public function export(Request $request)
    {
    $saleReceivablesQuery = Sale::with(['customer', 'payments'])
        ->where(function($query) use ($startDate, $endDate) {
            $query->whereBetween('sale_date', [$startDate, $endDate])
                  ->orWhere('status', '!=', 'paid');
        });
        try {
            // Get same data as index method
            $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
            $endDate = $request->get('end_date', now()->format('Y-m-d'));
            $supplierId = $request->get('supplier_id');
            $customerId = $request->get('customer_id');
            $transactionType = $request->get('transaction_type');

            // Reuse the same logic from index method - Hanya yang belum lunas
            $purchaseDebtsQuery = Purchase::with(['supplier', 'payments'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('purchase_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            if ($supplierId) {
                $purchaseDebtsQuery->where('supplier_id', $supplierId);
            }

            $purchaseDebts = $purchaseDebtsQuery->get()->map(function ($purchase) {
                $totalPaid = $purchase->payments->sum('amount');
                $remaining = $purchase->total_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'Tanggal' => \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y'),
                    'Nomor' => $purchase->number,
                    'Tipe' => 'Pembelian',
                    'Partner' => $purchase->supplier ? $purchase->supplier->name : 'Unknown',
                    'Total' => $purchase->total_amount,
                    'Dibayar' => $totalPaid,
                    'Sisa' => $remaining,
                    'Status' => $purchase->status,
                    'Jatuh Tempo (hari)' => $purchase->status !== 'paid' && $purchase->due_date ? 
                        now()->diffInDays($purchase->due_date) : 0
                ];
            });

            $saleReceivablesQuery = Sale::with(['customer', 'payments'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('sale_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            if ($customerId) {
                $saleReceivablesQuery->where('customer_id', $customerId);
            }

            $saleReceivables = $saleReceivablesQuery->get()->map(function ($sale) {
                $totalPaid = $sale->payments->sum('amount');
                $remaining = $sale->total_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'Tanggal' => \Carbon\Carbon::parse($sale->sale_date)->format('d/m/Y'),
                    'Nomor' => $sale->number,
                    'Tipe' => 'Penjualan',
                    'Partner' => $sale->customer ? $sale->customer->name : 'Unknown',
                    'Total' => $sale->total_amount,
                    'Dibayar' => $totalPaid,
                    'Sisa' => $remaining,
                    'Status' => $totalPaid == 0 ? 'Belum Lunas' : ($remaining > 0 ? 'Bayar Sebagian' : 'Lunas'),
                    'Jatuh Tempo (hari)' => $remaining > 0 && $sale->due_date ? 
                        now()->diffInDays($sale->due_date) : 0
                ];
            });

            $bankLoanQuery = BankLoan::with(['transactions'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('disbursement_date', [$startDate, $endDate])
                          ->orWhere('status', '!=', 'paid');
                });

            $bankLoans = $bankLoanQuery->get()->map(function ($loan) {
                $totalPaid = $loan->transactions
                    ->where('type', 'repayment')
                    ->sum('amount');
                $remaining = $loan->principal_amount - $totalPaid;
                
                // Hanya include jika masih ada sisa pembayaran
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'Tanggal' => \Carbon\Carbon::parse($loan->disbursement_date)->format('d/m/Y'),
                    'Nomor' => $loan->loan_no,
                    'Tipe' => 'Pinjaman Bank',
                    'Partner' => $loan->bank_name,
                    'Total' => $loan->principal_amount,
                    'Dibayar' => $totalPaid,
                    'Sisa' => $remaining,
                    'Status' => $loan->status,
                    'Jatuh Tempo (hari)' => $loan->status !== 'paid' && $loan->due_date ? 
                        now()->diffInDays($loan->due_date) : 0
                ];
            });

            $customerCreditsQuery = CustomerCredit::with(['customer', 'applications'])
                ->where(function($query) use ($startDate, $endDate) {
                    $query->whereBetween('credit_date', [$startDate, $endDate])
                          ->orWhere('is_applied', false);
                });

            if ($customerId) {
                $customerCreditsQuery->where('customer_id', $customerId);
            }

            $customerCredits = $customerCreditsQuery->get()->map(function ($credit) {
                $totalApplied = $credit->applications->sum('amount_applied');
                $remaining = $credit->amount - $totalApplied;
                
                // Hanya include jika masih ada sisa
                if ($remaining <= 0) {
                    return null;
                }
                
                return [
                    'Tanggal' => \Carbon\Carbon::parse($credit->credit_date)->format('d/m/Y'),
                    'Nomor' => 'BC-' . str_pad($credit->id, 6, '0', STR_PAD_LEFT),
                    'Tipe' => 'Bon Customer',
                    'Partner' => $credit->customer ? $credit->customer->name : 'Unknown',
                    'Total' => $credit->amount,
                    'Dibayar' => $totalApplied,
                    'Sisa' => $remaining,
                    'Status' => $remaining > 0 ? 'active' : 'settled',
                    'Jatuh Tempo (hari)' => 0
                ];
            });

            // Filter out null values (hanya yang belum lunas)
            $purchaseDebts = $purchaseDebts->filter();
            $saleReceivables = $saleReceivables->filter();
            $bankLoans = $bankLoans->filter();
            $customerCredits = $customerCredits->filter();

            // Combine all data
            $allData = collect()
                ->merge($purchaseDebts)
                ->merge($bankLoans)
                ->merge($saleReceivables)
                ->merge($customerCredits)
                ->sortByDesc('Tanggal');

            // Filter by transaction type if specified
            if ($transactionType) {
                $allData = $allData->filter(function ($transaction) use ($transactionType) {
                    switch ($transactionType) {
                        case 'pembelian':
                            return $transaction['Tipe'] === 'Pembelian';
                        case 'pinjaman_bank':
                            return $transaction['Tipe'] === 'Pinjaman Bank';
                        case 'penjualan':
                            return $transaction['Tipe'] === 'Penjualan';
                        case 'bon_customer':
                            return $transaction['Tipe'] === 'Bon Customer';
                        default:
                            return true;
                    }
                });
            }

            // Export to Excel
            $filename = 'Laporan_Hutang_Piutang_' . now()->format('Y-m-d_H-i-s') . '.xlsx';
            
            return response()->streamDownload(function () use ($allData) {
                $csv = "\xEF\xBB\xBF"; // UTF-8 BOM
                $csv .= "Tanggal,Nomor,Tipe,Partner,Total,Dibayar,Sisa,Status,Jatuh Tempo (hari)\n";
                
                foreach ($allData as $row) {
                    $csv .= implode(',', [
                        $row['Tanggal'],
                        $row['Nomor'],
                        $row['Tipe'],
                        '"' . str_replace('"', '""', $row['Partner']) . '"',
                        $row['Total'],
                        $row['Dibayar'],
                        $row['Sisa'],
                        $row['Status'],
                        $row['Jatuh Tempo (hari)']
                    ]) . "\n";
                }
                
                echo $csv;
            }, $filename, [
                'Content-Type' => 'text/csv; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"'
            ]);

        } catch (\Exception $e) {
            \Log::error('Export Debt Receivable Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat export data');
        }
    }
}
