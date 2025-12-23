<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuperAdmin;
use Illuminate\Support\Facades\Hash;

class AdminRegistrationController extends Controller
{

    public function showRegistrationForm()
    {
        return view('super_admin_register');
    }

    public function register(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|unique:super_admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        SuperAdmin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('admin.login')->with('success', 'Admin registered successfully. Please login.');
    }
}