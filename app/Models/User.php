<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Concerns\HasJalaliDates;
use App\Models\Book;

#[Fillable([ 'name',
    'email',
    'password',
    'phone',
    'address',
    'postal_code',
    'province',
    'city',
    'landline',
    'account_number',
    'account_holder',
    'bale_chat_id',
    'cart',
    ])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasJalaliDates, SoftDeletes;
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        // وقتی کاربر حذف (soft delete) می‌شود، کتاب‌هایش هم از سایت پنهان شوند
        static::deleting(function (User $user) {
            $user->books()->delete();
        });
    }

    
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'cart' => 'array',
        ];
    }

    public function favorites(): BelongsToMany
    {
    return $this->belongsToMany(Book::class, 'favorites')
        ->withTimestamps();
    }
    
    public function orders(): HasMany
    {
    return $this->hasMany(Order::class);
    }
    

    public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isUser(): bool
{
    return $this->role === 'user';
}

    public function hasCompletedAccountInfo(): bool
    {
        return filled($this->name)
            && filled($this->email)
            && filled($this->phone)
            && filled($this->province)
            && filled($this->city)
            && filled($this->postal_code)
            && filled($this->address)
            && filled($this->account_number)
            && filled($this->account_holder);
    }

}
