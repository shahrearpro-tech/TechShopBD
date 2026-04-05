<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PcComponent extends Model
{
    protected $guarded = [];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    protected $casts = [
        'compatibility_info' => 'array',
    ];
}
