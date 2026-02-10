<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProdukSize extends Model
{
    use HasFactory, SoftDeletes;

    public function ProdukSize(): HasMany
    {
        return $this->hasMany(ProdukSize::class);
    }
    protected $fillable = [
        'size',
        'produk_id',
    ];
}