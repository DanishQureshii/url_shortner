<?php

namespace App\Http\Controllers;

use App\Models\SuperAdmin;
use App\Models\Member;
use App\Models\Admin;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function admin_login()
    {
        return view('admin_login');
    }

    public function index()
    {
        $adminId = Auth::guard('admin')->id();

        $admin = Admin::where('author_by', 2)->where('created_by_id', $adminId)->withCount(['children as created_users_count'])->get();
        $shortUrl = ShortUrl::where('created_by_type', 'admin')->where('created_by_id', $adminId)->latest()->get();
        $member = member::where('created_by_id', $adminId)->latest()->get();
        $userName = Admin::select('id', 'name')->get()->keyBy('id');

        return view('admin2.dashboard', compact(
            'admin',
            'shortUrl',
            'userName',
            'member'
        ));
    }


    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $email    = $request->email;
        $password = $request->password;

        $super_admins = SuperAdmin::where('email', $email)->first();

        if ($super_admins && Hash::check($password, $super_admins->password)) {

            Auth::guard('super_admin')->login($super_admins);
            return redirect()->route('admin.dashboard')->with('success', 'Login successful!');
        }

        $admin = Admin::where('email', $email)->first();

        if ($admin && Hash::check($password, $admin->password)) {
            Auth::guard('admin')->login($admin);

            return redirect()->route('admin2.dashboard')->with('success', 'Admin logged in successfully');
        }


        $member = Member::where('email', $email)->first();

        if ($member && Hash::check($password, $member->password)) {
            Auth::guard('member')->login($member);

            return redirect()->route('member.dashboard')->with('success', 'Member logged in successfully');
        }

        return back()->withErrors(['email' => 'Invalid email or password'])->withInput($request->only('email'));
    }


    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully');
    }
}
