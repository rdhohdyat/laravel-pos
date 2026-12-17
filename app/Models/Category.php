<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['name', 'description', 'icon'])]
class Category extends Model
{
    use HasFactory;

    /**
     * Get all products belonging to this category.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
