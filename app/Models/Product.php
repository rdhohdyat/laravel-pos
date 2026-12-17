<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'category_id',
    'name',
    'sku',
    'barcode',
    'purchase_price',
    'selling_price',
    'stock',
    'image',
    'status'
])]
class Product extends Model
{
    use HasFactory;
    /**
     * Get the category that this product belongs to.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all transaction line items referencing this product.
     */
    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    /**
     * Scope: Filter by Category (Encapsulation)
     */
    public function scopeFilterByCategory($query, $categoryId)
    {
        return $query->when($categoryId, function ($q) use ($categoryId) {
            $q->where('category_id', $categoryId);
        });
    }

    /**
     * Scope: Filter by Status (Encapsulation)
     */
    public function scopeFilterByStatus($query, $status)
    {
        return $query->when($status, function ($q) use ($status) {
            $q->where('status', $status);
        });
    }

    /**
     * Scope: Filter by Stock Status (Encapsulation)
     */
    public function scopeFilterByStockStatus($query, $stockStatus)
    {
        return $query->when($stockStatus, function ($q) use ($stockStatus) {
            if ($stockStatus === 'low') {
                $q->where('stock', '<=', 5);
            } elseif ($stockStatus === 'safe') {
                $q->where('stock', '>', 5);
            } elseif ($stockStatus === 'empty') {
                $q->where('stock', 0);
            }
        });
    }

    /**
     * Scope: Apply Sorting (Encapsulation)
     */
    public function scopeApplySorting($query, $sortBy)
    {
        return $query->when($sortBy, function ($q) use ($sortBy) {
            if ($sortBy === 'name_asc') {
                $q->orderBy('name', 'asc');
            } elseif ($sortBy === 'name_desc') {
                $q->orderBy('name', 'desc');
            } elseif ($sortBy === 'price_asc') {
                $q->orderBy('selling_price', 'asc');
            } elseif ($sortBy === 'price_desc') {
                $q->orderBy('selling_price', 'desc');
            }
        }, function ($q) {
            $q->orderBy('name', 'asc');
        });
    }
}
