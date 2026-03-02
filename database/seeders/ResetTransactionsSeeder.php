<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetTransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar tabel transaksi yang akan dikosongkan
        // Urutan tidak terlalu penting karena foreign key checks dimatikan,
        // tapi logisnya dari child ke parent.
        $tables = [
            'sale_payment_deductions',
            'sale_payments',
            'sales_items', // Perhatikan nama tabel di migration: 2026_02_09_100013_create_sales_items_table.php
            'sales',
            'purchase_payments',
            'purchase_items',
            'purchases',
            'inventory_movements',
            'stock_balances',
            'journal_entry_lines',
            'journal_entries',
            'cash_books',
            'bank_loan_transactions',
            'bank_loans',
            'credit_applications',
            'customer_credits',
            'weigh_tickets',
            'expenses',
            'price_lists', // Hapus data price_lists saja, view files tetap dipertahankan
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $this->command->info("Truncating table: {$table}");
                DB::table($table)->truncate();
            } else {
                $this->command->warn("Table not found: {$table}");
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('All transaction tables have been reset successfully.');
    }
}
