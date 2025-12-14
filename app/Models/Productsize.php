<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Productsize extends Model
{
    use HasFactory;

    /**
     * Table name (optional if you follow Laravel convention)
     * kept for clarity.
     */
    protected $table = 'productsizes';

    /**
     * Fillable columns - যেগুলো mass assignable
     */
    protected $fillable = [
        'product_id',
        'size_id',
        'price',
        'new_price',
        'stock',
    ];

    /**
     * Casts for decimals so they return as floats/strings correctly
     */
    protected $casts = [
        'price' => 'decimal:2',
        'new_price' => 'decimal:2',
    ];

    /**
     * Each variant (productsizes row) belongs to a product
     */
    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }

    /**
     * Relation to Size model (a variant references a size)
     * kept as belongsTo (more semantically correct than hasOne)
     */
    public function size()
    {
        return $this->belongsTo(\App\Models\Size::class, 'size_id');
    }
}
