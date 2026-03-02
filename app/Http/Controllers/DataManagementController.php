<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenericTableExport;
use App\Imports\GenericTableImport;

class DataManagementController extends Controller
{
    protected $tables = [
        'users' => 'Users',
        'roles' => 'Roles',
        'permissions' => 'Permissions',
        'customers' => 'Customers',
        'suppliers' => 'Suppliers',
        'warehouses' => 'Gudang',
        'categories' => 'Kategori',
        'materials' => 'Produk/Material',
        'price_lists' => 'Daftar Harga',
        'weigh_tickets' => 'Tiket Timbang',
        'purchases' => 'Pembelian (Header)',
        'purchase_items' => 'Pembelian (Detail Items)',
        'purchase_payments' => 'Pembelian (Payments)',
        'sales' => 'Penjualan (Header)',
        'sales_items' => 'Penjualan (Detail Items)',
        'sale_payments' => 'Penjualan (Payments)',
        'sale_payment_deductions' => 'Penjualan (Payment Deductions)',
        'inventory_movements' => 'Mutasi Stok',
        'stock_balances' => 'Saldo Stok',
        'expenses' => 'Pengeluaran',
        'bank_loans' => 'Pinjaman Bank (Header)',
        'bank_loan_transactions' => 'Pinjaman Bank (Transaksi)',
        'customer_credits' => 'Bon Customer (Header)',
        'credit_applications' => 'Bon Customer (Penggunaan)',
        'cash_books' => 'Buku Kas',
        'chart_of_accounts' => 'Chart of Accounts',
        'journal_entries' => 'Jurnal Akuntansi (Header)',
        'journal_entry_lines' => 'Jurnal Akuntansi (Detail Lines)',
    ];

    public function index()
    {
        return view('data_management.index', [
            'tables' => $this->tables
        ]);
    }

    public function export(Request $request)
    {
        $table = $request->input('table');
        
        if (!array_key_exists($table, $this->tables)) {
            return back()->with('error', 'Tabel tidak valid.');
        }

        try {
            return Excel::download(new GenericTableExport($table), $table . '_' . date('Y-m-d_H-i-s') . '.xlsx');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'table' => 'required|string',
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $table = $request->input('table');
        
        if (!array_key_exists($table, $this->tables)) {
            return back()->with('error', 'Tabel tidak valid.');
        }

        try {
            DB::beginTransaction();
            
            $import = new GenericTableImport($table);
            Excel::import($import, $request->file('file'));
            
            DB::commit();
            
            return back()->with('success', "Berhasil import data ke tabel " . $this->tables[$table] . ". Total baris diproses: " . $import->importedCount);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal import data: ' . $e->getMessage());
        }
    }
}
