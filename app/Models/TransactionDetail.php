<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'transaction_id',
    'product_id',
    'product_name',
    'purchase_price',
    'selling_price',
    'quantity',
    'subtotal'
])]
class TransactionDetail extends Model
{
    /**
     * Get the transaction header parent.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the original product referenced.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
