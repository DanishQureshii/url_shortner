<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class MemberAuthController extends Controller
{

    public function index()
    {
        $memberId = Auth::guard('member')->id();

        $shortUrls = ShortUrl::where('created_by_type', 'member')
            ->where('created_by_id', $memberId)
            ->latest()
            ->get();

        $userName = Member::select('id', 'name')->get()->keyBy('id');
        $member = member::where('created_by_id', $memberId)->latest()->get();


        return view('member.dashboard', compact('shortUrls', 'userName', 'member'));
    }



    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('member')->attempt($credentials)) {
            return redirect()->route('member.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::guard('member')->logout();
        return redirect()->route('admin.login')->with('success', 'Logged out successfully');
    }
}
