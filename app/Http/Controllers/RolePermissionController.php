<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RolePermissionController extends Controller
{
    public function index()
    {
        // Only Administrator can manage permissions
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        // Get all roles except 'administrator' with permissions eager loaded
        $roles = Role::where('slug', '!=', 'administrator')->with('permissions')->orderBy('name')->get();
        
        // Get all permissions grouped by their group
        $permissions = Permission::all()->groupBy('group');

        return view('user_access.permissions', compact('roles', 'permissions'));
    }

    public function create()
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        return view('user_access.create_role');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'slug' => 'required|string|max:255|unique:roles,slug',
            'description' => 'nullable|string|max:500',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);

        return redirect()->route('role-permissions.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function update(Request $request)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        // Input format: permissions[role_id][] = permission_id
        $input = $request->input('permissions', []);
        
        // We need to iterate all roles to sync permissions
        $roles = Role::where('slug', '!=', 'administrator')->get();

        foreach ($roles as $role) {
            if (isset($input[$role->id])) {
                // Sync the checked permissions - input is already an array of permission IDs
                $role->permissions()->sync($input[$role->id]);
            } else {
                // If no permissions checked for this role, clear all
                $role->permissions()->detach();
            }
        }

        return redirect()->route('role-permissions.index')->with('success', 'Hak akses role berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $role = Role::findOrFail($id);
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('role-permissions.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    public function edit($id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $role = Role::findOrFail($id);
        
        return view('user_access.edit_role', compact('role'));
    }

    public function updateRole(Request $request, $id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
            'slug' => 'required|string|max:255|unique:roles,slug,' . $id,
            'description' => 'nullable|string|max:1000',
        ]);

        // Prevent editing administrator slug
        if ($role->slug === 'administrator' && $request->slug !== 'administrator') {
            return redirect()->back()
                ->with('error', 'Slug administrator tidak bisa diubah.')
                ->withInput();
        }

        $role->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
        ]);

        return redirect()->route('role-permissions.index')
            ->with('success', 'Role berhasil diperbarui.');
    }
}
