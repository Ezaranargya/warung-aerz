<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'order_type',
        'customer_name',
        'customer_phone',
        'customer_email',
        'customer_address',
        'product_id',
        'quantity',
        'price',
        'total_amount',
        'status',
        'notes',
        'rejection_reason',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'approved_at' => 'datetime',
    ];

    /**
     * Relasi ke Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Relasi ke User (operator yang approve)
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope untuk filter status
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope untuk filter order type
     */
    public function scopeOnline($query)
    {
        return $query->where('order_type', 'online');
    }

    public function scopeOffline($query)
    {
        return $query->where('order_type', 'offline');
    }

    /**
     * Scope untuk group by order_code
     */
    public function scopeByOrderCode($query, $orderCode)
    {
        return $query->where('order_code', $orderCode);
    }

    /**
     * Helper untuk cek apakah order online atau offline
     */
    public function isOnline()
    {
        return $this->order_type === 'online';
    }

    public function isOffline()
    {
        return $this->order_type === 'offline';
    }
}