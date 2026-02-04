<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price',
        'subtotal',
    ];

    // ✅ Relationship ke Transaction
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    // ✅ Relationship ke Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}