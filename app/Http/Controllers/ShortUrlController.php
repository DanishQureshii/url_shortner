<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use App\Models\Admin;
use App\Models\Member;
use App\Models\SuperAdmin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShortUrlController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortCode = Str::random(6);

        $guard = null;
        if (Auth::guard('admin')->check()) {
            $createdById   = Auth::guard('admin')->id();
            $createdByType = 'admin';

            Admin::where('id', $createdById)->increment('tot_generated_url');
        } else if ((Auth::guard('member')->check())) {
            $createdById   = Auth::guard('member')->id();
            $createdByType = 'member';
            Member::where('created_by_id', $createdById)->increment('tot_generated_url');
        } else {
            abort(403, 'Unauthorized user');
        }

        ShortUrl::create([
            'original_url'   => $request->original_url,
            'short_code'     => $shortCode,
            'created_by_id'  => $createdById,
            'created_by_type' => $createdByType,
        ]);
        return back()->with('short_url', url($shortCode));
    }

    public function redirect($code)
    { 
        $url = ShortUrl::where('short_code', $code)->firstOrFail();
        
        $admin = Admin::where('id', $url->created_by_id)->first();
        $Member = Member::where('id', $url->created_by_id)->first();
        $SuperAdmin = SuperAdmin::where('id', $url->created_by_id)->first();
        if($admin){
            $admin->increment('tot_url_hits');
        }
        if($Member){
            $Member->increment('tot_url_hits');
        }
        $url->increment('clicks');
        return redirect($url->original_url);
    }


    public function downloadCsv()
    {
        $fileName = 'short_urls_' . now()->format('Y-m-d_H-i-s') . '.csv';

        if (Auth::guard('member')->check()) {
            $creatorType = 'member';
            $creatorId   = Auth::guard('member')->id();
        } elseif (Auth::guard('admin')->check()) {
            $creatorType = 'admin';
            $creatorId   = Auth::guard('admin')->id();
        } else {
            abort(403);
        }

        $shortUrls = ShortUrl::where([
            'created_by_type' => $creatorType,
            'created_by_id'   => $creatorId,
        ])
            ->latest()
            ->get();


        $nameMaps = [
            'admin'  => Admin::pluck('name', 'id')->toArray(),
            'member' => Member::pluck('name', 'id')->toArray(),
        ];

        $headers = [
            'Content-Type'        => 'text/csv',
            "Content-Disposition" => "attachment; filename={$fileName}",
        ];

        return response()->stream(function () use ($shortUrls, $nameMaps) {

            $file = fopen('php://output', 'w');

            // Excel UTF-8 fix
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'ID',
                'Short URL',
                'Long URL',
                'Hits',
                'Created By',
                'Created On',
            ]);

            foreach ($shortUrls as $index => $url) {

                $creatorName = $nameMaps[$url->created_by_type][$url->created_by_id]
                    ?? ucfirst($url->created_by_type);

                fputcsv($file, [
                    $index + 1,
                    url($url->short_code),
                    $url->original_url,
                    $url->clicks,
                    $creatorName,
                    $url->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }
}
