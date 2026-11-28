<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemDescription extends Model
{
    public $incrementing = false;

    protected $primaryKey = 'item_no';

    protected $keyType = 'string';

    protected $fillable = [
        'item_no',
        'description',
        'unit',
        'rate_per_unit',
    ];

    protected function casts(): array
    {
        return [
            'rate_per_unit' => 'decimal:2',
        ];
    }
}