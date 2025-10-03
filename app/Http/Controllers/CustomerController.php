<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $customersQuery = User::where('roles', 'customer');
        if ($search) {
            $customersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $customers = $customersQuery->get();
        return view('manage-customers', compact('customers', 'search'));
    }

    public function update(Request $request, $id)
    {
        $customer = User::where('roles', 'customer')->findOrFail($id);
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email,' . $customer->_id,
            ],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'string', Rules\Password::defaults()];
        }
        $validated = $request->validate($rules);
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        }
        $customer->update($validated);
        return response()->json(['success' => true, 'customer' => $customer]);
    }

    public function destroy($id)
    {
        $customer = User::where('roles', 'customer')->findOrFail($id);
        $customer->delete();
        return response()->json(['success' => true]);
    }
}
