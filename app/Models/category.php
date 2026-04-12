<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_name',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product');
    }

    public function getNameAttribute($value): ?string
    {
        return $this->attributes[$this->nameColumn()] ?? $value;
    }

    public function setNameAttribute($value): void
    {
        $this->attributes[$this->nameColumn()] = $value;
    }

    protected function nameColumn(): string
    {
        return Schema::hasColumn($this->getTable(), 'name') ? 'name' : 'category_name';
    }
}
