<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $fillable = ['name', 'code', 'prefixes', 'badge_color', 'is_active'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}