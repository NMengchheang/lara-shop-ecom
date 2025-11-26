<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'address',
        'city',
        'country',
        'mobile',
        'email',
        'notes',
        'subtotal',
        'shipping',
        'total',
        'payment_method',
        'payment_status',
        'order_status',
        'transaction_id',
        'khqr_reference',
        'khqr_qr_data',
        'paid_at',
        'order_hash',
        'customer_ip'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'total' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'shipping' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            // Generate unique order hash
            $order->order_hash = Str::random(32);
            // Store customer IP
            $order->customer_ip = request()->ip();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Helper methods
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isPendingPayment()
    {
        return $this->payment_status === 'pending';
    }

    public function markAsPaid($transactionId = null)
    {
        $this->update([
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
            'transaction_id' => $transactionId,
            'paid_at' => now()
        ]);
    }
}
