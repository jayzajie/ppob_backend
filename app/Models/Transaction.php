<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'product_code',
        'amount',
        'payment_status',
        'payment_method',
        'status',
        'paid_at',
        'customer_no',
        'ref_id',
        'sn',
        'message',
        'buyer_last_saldo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
