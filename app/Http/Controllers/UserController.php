<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }

        $users = User::with('roles')->orderBy('name')->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        if (!auth()->user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }
        $roles = Role::orderBy('name')->get();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        if (!auth()->user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'tagline' => $data['tagline'] ?? null,
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $ext = $file->getClientOriginalExtension();
            $filename = 'user-'.$user->id.'-'.time().'.'.$ext;
            $file->move(public_path('avatars'), $filename);
            $user->avatar_path = 'avatars/'.$filename;
            $user->save();
        }

        if (auth()->user()->hasRole('administrator')) {
            $user->roles()->sync($data['roles'] ?? []);
        }

        return redirect()->route('dashboard');
    }

    public function show(User $user)
    {
        $user->load('roles');
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $user->load('roles');
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'tagline' => $data['tagline'] ?? null,
        ];
        if (!empty($data['password'])) {
            $payload['password'] = $data['password'];
        }
        $user->update($payload);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
                @unlink(public_path($user->avatar_path));
            }
            $file = $request->file('avatar');
            $ext = $file->getClientOriginalExtension();
            $filename = 'user-'.$user->id.'-'.time().'.'.$ext;
            if (!is_dir(public_path('avatars'))) {
                mkdir(public_path('avatars'), 0755, true);
            }
            $file->move(public_path('avatars'), $filename);
            $user->avatar_path = 'avatars/'.$filename;
            $user->save();
        }
        if (auth()->user()->hasRole('administrator')) {
            $user->roles()->sync($data['roles'] ?? []);
        }

        return redirect()->route('dashboard');
    }

    public function destroy(User $user)
    {
        if (!auth()->user()->hasRole('administrator')) {
            abort(403, 'Unauthorized action.');
        }
        $user->roles()->detach();
        $user->delete();
        return redirect()->route('users.index');
    }
}
