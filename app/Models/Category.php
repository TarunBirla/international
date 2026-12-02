<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'icon',
        'image',
        'description',
        'is_featured',
        'show_on_home',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'show_on_home' => 'boolean',
    ];

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            return asset(ltrim($this->image, '/'));
        }

        return asset(self::resolveImagePathByName($this->name ?? '', $this->slug ?? '', !empty($this->parent_id)));
    }

    /**
     * Resolve local catalog image path based on category/subcategory name & slug
     */
    public static function resolveImagePathByName(string $name, ?string $slug = null, bool $isSubcategory = false): string
    {
        $text = strtolower(trim($name . ' ' . ($slug ?? '')));

        $map = [
            // Subcategories (specific keywords first)
            'cnc' => 'uploads/subcategories/cnc-machines.jpg',
            'hydraulic' => 'uploads/subcategories/hydraulic-presses.jpg',
            'press' => 'uploads/subcategories/hydraulic-presses.jpg',
            'lathe' => 'uploads/subcategories/lathe-milling-tools.jpg',
            'milling' => 'uploads/subcategories/lathe-milling-tools.jpg',
            'robot' => 'uploads/subcategories/robotics-automation.jpg',
            'automation' => 'uploads/subcategories/robotics-automation.jpg',
            'tmt' => 'uploads/subcategories/tmt-steel-bars.jpg',
            'rebar' => 'uploads/subcategories/tmt-steel-bars.jpg',
            'steel bar' => 'uploads/subcategories/tmt-steel-bars.jpg',
            'cement' => 'uploads/subcategories/industrial-cement.jpg',
            'pipe' => 'uploads/subcategories/structural-steel-pipes.jpg',
            'tube' => 'uploads/subcategories/structural-steel-pipes.jpg',
            'scaffold' => 'uploads/subcategories/scaffolding-formwork.jpg',
            'formwork' => 'uploads/subcategories/scaffolding-formwork.jpg',
            'solar' => 'uploads/subcategories/solar-energy-panels.jpg',
            'motor' => 'uploads/subcategories/3-phase-electric-motors.jpg',
            'transformer' => 'uploads/subcategories/power-transformers.jpg',
            'switchgear' => 'uploads/subcategories/switchgear-relays.jpg',
            'relay' => 'uploads/subcategories/switchgear-relays.jpg',
            'corrugated' => 'uploads/subcategories/corrugated-shipping-boxes.jpg',
            'box' => 'uploads/subcategories/corrugated-shipping-boxes.jpg',
            'carton' => 'uploads/subcategories/corrugated-shipping-boxes.jpg',
            'strapping' => 'uploads/subcategories/industrial-strapping-tape.jpg',
            'film' => 'uploads/subcategories/packaging-film-tape.jpg',
            'tape' => 'uploads/subcategories/packaging-film-tape.jpg',
            'crate' => 'uploads/subcategories/storage-crates-pallets.jpg',
            'pallet' => 'uploads/subcategories/storage-crates-pallets.jpg',
            'solvent' => 'uploads/subcategories/industrial-solvents.jpg',
            'acetone' => 'uploads/subcategories/industrial-solvents.jpg',
            'pigment' => 'uploads/subcategories/organic-pigments-dyes.jpg',
            'dye' => 'uploads/subcategories/organic-pigments-dyes.jpg',
            'water' => 'uploads/subcategories/water-treatment-chemicals.jpg',
            'resin' => 'uploads/subcategories/polymer-resins.jpg',
            'polymer' => 'uploads/subcategories/polymer-resins.jpg',
            // Parent categories
            'machinery' => 'uploads/categories/industrial-machinery.jpg',
            'equipment' => 'uploads/categories/industrial-machinery.jpg',
            'building' => 'uploads/categories/building-construction.jpg',
            'construction' => 'uploads/categories/building-construction.jpg',
            'electronic' => 'uploads/categories/electronics-electrical.jpg',
            'electrical' => 'uploads/categories/electronics-electrical.jpg',
            'packaging' => 'uploads/categories/packaging-paper.jpg',
            'paper' => 'uploads/categories/packaging-paper.jpg',
            'chemical' => 'uploads/categories/chemicals-dyes.jpg',
        ];

        foreach ($map as $keyword => $path) {
            if (str_contains($text, $keyword)) {
                return $path;
            }
        }

        return $isSubcategory
            ? 'uploads/subcategories/cnc-machines.jpg'
            : 'uploads/categories/industrial-machinery.jpg';
    }

    public function scopeOnHome($query)
    {
        return $query->where('show_on_home', true);
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subcategories()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order', 'asc');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function rfqs()
    {
        return $this->hasMany(Rfq::class);
    }
}
