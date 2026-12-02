<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BalanceMutation extends Model
{
    protected $fillable = [
        'user_id', 'reference_code', 'type', 'amount',
        'balance_before', 'balance_after', 'description'
    ];
}