<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ots extends Model
{
    use HasFactory;

    protected $table = 'ots';

    protected $fillable = [
        'ACCOUNTS', 'CUSTOMER_NAME', 'OTS_AMOUNT', 'Sanction_date', 'Expiry_Date', 'UPDATED_BY', 'CREATION_TIME'
    ];
}
