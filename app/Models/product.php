<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'price',
        'stock',
        'image',
        'product_name',
        'product_price',
        'product_stock',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    public function getNameAttribute($value): ?string
    {
        return $this->attributes[$this->nameColumn()] ?? $value;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes[$this->nameColumn()] = $value;
    }

    public function getPriceAttribute($value): mixed
    {
        return $this->attributes[$this->priceColumn()] ?? $value;
    }

    public function setPriceAttribute($value): void
    {
        $this->attributes[$this->priceColumn()] = $value;
    }

    public function getStockAttribute($value): mixed
    {
        return $this->attributes[$this->stockColumn()] ?? $value;
    }

    public function setStockAttribute($value): void
    {
        $this->attributes[$this->stockColumn()] = $value;
    }

    public function getImageUrlAttribute(): string
    {
        if (! empty($this->image)) {
            return asset($this->image);
        }

        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 640 360'%3E%3Crect width='640' height='360' fill='%23e9ecef'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%236c757d' font-family='Arial' font-size='32'%3ENo Image%3C/text%3E%3C/svg%3E";
    }

    protected function nameColumn(): string
    {
        return Schema::hasColumn($this->getTable(), 'name') ? 'name' : 'product_name';
    }

    protected function priceColumn(): string
    {
        return Schema::hasColumn($this->getTable(), 'price') ? 'price' : 'product_price';
    }

    protected function stockColumn(): string
    {
        return Schema::hasColumn($this->getTable(), 'stock') ? 'stock' : 'product_stock';
    }
}
