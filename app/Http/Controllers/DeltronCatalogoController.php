<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class DeltronCatalogoController extends Controller
{
    private const PER_PAGE = 24;
    private const CACHE_TTL = 600;

    public function index()
    {
        $term = request('q');
        $category = request('categoria');
        $brand = request('marca');
        $sort = request('orden', 'nombre');
        $perPage = (int) request('por_pagina', self::PER_PAGE);
        $perPage = min(max($perPage, 12), 96);

        $cacheKey = "deltron_catalogo:{$term}:{$category}:{$brand}:{$sort}:{$perPage}:" . request('page', 1);

        $products = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($term, $category, $brand, $sort, $perPage) {
            $query = Product::where('proveedor', 'DELTRON');

            if ($term) {
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                      ->orWhere('code', 'like', "%{$term}%")
                      ->orWhere('brand', 'like', "%{$term}%")
                      ->orWhere('specs', 'like', "%{$term}%");
                });
            }

            if ($category) {
                $query->where('category', $category);
            }

            if ($brand) {
                $query->where('brand', $brand);
            }

            $query->orderBy(match ($sort) {
                'precio_asc' => 'sale_price',
                'precio_desc' => 'sale_price',
                'nombre' => 'name',
                default => 'sort_order',
            }, in_array($sort, ['precio_desc', 'nombre_desc']) ? 'desc' : 'asc');

            if (in_array($sort, ['precio_desc', 'precio_asc'])) {
                $query->orderBy('id');
            }

            return $query->paginate($perPage);
        });

        $categories = Cache::remember('deltron_categorias', 3600, function () {
            return Product::where('proveedor', 'DELTRON')
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->orderBy('total', 'desc')
                ->get();
        });

        $brands = Cache::remember('deltron_marcas', 3600, function () {
            return Product::where('proveedor', 'DELTRON')
                ->selectRaw('brand, count(*) as total')
                ->whereNotNull('brand')
                ->where('brand', '!=', '')
                ->groupBy('brand')
                ->orderBy('total', 'desc')
                ->get();
        });

        return view('deltron.index', [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'filters' => [
                'q' => $term,
                'categoria' => $category,
                'marca' => $brand,
                'orden' => $sort,
                'por_pagina' => $perPage,
            ],
        ]);
    }
}
