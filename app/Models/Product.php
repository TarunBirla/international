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
        'delivery_charge',
        'delivery_charge_mode',
        'free_delivery_min_qty',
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
        'delivery_charge' => 'float',
        'free_delivery_min_qty' => 'integer',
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

    /**
     * Calculate Super Admin fixed delivery charge split between Buyer & Supplier for a given quantity.
     */
    public function calculateDeliveryCharges(int $quantity): array
    {
        $fixedCharge = max(0.0, (float) ($this->attributes['delivery_charge'] ?? $this->delivery_charge ?? 0));
        $mode = $this->attributes['delivery_charge_mode'] ?? $this->delivery_charge_mode ?? 'standard';
        $minFreeQty = (int) ($this->attributes['free_delivery_min_qty'] ?? $this->free_delivery_min_qty ?? 0);

        if ($fixedCharge <= 0) {
            return [
                'fixed_charge' => 0.0,
                'is_free_for_buyer' => true,
                'buyer_delivery_charge' => 0.0,
                'supplier_delivery_charge' => 0.0,
                'delivery_payer' => 'none',
                'mode' => $mode,
                'free_delivery_min_qty' => $minFreeQty > 0 ? $minFreeQty : null,
                'reason' => 'No Delivery Charge',
            ];
        }

        if ($mode === 'always_free') {
            return [
                'fixed_charge' => round($fixedCharge, 2),
                'is_free_for_buyer' => true,
                'buyer_delivery_charge' => 0.0,
                'supplier_delivery_charge' => round($fixedCharge, 2),
                'delivery_payer' => 'supplier',
                'mode' => $mode,
                'free_delivery_min_qty' => null,
                'reason' => 'Free Delivery (Supplier Covered)',
            ];
        }

        if ($mode === 'free_above_qty' && $minFreeQty > 0 && $quantity >= $minFreeQty) {
            return [
                'fixed_charge' => round($fixedCharge, 2),
                'is_free_for_buyer' => true,
                'buyer_delivery_charge' => 0.0,
                'supplier_delivery_charge' => round($fixedCharge, 2),
                'delivery_payer' => 'supplier',
                'mode' => $mode,
                'free_delivery_min_qty' => $minFreeQty,
                'reason' => "Free Delivery ({$minFreeQty}+ Qty Met)",
            ];
        }

        return [
            'fixed_charge' => round($fixedCharge, 2),
            'is_free_for_buyer' => false,
            'buyer_delivery_charge' => round($fixedCharge, 2),
            'supplier_delivery_charge' => 0.0,
            'delivery_payer' => 'buyer',
            'mode' => $mode,
            'free_delivery_min_qty' => $minFreeQty > 0 ? $minFreeQty : null,
            'reason' => ($mode === 'free_above_qty' && $minFreeQty > 0)
                ? "Free on {$minFreeQty}+ Qty"
                : 'Standard Delivery Charge',
        ];
    }

    public function getDeliveryPolicySummary(): string
    {
        $fixedCharge = max(0.0, (float) ($this->attributes['delivery_charge'] ?? $this->delivery_charge ?? 0));
        $mode = $this->attributes['delivery_charge_mode'] ?? $this->delivery_charge_mode ?? 'standard';
        $minFreeQty = (int) ($this->attributes['free_delivery_min_qty'] ?? $this->free_delivery_min_qty ?? 0);

        if ($fixedCharge <= 0) {
            return 'Free Delivery';
        }

        if ($mode === 'always_free') {
            return 'Free Delivery';
        }

        if ($mode === 'free_above_qty' && $minFreeQty > 0) {
            return '£' . number_format($fixedCharge, 2) . " (Free {$minFreeQty}+ Qty)";
        }

        return '£' . number_format($fixedCharge, 2) . ' Delivery';
    }

    public function getMainImageAttribute($value): string
    {
        if (!empty($value)) {
            if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                return $value;
            }
            return asset(ltrim($value, '/'));
        }

        return asset(self::resolveImagePathByName($this->name ?? '', $this->category->slug ?? null));
    }

    /**
     * Resolve local catalog image path based on product name & category slug
     */
    public static function resolveImagePathByName(string $name, ?string $categorySlug = null): string
    {
        $text = strtolower(trim($name . ' ' . ($categorySlug ?? '')));

        $map = [
            'press brake' => 'uploads/products/hydraulic-cnc-press-brake.jpg',
            'cnc' => 'uploads/products/hydraulic-cnc-press-brake.jpg',
            'hydraulic' => 'uploads/subcategories/hydraulic-presses.jpg',
            'lathe' => 'uploads/subcategories/lathe-milling-tools.jpg',
            'milling' => 'uploads/subcategories/lathe-milling-tools.jpg',
            'robot' => 'uploads/subcategories/robotics-automation.jpg',
            'tmt' => 'uploads/products/fe-550d-tmt-steel-rebars.jpg',
            'rebar' => 'uploads/products/fe-550d-tmt-steel-rebars.jpg',
            'steel bar' => 'uploads/subcategories/tmt-steel-bars.jpg',
            'cement' => 'uploads/subcategories/industrial-cement.jpg',
            'pipe' => 'uploads/subcategories/structural-steel-pipes.jpg',
            'flange' => 'uploads/subcategories/structural-steel-pipes.jpg',
            'scaffold' => 'uploads/subcategories/scaffolding-formwork.jpg',
            'solar' => 'uploads/products/550w-bifacial-solar-panel.jpg',
            'motor' => 'uploads/subcategories/3-phase-electric-motors.jpg',
            'transformer' => 'uploads/subcategories/power-transformers.jpg',
            'switchgear' => 'uploads/subcategories/switchgear-relays.jpg',
            'plc' => 'uploads/subcategories/switchgear-relays.jpg',
            'corrugated' => 'uploads/products/5-ply-corrugated-boxes.jpg',
            'shipping box' => 'uploads/products/5-ply-corrugated-boxes.jpg',
            'box' => 'uploads/subcategories/corrugated-shipping-boxes.jpg',
            'strapping' => 'uploads/subcategories/industrial-strapping-tape.jpg',
            'tape' => 'uploads/subcategories/packaging-film-tape.jpg',
            'pallet' => 'uploads/subcategories/storage-crates-pallets.jpg',
            'crate' => 'uploads/subcategories/storage-crates-pallets.jpg',
            'acetone' => 'uploads/products/acetone-solvent-200l-drum.jpg',
            'drum' => 'uploads/products/acetone-solvent-200l-drum.jpg',
            'solvent' => 'uploads/subcategories/industrial-solvents.jpg',
            'dye' => 'uploads/subcategories/organic-pigments-dyes.jpg',
            'pigment' => 'uploads/subcategories/organic-pigments-dyes.jpg',
            'water' => 'uploads/subcategories/water-treatment-chemicals.jpg',
            'resin' => 'uploads/subcategories/polymer-resins.jpg',
            'polymer' => 'uploads/subcategories/polymer-resins.jpg',
            'machinery' => 'uploads/categories/industrial-machinery.jpg',
            'building' => 'uploads/categories/building-construction.jpg',
            'electronic' => 'uploads/categories/electronics-electrical.jpg',
            'packaging' => 'uploads/categories/packaging-paper.jpg',
            'chemical' => 'uploads/categories/chemicals-dyes.jpg',
        ];

        foreach ($map as $keyword => $path) {
            if (str_contains($text, $keyword)) {
                return $path;
            }
        }

        return 'uploads/products/hydraulic-cnc-press-brake.jpg';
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
