<?php

namespace App\Models;

use App\Models\Concerns\BelongsToAuthenticatedUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bill extends Model
{
    use BelongsToAuthenticatedUser;

    protected $fillable = [
        'user_id',
        'job_no',
        'place',
        'bill_no',
        'issue_no',
        'date',
        'complete_date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'complete_date' => 'date',
        ];
    }

    public function lineItems(): HasMany
    {
        return $this->hasMany(BillLineItem::class)->orderBy('id');
    }

    public function totalAmount(): float
    {
        return (float) $this->lineItems()->sum('amount');
    }
}