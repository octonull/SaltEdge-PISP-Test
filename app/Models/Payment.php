<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'saltedge_payment_id',
        'provider_code',
        'provider_name',
        'payment_url',
        'status',
        'end_to_end_id',
        'template_identifier',
        'amount',
        'currency',
        'payment_attributes',
    ];

    protected function casts(): array
    {
        return [
            'payment_attributes' => 'array',
            'amount' => 'decimal:2',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function callbacks(): HasMany
    {
        return $this->hasMany(PaymentCallback::class);
    }
}
