<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'description',
        'stock',
        'unit',
        'min_order',
        'price',
        'discount_type',
        'discount_percentage',
        'discount_amount',
        'final_price',
        'image',
        'banner_image',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->code)) {
                $product->code = 'PRD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            }
            
            // Hitung final price saat create
            $product->calculateFinalPrice();
        });
        
        static::updating(function ($product) {
            // Hitung ulang final price saat update
            $product->calculateFinalPrice();
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function getUnitLabelAttribute()
    {
        $labels = [
            'pcs' => 'Pcs',
            'kg' => 'Kg',
            'liter' => 'Liter',
            'gram' => 'Gram',
            'ml' => 'ML',
        ];

        return $labels[$this->unit] ?? 'Pcs';
    }
    
    /**
     * Calculate final price based on discount
     */
    public function calculateFinalPrice()
    {
        if ($this->discount_type === 'percentage') {
            // Diskon persentase
            $discountAmount = ($this->price * $this->discount_percentage) / 100;
            $this->final_price = $this->price - $discountAmount;
        } elseif ($this->discount_type === 'fixed') {
            // Diskon nominal tetap
            $this->final_price = $this->price - $this->discount_amount;
            if ($this->final_price < 0) {
                $this->final_price = 0;
            }
        } else {
            // Tidak ada diskon
            $this->final_price = $this->price;
        }
    }
    
    /**
     * Get discount amount in rupiah
     */
    public function getDiscountAmountRupiahAttribute()
    {
        if ($this->discount_type === 'percentage') {
            return ($this->price * $this->discount_percentage) / 100;
        } elseif ($this->discount_type === 'fixed') {
            return $this->discount_amount;
        }
        return 0;
    }
    
    /**
     * Check if product has discount
     */
    public function hasDiscount()
    {
        return $this->discount_type !== 'none' && 
               (($this->discount_type === 'percentage' && $this->discount_percentage > 0) ||
                ($this->discount_type === 'fixed' && $this->discount_amount > 0));
    }
    
    /**
     * Get formatted discount label
     */
    public function getDiscountLabelAttribute()
    {
        if (!$this->hasDiscount()) {
            return null;
        }
        
        if ($this->discount_type === 'percentage') {
            return $this->discount_percentage . '%';
        } elseif ($this->discount_type === 'fixed') {
            return 'Rp ' . number_format($this->discount_amount, 0, ',', '.');
        }
        
        return null;
    }
}