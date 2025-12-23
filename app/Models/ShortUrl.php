<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortUrl extends Model
{
    protected $fillable = [
        'original_url',
        'short_code',
        'clicks',
        'created_by_id',
        'created_by_type',
    ];


    public function admin()
    {
        return $this->belongsTo(Admin::class, 'created_by_id');
    }

    public function creator()
    {
        return $this->morphTo(
            null,
            'created_by_type',
            'created_by_id'
        );
    }
}