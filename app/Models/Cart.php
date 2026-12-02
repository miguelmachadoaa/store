<?php 

// app/Models/Cart.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'email',
        'phone',
        'name',
        'contact_captured_at',
        'last_activity_at',
        'status',
    ];

    protected $casts = [
        'contact_captured_at' => 'datetime',
        'last_activity_at'    => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotalAmountAttribute(): float
    {
        return $this->items->sum(fn ($item) => $item->product->price * $item->quantity);
    }

    public function hasContact(): bool
    {
        return ! empty($this->email) || ! empty($this->phone);
    }
}