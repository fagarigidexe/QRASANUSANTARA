<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
        'stock',
        'category',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'stock' => 'integer',
    ];

    /**
     * Scope untuk menu yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk menu featured
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /**
     * Get full image URL.
     */
    public function getImageUrlAttribute()
    {
        if (! $this->image) {
            return asset('images/no-image.svg');
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        $cleanImage = ltrim($this->image, '/');
        $publicPath = public_path('images/' . $cleanImage);
        $publicBasenamePath = public_path('images/' . basename($cleanImage));

        if (file_exists($publicPath)) {
            return asset('images/' . $cleanImage);
        }

        if (file_exists($publicBasenamePath)) {
            return asset('images/' . basename($cleanImage));
        }

        // Fallback: if DB stores menus/xxx.jpg but file is in public/images/xxx.jpg
        if (Str::startsWith($cleanImage, 'menus/')) {
            $basename = basename($cleanImage);
            $directPublicPath = public_path('images/' . $basename);
            if (file_exists($directPublicPath)) {
                return asset('images/' . $basename);
            }
        }

        if (Storage::disk('public')->exists($cleanImage)) {
            return url('storage/' . $cleanImage);
        }

        return asset('images/no-image.svg');
    }
}
