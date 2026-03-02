<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class UpdatePermissionsSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Customers
            ['name' => 'View Customers', 'slug' => 'view_customers', 'group' => 'partners'],
            ['name' => 'Create Customers', 'slug' => 'create_customers', 'group' => 'partners'],
            ['name' => 'Edit Customers', 'slug' => 'edit_customers', 'group' => 'partners'],
            ['name' => 'Delete Customers', 'slug' => 'delete_customers', 'group' => 'partners'],

            // Suppliers
            ['name' => 'View Suppliers', 'slug' => 'view_suppliers', 'group' => 'partners'],
            ['name' => 'Create Suppliers', 'slug' => 'create_suppliers', 'group' => 'partners'],
            ['name' => 'Edit Suppliers', 'slug' => 'edit_suppliers', 'group' => 'partners'],
            ['name' => 'Delete Suppliers', 'slug' => 'delete_suppliers', 'group' => 'partners'],

            // Materials (Products) - Explicit naming to match View
            ['name' => 'View Materials', 'slug' => 'view_materials', 'group' => 'products'],
            ['name' => 'Create Materials', 'slug' => 'create_materials', 'group' => 'products'],
            ['name' => 'Edit Materials', 'slug' => 'edit_materials', 'group' => 'products'],
            ['name' => 'Delete Materials', 'slug' => 'delete_materials', 'group' => 'products'],

            // Data Management
            ['name' => 'View Data Management', 'slug' => 'view_data_management', 'group' => 'system'],
            ['name' => 'Export Data', 'slug' => 'export_data', 'group' => 'system'],
            ['name' => 'Import Data', 'slug' => 'import_data', 'group' => 'system'],

            // User Access
            ['name' => 'Manage User Access', 'slug' => 'manage_user_access', 'group' => 'admin'],

            // Cash Book
            ['name' => 'Create Cash Book', 'slug' => 'create_cash_book', 'group' => 'finance'],
            ['name' => 'Edit Cash Book', 'slug' => 'edit_cash_book', 'group' => 'finance'],
            ['name' => 'Delete Cash Book', 'slug' => 'delete_cash_book', 'group' => 'finance'],
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['slug' => $p['slug']], $p);
        }

        // Assign Cash Book permissions to Finance and Administrator
        $roles = Role::whereIn('slug', ['administrator', 'finance'])->get();
        $cashBookPerms = Permission::whereIn('slug', ['create_cash_book', 'edit_cash_book', 'delete_cash_book'])->pluck('id');
        
        foreach($roles as $role) {
            $role->permissions()->syncWithoutDetaching($cashBookPerms);
        }

        // Migrate existing "Partners" permissions if possible?
        // No, let's just assign these new permissions to Administrator (implicit) 
        // and let the admin configure others manually via the UI which we just fixed.
        // Or better: Assign to roles that had generic permissions.
        
        // Assign Customer/Supplier permissions to those who had 'view_partners'
        $rolesWithPartners = Role::whereHas('permissions', function($q) {
            $q->where('slug', 'view_partners');
        })->get();

        foreach ($rolesWithPartners as $role) {
            $newPerms = Permission::whereIn('slug', [
                'view_customers', 'create_customers', 'edit_customers', 'delete_customers',
                'view_suppliers', 'create_suppliers', 'edit_suppliers', 'delete_suppliers'
            ])->pluck('id');
            
            // Only sync if we want to AUTO-GRANT. 
            // Better to only grant VIEW if they had VIEW.
            // But for simplicity, let's just grant VIEW to roles that had VIEW PARTNERS.
            
            if ($role->permissions->contains('slug', 'view_partners')) {
                $viewIds = Permission::whereIn('slug', ['view_customers', 'view_suppliers'])->pluck('id');
                $role->permissions()->syncWithoutDetaching($viewIds);
            }
            if ($role->permissions->contains('slug', 'create_partners')) {
                $createIds = Permission::whereIn('slug', ['create_customers', 'create_suppliers'])->pluck('id');
                $role->permissions()->syncWithoutDetaching($createIds);
            }
            if ($role->permissions->contains('slug', 'edit_partners')) {
                $editIds = Permission::whereIn('slug', ['edit_customers', 'edit_suppliers'])->pluck('id');
                $role->permissions()->syncWithoutDetaching($editIds);
            }
            if ($role->permissions->contains('slug', 'delete_partners')) {
                $deleteIds = Permission::whereIn('slug', ['delete_customers', 'delete_suppliers'])->pluck('id');
                $role->permissions()->syncWithoutDetaching($deleteIds);
            }
        }

        // Assign Material permissions to those who had 'view_products'
        $rolesWithProducts = Role::whereHas('permissions', function($q) {
            $q->where('slug', 'view_products');
        })->get();

        foreach ($rolesWithProducts as $role) {
            if ($role->permissions->contains('slug', 'view_products')) {
                $p = Permission::where('slug', 'view_materials')->first();
                if($p) $role->permissions()->attach($p->id);
            }
            if ($role->permissions->contains('slug', 'create_products')) {
                $p = Permission::where('slug', 'create_materials')->first();
                if($p) $role->permissions()->attach($p->id);
            }
            if ($role->permissions->contains('slug', 'edit_products')) {
                $p = Permission::where('slug', 'edit_materials')->first();
                if($p) $role->permissions()->attach($p->id);
            }
            if ($role->permissions->contains('slug', 'delete_products')) {
                $p = Permission::where('slug', 'delete_materials')->first();
                if($p) $role->permissions()->attach($p->id);
            }
        }
    }
}
