<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'sku',
        'codigo_sego',
        'part_number',
        'name',
        'category',
        'brand',
        'description',
        'specs',
        'stock',
        'price',
        'purchase_price',
        'sale_price',
        'image',
        'imagen_local',
        'badge',
        'is_featured',
        'sort_order',
        'source',
        'proveedor',
        'estado',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    public function getSalePriceFormattedAttribute(): string
    {
        return 'S/ ' . number_format($this->sale_price ?? $this->price, 2);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->price > 0 && $this->sale_price > 0 && $this->sale_price < $this->price) {
            return (int) round((1 - $this->sale_price / $this->price) * 100);
        }
        return null;
    }

    public function getImageFallbackAttribute(): string
    {
        $map = [
            'Seguridad' => 'images/placeholders/seguridad.svg',
            'Redes' => 'images/placeholders/redes.svg',
            'Componentes' => 'images/placeholders/componentes.svg',
            'Accesorios' => 'images/placeholders/accesorios.svg',
            'Impresoras y accesorios' => 'images/placeholders/impresoras-y-accesorios.svg',
            'Para oficina' => 'images/placeholders/para-oficina.svg',
            'Entretenimiento' => 'images/placeholders/entretenimiento.svg',
            'Para estudiar' => 'images/placeholders/para-estudiar.svg',
            'Proteccion' => 'images/placeholders/proteccion.svg',
            'Zona gamer' => 'images/placeholders/zona-gamer.svg',
            'Para diseño' => 'images/placeholders/para-diseno.svg',
        ];
        return asset($map[$this->category] ?? 'images/placeholders/accesorios.svg');
    }

    public function getImageOnlineFallbackAttribute(): string
    {
        $text = urlencode($this->name ?: 'Producto');
        return "https://placehold.co/400x300/1a1a1a/ff1f4b?text={$text}";
    }

    public function getStockBadgeAttribute(): string
    {
        if (empty($this->stock)) {
            return 'consultar';
        }
        $lower = strtolower($this->stock);
        if (str_contains($lower, 'agotado') || str_contains($lower, 'sin stock')) {
            return 'agotado';
        }
        if (str_contains($lower, 'disponible') || str_contains($lower, 'stock')) {
            return 'disponible';
        }
        if (is_numeric($this->stock) && (int) $this->stock > 0) {
            return 'disponible';
        }
        return 'consultar';
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByBrand($query, string $brand)
    {
        return $query->where('brand', $brand);
    }

    public function scopeByStockBadge($query, array $badges)
    {
        $badges = array_map('strtolower', $badges);
        $cases = [];
        if (in_array('disponible', $badges)) {
            $cases[] = "(stock IS NOT NULL AND stock != '' AND (LOWER(stock) LIKE '%disponible%' OR LOWER(stock) LIKE '%stock%' OR (CAST(stock AS UNSIGNED) > 0)))";
        }
        if (in_array('agotado', $badges)) {
            $cases[] = "(stock IS NOT NULL AND stock != '' AND (LOWER(stock) LIKE '%agotado%' OR LOWER(stock) LIKE '%sin stock%'))";
        }
        if (in_array('consultar', $badges)) {
            $cases[] = "(stock IS NULL OR stock = '' OR (stock NOT LIKE '%disponible%' AND stock NOT LIKE '%stock%' AND stock NOT LIKE '%agotado%' AND stock NOT LIKE '%sin stock%'))";
        }
        if (!empty($cases)) {
            $query->whereRaw('(' . implode(' OR ', $cases) . ')');
        }
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('brand', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%")
              ->orWhere('code', 'like', "%{$term}%")
              ->orWhere('specs', 'like', "%{$term}%");
        });
    }
}
