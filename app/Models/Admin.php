<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\AdminFactory> */
    use HasFactory;
    protected $table = 'admins';
    protected $guard = 'admins';

    protected $fillable = [
        'author_by',
        'created_by_id',
        'name',
        'email',
        'password',
        'tot_generated_url',
        'tot_url_hits',
    ];

   protected $hidden = [
        'password', 'remember_token',
    ];


    public function children()
    {
        return $this->hasMany(Admin::class, 'created_by_id');
    }

    public function members()
    {
        return $this->hasMany(Member::class, 'created_by_id');
    }

    public function shortUrls()
    {
        return $this->hasMany(ShortUrl::class, 'created_by_id')
                    ->where('created_by_type', 'admin');
    }
}