<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Dashboard
            ['name' => 'View Dashboard', 'slug' => 'view_dashboard', 'group' => 'dashboard'],
            
            // Sales
            ['name' => 'View Sales', 'slug' => 'view_sales', 'group' => 'sales'],
            ['name' => 'Create Sales', 'slug' => 'create_sales', 'group' => 'sales'],
            ['name' => 'Edit Sales', 'slug' => 'edit_sales', 'group' => 'sales'],
            ['name' => 'Delete Sales', 'slug' => 'delete_sales', 'group' => 'sales'],
            ['name' => 'Process Sales Payment', 'slug' => 'pay_sales', 'group' => 'sales'],
            ['name' => 'Print Sales Invoice', 'slug' => 'print_sales', 'group' => 'sales'],

            // Purchases
            ['name' => 'View Purchases', 'slug' => 'view_purchases', 'group' => 'purchases'],
            ['name' => 'Create Purchases', 'slug' => 'create_purchases', 'group' => 'purchases'],
            ['name' => 'Edit Purchases', 'slug' => 'edit_purchases', 'group' => 'purchases'],
            ['name' => 'Delete Purchases', 'slug' => 'delete_purchases', 'group' => 'purchases'],
            ['name' => 'Process Purchase Payment', 'slug' => 'pay_purchases', 'group' => 'purchases'],

            // Inventory / Stock
            ['name' => 'View Inventory', 'slug' => 'view_inventory', 'group' => 'inventory'],
            ['name' => 'Adjust Inventory', 'slug' => 'adjust_inventory', 'group' => 'inventory'],
            ['name' => 'View Stock Balances', 'slug' => 'view_stock_balances', 'group' => 'inventory'],

            // Products / Materials
            ['name' => 'View Products', 'slug' => 'view_products', 'group' => 'products'],
            ['name' => 'Create Products', 'slug' => 'create_products', 'group' => 'products'],
            ['name' => 'Edit Products', 'slug' => 'edit_products', 'group' => 'products'],
            ['name' => 'Delete Products', 'slug' => 'delete_products', 'group' => 'products'],

            // Suppliers & Customers
            ['name' => 'View Partners', 'slug' => 'view_partners', 'group' => 'partners'],
            ['name' => 'Create Partners', 'slug' => 'create_partners', 'group' => 'partners'],
            ['name' => 'Edit Partners', 'slug' => 'edit_partners', 'group' => 'partners'],
            ['name' => 'Delete Partners', 'slug' => 'delete_partners', 'group' => 'partners'],

            // Finance
            ['name' => 'View Finance', 'slug' => 'view_finance', 'group' => 'finance'],
            ['name' => 'View Expense', 'slug' => 'view_expense', 'group' => 'finance'],
            ['name' => 'Create Expense', 'slug' => 'create_expense', 'group' => 'finance'],
            ['name' => 'Edit Expense', 'slug' => 'edit_expense', 'group' => 'finance'],
            ['name' => 'Delete Expense', 'slug' => 'delete_expense', 'group' => 'finance'],
            ['name' => 'View Cash Book', 'slug' => 'view_cash_book', 'group' => 'finance'],
            ['name' => 'Manage Journals', 'slug' => 'manage_journals', 'group' => 'finance'],

            // Reports
            ['name' => 'View Reports', 'slug' => 'view_reports', 'group' => 'reports'],

            // Weigh Tickets (Specific Module)
            ['name' => 'View Weigh Tickets', 'slug' => 'view_weigh_tickets', 'group' => 'weigh_tickets'],
            ['name' => 'Create Weigh Tickets', 'slug' => 'create_weigh_tickets', 'group' => 'weigh_tickets'],
            ['name' => 'Edit Weigh Tickets', 'slug' => 'edit_weigh_tickets', 'group' => 'weigh_tickets'],
            ['name' => 'Delete Weigh Tickets', 'slug' => 'delete_weigh_tickets', 'group' => 'weigh_tickets'],
            
            // Categories
            ['name' => 'View Categories', 'slug' => 'view_categories', 'group' => 'products'],
            ['name' => 'Create Categories', 'slug' => 'create_categories', 'group' => 'products'],
            ['name' => 'Edit Categories', 'slug' => 'edit_categories', 'group' => 'products'],
            ['name' => 'Delete Categories', 'slug' => 'delete_categories', 'group' => 'products'],

            // Price Lists
            ['name' => 'View Price Lists', 'slug' => 'view_price_lists', 'group' => 'products'],
            ['name' => 'Create Price Lists', 'slug' => 'create_price_lists', 'group' => 'products'],
            ['name' => 'Edit Price Lists', 'slug' => 'edit_price_lists', 'group' => 'products'],
            ['name' => 'Delete Price Lists', 'slug' => 'delete_price_lists', 'group' => 'products'],

            // Customer Credits
            ['name' => 'View Customer Credits', 'slug' => 'view_customer_credits', 'group' => 'sales'],
            ['name' => 'Create Customer Credits', 'slug' => 'create_customer_credits', 'group' => 'sales'],
            ['name' => 'Edit Customer Credits', 'slug' => 'edit_customer_credits', 'group' => 'sales'],
            ['name' => 'Delete Customer Credits', 'slug' => 'delete_customer_credits', 'group' => 'sales'],

            // Bank Loans
            ['name' => 'View Bank Loans', 'slug' => 'view_bank_loans', 'group' => 'finance'],
            ['name' => 'Create Bank Loans', 'slug' => 'create_bank_loans', 'group' => 'finance'],
            ['name' => 'Edit Bank Loans', 'slug' => 'edit_bank_loans', 'group' => 'finance'],
            ['name' => 'Delete Bank Loans', 'slug' => 'delete_bank_loans', 'group' => 'finance'],

            // Chart of Accounts
            ['name' => 'View Accounts', 'slug' => 'view_accounts', 'group' => 'finance'],
            ['name' => 'Create Accounts', 'slug' => 'create_accounts', 'group' => 'finance'],
            ['name' => 'Edit Accounts', 'slug' => 'edit_accounts', 'group' => 'finance'],
            ['name' => 'Delete Accounts', 'slug' => 'delete_accounts', 'group' => 'finance'],

            // Transaction Reports
            ['name' => 'View Transaction Reports', 'slug' => 'view_transaction_reports', 'group' => 'reports'],

            // Users
            ['name' => 'View Users', 'slug' => 'view_users', 'group' => 'admin'],
            ['name' => 'Create Users', 'slug' => 'create_users', 'group' => 'admin'],
            ['name' => 'Edit Users', 'slug' => 'edit_users', 'group' => 'admin'],
            ['name' => 'Delete Users', 'slug' => 'delete_users', 'group' => 'admin'],

            // User Access
            ['name' => 'Manage User Access', 'slug' => 'manage_user_access', 'group' => 'admin'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // Assign default permissions to Owner (Read Only)
        $ownerRole = Role::where('slug', 'owner')->first();
        if ($ownerRole) {
            // Get all 'view' permissions
            $viewPermissions = Permission::where('slug', 'like', 'view_%')
                ->orWhere('slug', 'print_sales') // Owner can print invoices? Maybe.
                ->pluck('id');
            $ownerRole->permissions()->sync($viewPermissions);
        }

        // Assign permissions to Finance
        $financeRole = Role::where('slug', 'finance')->first();
        if ($financeRole) {
            $financePermissions = Permission::whereIn('group', ['finance', 'reports'])
                ->orWhere('slug', 'view_dashboard')
                ->pluck('id');
            $financeRole->permissions()->sync($financePermissions);
        }

        // Assign permissions to Cashier
        $cashierRole = Role::where('slug', 'cashier')->first();
        if ($cashierRole) {
            $cashierPermissions = Permission::whereIn('group', ['sales', 'partners'])
                ->orWhere('slug', 'view_dashboard')
                ->orWhereIn('slug', ['view_finance', 'view_expense', 'create_expense', 'edit_expense', 'view_cash_book'])
                ->pluck('id');
            $cashierRole->permissions()->sync($cashierPermissions);
        }

        // Assign permissions to Warehouse
        $warehouseRole = Role::where('slug', 'warehouse')->first();
        if ($warehouseRole) {
            $warehousePermissions = Permission::whereIn('group', ['inventory', 'products', 'weigh_tickets'])
                ->orWhere('slug', 'view_dashboard')
                ->pluck('id');
            $warehouseRole->permissions()->sync($warehousePermissions);
        }
    }
}
