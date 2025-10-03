<?php

namespace App\Http\Controllers;

use App\Models\User;

class StatusController extends Controller
{
    public function index()
    {
        $customerCount = User::where('roles', 'customer')->count();
        $adminCount = User::where('roles', 'admin')->count();

        return response()->json([
            'customers' => $customerCount,
            'admins' => $adminCount,
        ]);
    }
}
