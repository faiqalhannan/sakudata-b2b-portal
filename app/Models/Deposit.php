<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    protected $fillable = [
        'user_id', 'invoice_code', 'amount', 'payment_method',
        'proof_image', 'status', 'approved_by', 'approved_at', 'admin_note'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}