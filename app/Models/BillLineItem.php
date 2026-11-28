<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAuthenticatedUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillLineItem extends Model
{
    use BelongsToAuthenticatedUser;

    protected static function booted(): void
    {
        static::creating(function (BillLineItem $line) {
            if (! empty($line->user_id) || ! $line->bill_id) {
                return;
            }

            $line->user_id = Bill::withoutGlobalScope('ownedByUser')
                ->whereKey($line->bill_id)
                ->value('user_id');
        });
    }

    protected $fillable = [
        'user_id',
        'bill_id',
        'item_no',
        'description',
        'unit',
        'rate_per_unit',
        'qty',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'rate_per_unit' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}