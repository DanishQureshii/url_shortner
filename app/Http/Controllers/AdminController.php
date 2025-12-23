<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name'  => 'required|string|max:16',
                'email' => 'required|email|max:255|unique:admins,email',
                'role'  => 'required|in:admin,member',
            ],
            [
                'email.unique' => 'This admin email already exists.',
            ]
        );
        $id = Auth::guard('admin')->id();
        $data = [
            'author_by' => 2,
            'created_by_id' => $id,
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'password'  => Hash::make('12345678'),
        ];

        match ($validated['role']) {
            'admin'  => Admin::create($data),
            'member' => Member::create($data),
        };

        return back()->with('success', ucfirst($validated['role']) . ' invited successfully!');
    }
}