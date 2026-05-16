<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['subtotal', 'tax', 'discount', 'total_amount', 'paid_amount', 'change', 'payment_method'];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}
