<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [
        'brand_name',
        'generic_name',
        'strength',
        'form',
        'tablets_per_strip',
        'selling_price',
        'prescription_type',
        'shelf_location',
    ];

    protected function casts(): array
    {
        return [
            'selling_price' => 'decimal:2',
            'tablets_per_strip' => 'integer',
        ];
    }
}
