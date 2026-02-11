<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = ['admin' => 'مدير', 'waiter' => 'نادل', 'employee' => 'موظف'];
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'waiter', 'employee'])],
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->password = '123456'; // hashed via casts()
        $user->must_change_password = true;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', __('تم إنشاء المستخدم'));
    }

    public function edit(User $user)
    {
        $roles = ['admin' => 'مدير', 'waiter' => 'نادل', 'employee' => 'موظف'];
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'waiter', 'employee'])],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        if (!empty($validated['password'])) {
            $user->password = $validated['password']; // hashed via casts()
            $user->must_change_password = true; // force change on next login
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', __('تم تحديث المستخدم'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', __('تم حذف المستخدم'));
    }
}
