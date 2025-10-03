<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $adminsQuery = User::where('roles', 'admin');
        if ($search) {
            $adminsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $admins = $adminsQuery->get();
        return view('manage-admins', compact('admins', 'search'));
    }

    public function update(Request $request, $id)
    {
        $admin = User::where('roles', 'admin')->findOrFail($id);
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email,' . $admin->_id,
            ],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'string', Rules\Password::defaults()];
        }
        $validated = $request->validate($rules);
        if ($request->filled('password')) {
            $validated['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }
        $admin->update($validated);
        return response()->json(['success' => true, 'admin' => $admin]);
    }

    public function destroy($id)
    {
        $admin = User::where('roles', 'admin')->findOrFail($id);
        $admin->delete();
        return response()->json(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $validated['roles'] = 'admin';
        $admin = User::create($validated);
        return response()->json(['success' => true, 'admin' => $admin]);
    }
}
