<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;


class SuperAdminController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name'  => 'required|string|max:16',
                'email' => 'required|email|max:255|unique:admins,email',
            ],
            [
                'email.unique' => 'This admin email already exists.',
            ]
        );

        Admin::create([
            'author_by' => 1,
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make(config('app.default_admin_password', '12345678')),
        ]);

        return back()->with('success', 'Admin invited successfully!');
    }
}
