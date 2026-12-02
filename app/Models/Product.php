<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'operator_id', 'tgp_code', 'name', 'category', 'description',
        'modal_price', 'margin', 'selling_price', 'suggested_retail_price',
        'is_hot', 'is_available'
    ];

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}