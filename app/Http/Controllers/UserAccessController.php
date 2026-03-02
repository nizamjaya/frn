<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAccessController extends Controller
{
    public function index()
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        return view('user_access.index', compact('users', 'roles'));
    }

    public function update(Request $request)
    {
        if (!Auth::user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'roles' => 'array',
            'roles.*' => 'array',
            'users' => 'array',
        ]);

        // Get users to update from hidden fields
        $usersToUpdate = $request->input('users', []);
        
        foreach ($usersToUpdate as $userId => $value) {
            if ($value == '1') {
                // User included in form - update their roles
                $user = User::find($userId);
                $userRoles = $request->input("roles.{$userId}", []);
                $user->roles()->sync($userRoles);
            } else {
                // User excluded from form - remove all roles
                $user = User::find($userId);
                $user->roles()->detach();
            }
        }

        return redirect()->route('user-access.index')
            ->with('success', 'Hak akses berhasil diperbarui.');
    }
}
