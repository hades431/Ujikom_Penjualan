<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo as RelationsBelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use illuminate\Database\Eloquent\Relations\HasMany; 

class Produk extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ["id"];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function brand():RelationsBelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
    public function category():RelationsBelongsTo
    {
        return $this->belongsTo(category::class, 'category_id');
    }
    public function photos():HasMany
    {
        return $this->hasMany(ProdukPhoto::class);
    }
    public function sizes():HasMany
    {
        return $this->hasMany(ProdukSize::class);
    }
}