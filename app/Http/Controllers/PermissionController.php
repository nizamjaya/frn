<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $permissions = Permission::orderBy('group')->orderBy('name')->get();
        
        return view('user_access.permissions_list', compact('permissions'));
    }

    public function create()
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        return view('user_access.create_permission');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'slug' => 'required|string|max:255|unique:permissions,slug',
            'group' => 'required|string|max:255',
        ]);

        $permission = Permission::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'group' => $request->group,
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $permission = Permission::findOrFail($id);
        
        return view('user_access.edit_permission', compact('permission'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $permission = Permission::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'slug' => 'required|string|max:255|unique:permissions,slug,' . $id,
            'group' => 'required|string|max:255',
        ]);

        $permission->update([
            'name' => $request->name,
            'slug' => $request->slug,
            'group' => $request->group,
        ]);

        return redirect()->route('permissions.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $permission = Permission::findOrFail($id);
        $permission->roles()->detach();
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
