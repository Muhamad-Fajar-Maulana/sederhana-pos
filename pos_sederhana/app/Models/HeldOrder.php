<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeldOrder extends Model
{
    protected $fillable = ['label', 'cart_data'];

    protected $casts = [
        'cart_data' => 'array',
    ];
}
