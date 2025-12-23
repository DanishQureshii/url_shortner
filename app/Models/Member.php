<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Member extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'created_by_id',
        'author_by',
        'name',
        'email',
        'password',
        'tot_generated_url',
        'tot_url_hits',
    ];

    protected $hidden = [
        'password',
    ];

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by_id');
    }

    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class, 'created_by_id')->where('created_by_type', 'member');
    }
}
