<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ← Tambah ini

class Product extends Model
{
    use HasFactory, SoftDeletes; // ← Tambah SoftDeletes

    protected $fillable = [
        'category_id',
        'name',
        'code',
        'description',
        'stock',
        'unit',
        'min_order',
        'price',
        'image',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($product) {
            if (empty($product->code)) {
                $product->code = 'PRD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            }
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
}