<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'company_id',
        'category_id',
        'name',
        'slug',
        'sku',
        'hs_code',
        'short_description',
        'full_description',
        'technical_specifications',
        'main_image',
        'gallery_images',
        'currency',
        'base_price',
        'b2b_price',
        'b2c_price',
        'b2b_min_qty',
        'price_on_request',
        'moq',
        'unit',
        'volume_pricing',
        'weight_kg',
        'dimensions',
        'lead_time_days',
        'manufacturing_capacity',
        'origin_country',
        'direct_purchase_enabled',
        'status',
        'is_featured',
        'stock_quantity',
        'views_count',
    ];

    protected $casts = [
        'technical_specifications' => 'array',
        'gallery_images' => 'array',
        'volume_pricing' => 'array',
        'price_on_request' => 'boolean',
        'direct_purchase_enabled' => 'boolean',
        'is_featured' => 'boolean',
        'base_price' => 'float',
        'b2b_price' => 'float',
        'b2c_price' => 'float',
        'b2b_min_qty' => 'integer',
        'weight_kg' => 'float',
    ];

    public function supplier()
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function enquiries()
    {
        return $this->hasMany(Enquiry::class);
    }

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function getB2bPriceAttribute($value): float
    {
        if ($value !== null && (float) $value > 0) {
            return (float) $value;
        }
        return (float) ($this->attributes['base_price'] ?? 0);
    }

    public function getB2cPriceAttribute($value): float
    {
        if ($value !== null && (float) $value > 0) {
            return (float) $value;
        }
        $base = (float) ($this->attributes['base_price'] ?? 0);
        return round($base * 1.25, 2);
    }

    public function getB2bThreshold(): int
    {
        $min = (int) ($this->attributes['b2b_min_qty'] ?? 100);
        return $min > 0 ? $min : 100;
    }

    public function isB2bQuantity(int $quantity): bool
    {
        return $quantity >= $this->getB2bThreshold();
    }

    public function getPricingTierForQuantity(int $quantity): string
    {
        return $this->isB2bQuantity($quantity) ? 'B2B' : 'B2C';
    }

    public function getEffectivePriceForQuantity(int $quantity): float
    {
        if ($this->price_on_request) {
            return 0.00;
        }

        if ($quantity >= $this->getB2bThreshold()) {
            return (float) $this->b2b_price;
        }

        return (float) $this->b2c_price;
    }

    public function getMainImageAttribute($value): string
    {
        if (empty($value)) {
            return 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&q=80';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return asset(ltrim($value, '/'));
    }

    public function getCountryFlagAttribute(): string
    {
        $country = trim($this->origin_country ?? '');
        return match ($country) {
            'India' => '🇮🇳',
            'China' => '🇨🇳',
            'United Kingdom', 'UK', 'GB', 'Great Britain' => '🇬🇧',
            'Germany', 'Deutschland' => '🇩🇪',
            'United States', 'USA', 'US' => '🇺🇸',
            'Japan' => '🇯🇵',
            'Italy', 'Italia' => '🇮🇹',
            'France' => '🇫🇷',
            'Spain' => '🇪🇸',
            default => '🌐',
        };
    }
}
