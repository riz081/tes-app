<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk mass assignment
    protected $fillable = [
        'name',
        'description',
        'picture',
        'price',
        'stock',
    ];

    // Kolom yang disembunyikan saat serialisasi (JSON/array)
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    // Konversi tipe data kolom otomatis
    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];

    protected function picture(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value
                ? Storage::disk('public')->url($value)
                : null,
        );
    }
}
