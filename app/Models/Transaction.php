<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'trx_code', 'user_id', 'product_id', 'target_phone',
        'modal_price', 'agent_price', 'retail_price', 'sn',
        'status', 'tgp_raw_response'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}