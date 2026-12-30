<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Concerns\HasJalaliDates;

class OrderItem extends Model
{
     use HasJalaliDates;
    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'price',
        'status',
        'bale_notified_at',
        'tracking_code'
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function book(): BelongsTo
    {
        // کتاب‌های حذف‌شده هم در تاریخچه سفارش نمایش داده شوند
        return $this->belongsTo(Book::class)->withTrashed();
    }
    
}