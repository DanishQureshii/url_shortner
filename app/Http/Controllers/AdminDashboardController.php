<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Admin;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $Admin = Admin::where('author_by', 1)->withCount(['children as created_admins_count'])->get();
        return view('admin.dashboard', compact('Admin'));
    }
}
