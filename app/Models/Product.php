<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Productimage;
use App\Models\Productsize;
use App\Models\Productcolor;
use App\Models\Size;
use App\Models\Color;
use App\Models\Review;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Brand;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'subcategory_id',
        'childcategory_id',
        'brand_id',
        'purchase_price',
        'old_price',
        'new_price',
        'stock',
        'pro_unit',
        'pro_video',
        'description',
        'short_description',
        'topsale',
        'feature_product',
        'status',
        'product_code',
        'has_variants',
        'price_min',
        'price_max'
    ];

    use HasFactory;

    protected $guarded = [];

    /**
     * Cast decimals properly
     */
    protected $casts = [
        'price_min' => 'decimal:2',
        'price_max' => 'decimal:2',
        'new_price' => 'decimal:2',
        'old_price' => 'decimal:2',
    ];

    /**
     * Use slug for route model binding.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Single primary image
     */
    public function image()
    {
        return $this->hasOne(Productimage::class, 'product_id')
                    ->select('id', 'image', 'product_id');
    }

    /**
     * All images
     */
    public function images()
    {
        return $this->hasMany(Productimage::class, 'product_id')
                    ->select('id', 'image', 'product_id');
    }

    /**
     * Reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class, 'product_id');
    }

    /**
     * Category relations
     */
    public function category()
    {
        return $this->hasOne(Category::class, 'id', 'category_id')
                    ->select('id', 'name', 'slug');
    }

    public function subcategory()
    {
        return $this->hasOne(Subcategory::class, 'id', 'subcategory_id')
                    ->select('id', 'subcategoryName', 'slug');
    }

    public function childcategory()
    {
        return $this->hasOne(Childcategory::class, 'id', 'childcategory_id')
                    ->select('id', 'childcategoryName', 'slug');
    }

    public function brand()
    {
        return $this->hasOne(Brand::class, 'id', 'brand_id')
                    ->select('id', 'name', 'slug');
    }

    /**
     * Many-to-many sizes (pivot)
     * Include both 'price' and 'new_price' in pivot to stay compatible.
     */
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'productsizes', 'product_id', 'size_id')
                    ->withPivot('price', 'new_price', 'stock')
                    ->withTimestamps();
    }

    /**
     * Many-to-many colors (pivot)
     */
    public function colors()
    {
        return $this->belongsToMany(Color::class, 'productcolors', 'product_id', 'color_id')
                    ->withTimestamps();
    }

    /**
     * Productsize model rows (productsizes table) — variants (hasMany)
     */
    public function prosizes()
    {
        return $this->hasMany(Productsize::class, 'product_id');
    }

    /**
     * Single productsize (hasOne) — compatibility for code using 'prosize' (singular)
     * Some places eager-load 'prosize' — provide this wrapper to avoid RelationNotFound errors
     */
    public function prosize()
    {
        return $this->hasOne(Productsize::class, 'product_id');
    }

    /**
     * Many productcolors (hasMany)
     */
    public function procolors()
    {
        return $this->hasMany(Productcolor::class, 'product_id');
    }

    /**
     * Single productcolor (hasOne) — compatibility for code using 'procolor' (singular)
     */
    public function procolor()
    {
        return $this->hasOne(Productcolor::class, 'product_id');
    }

    /**
     * Alias: variants
     */
    public function variants()
    {
        return $this->hasMany(Productsize::class, 'product_id');
    }

    /*
     * =====================================================================
     *  VARIABLE PRODUCT HELPERS (min price / max price / isVariable)
     * =====================================================================
     */

    /**
     * Whether product has variant rows (productsizes)
     *
     * @return bool
     */
    public function isVariable()
    {
        if ($this->relationLoaded('prosizes')) {
            return $this->prosizes->isNotEmpty();
        }
        return $this->prosizes()->exists();
    }

    /**
     * Return minimum variant price or product new_price
     *
     * @return float|null
     */
    public function getMinPrice()
    {
        // First, prefer stored DB column if present (faster than computing from variants)
        if (isset($this->price_min) && $this->price_min !== null && $this->price_min > 0) {
            return (float) $this->price_min;
        }

        // Get collection of prosizes either loaded or from DB
        $collection = $this->relationLoaded('prosizes') ? $this->prosizes : $this->prosizes()->get();

        if ($collection->isNotEmpty()) {
            // map each variant to its numeric price (prefer new_price, fallback to price)
            $prices = $collection->map(function ($item) {
                if (isset($item->new_price) && $item->new_price !== null && $item->new_price > 0) {
                    return (float) $item->new_price;
                }
                if (isset($item->price) && $item->price !== null && $item->price > 0) {
                    return (float) $item->price;
                }
                return null;
            })->filter();

            if ($prices->isNotEmpty()) {
                return (float) $prices->min();
            }
        }

        return $this->new_price !== null && $this->new_price > 0 ? (float) $this->new_price : (
               $this->old_price !== null && $this->old_price > 0 ? (float) $this->old_price : null
        );
    }

    /**
     * Return maximum variant price or product new_price
     *
     * @return float|null
     */
    public function getMaxPrice()
    {
        // Prefer stored DB column if present
        if (isset($this->price_max) && $this->price_max !== null && $this->price_max > 0) {
            return (float) $this->price_max;
        }

        $collection = $this->relationLoaded('prosizes') ? $this->prosizes : $this->prosizes()->get();

        if ($collection->isNotEmpty()) {
            $prices = $collection->map(function ($item) {
                if (isset($item->new_price) && $item->new_price !== null && $item->new_price > 0) {
                    return (float) $item->new_price;
                }
                if (isset($item->price) && $item->price !== null && $item->price > 0) {
                    return (float) $item->price;
                }
                return null;
            })->filter();

            if ($prices->isNotEmpty()) {
                return (float) $prices->max();
            }
        }

        return $this->new_price !== null && $this->new_price > 0 ? (float) $this->new_price : (
               $this->old_price !== null && $this->old_price > 0 ? (float) $this->old_price : null
        );
    }

    /**
     * Accessor for convenience: $product->price_range
     * returns either "min - max" or single price as string (without currency)
     *
     * @return string|null
     */
    public function getPriceRangeAttribute()
    {
        $min = $this->getMinPrice();
        $max = $this->getMaxPrice();

        if ($min === null && $max === null) return null;

        // If both exist and different -> range
        if ($min !== null && $max !== null && $min != $max) {
            return number_format($min, 0, '.', ',') . ' - ' . number_format($max, 0, '.', ',');
        }

        // otherwise show single price (min or max)
        $single = $min ?? $max;
        return number_format($single, 0, '.', ',');
    }
}