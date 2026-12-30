<?php

namespace App\Models;

use App\Models\Concerns\HasJalaliDates;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasJalaliDates;

    protected $fillable = [
        'user_id',
        'total_price',
        'status',
        'payment_status',
        'payment_authority',
        'payment_ref_id',
        'paid_at',
        'payment_expires_at',
        'recipient_name',
        'recipient_phone',
        'province',
        'city',
        'address',
        'postal_code',
        'shipping_cost',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'total_price' => 'decimal:2',
            'payment_expires_at' => 'datetime',
        ];
    }

    // ارتباط سفارش با کاربر
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ارتباط سفارش با اقلام سفارش
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // مرسوله‌های سفارش (به تفکیک فروشنده)
    public function shipments(): HasMany
    {
        return $this->hasMany(OrderShipment::class);
    }
}
