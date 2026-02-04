<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_code',
        'user_id',
        'total_amount',
        'paid_amount',
        'change_amount',
        'discount_percent',
        'discount_amount',
        'customer_name',      // ✅ Untuk public customer
        'customer_phone',     // ✅ Untuk public customer
        'order_type',         // ✅ 'online' atau 'offline'
        'original_order_code' // ✅ Referensi ke order code asli
    ];

    /**
     * Relationship to User (kasir/operator/admin yang input transaksi)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to TransactionDetails
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * ✅ Helper method: Cek apakah transaksi dari public customer
     */
    public function isPublicCustomer()
    {
        return !empty($this->customer_name);
    }

    /**
     * ✅ Helper method: Get nama customer (public atau authenticated)
     * Note: Ini bukan accessor, jadi nama method berbeda dengan column name
     */
    public function getCustomerDisplayName()
    {
        // Jika ada customer_name, return itu (public customer)
        if (!empty($this->customer_name)) {
            return $this->customer_name;
        }
        
        // Jika tidak, return nama user yang login
        return $this->user ? $this->user->name : '-';
    }

    /**
     * ✅ Helper method: Get display badge untuk tipe transaksi
     */
    public function getTransactionTypeBadge()
    {
        if ($this->isPublicCustomer()) {
            $type = $this->order_type ?? 'offline';
            $color = $type === 'online' ? 'info' : 'success';
            return "<span class='badge bg-{$color}'>" . ucfirst($type) . " Customer</span>";
        }
        
        return "<span class='badge bg-primary'>Internal</span>";
    }

    /**
     * ✅ Helper method: Get phone number (public atau authenticated)
     */
    public function getCustomerDisplayPhone()
    {
        return $this->customer_phone ?? ($this->user ? $this->user->phone ?? '-' : '-');
    }

    /**
     * ✅ Helper method: Get transaction source type
     */
    public function getSourceType()
    {
        return $this->isPublicCustomer() ? 'Public Customer' : 'Internal Staff';
    }

    /**
     * ✅ Helper method: Get formatted original order code
     */
    public function getOriginalOrderDisplay()
    {
        return $this->original_order_code ? "Order: {$this->original_order_code}" : null;
    }
}