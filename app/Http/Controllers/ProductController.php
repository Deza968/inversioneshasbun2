<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($cat = $request->query('categoria')) {
            $query->where('category', $cat);
        }

        if ($brand = $request->query('marca')) {
            $query->where('brand', $brand);
        }

        if ($rams = $request->query('ram')) {
            $rams = (array) $rams;
            $query->where(function ($q) use ($rams) {
                foreach ($rams as $ram) {
                    $ram = (int) $ram;
                    $q->orWhere('name', 'like', "%{$ram}GB%");
                }
            });
        }

        $proveedors = Product::select('proveedor')
            ->whereNotNull('proveedor')
            ->distinct()
            ->orderBy('proveedor')
            ->pluck('proveedor');

        if ($provs = $request->query('proveedor')) {
            $provs = (array) $provs;
            $query->whereIn('proveedor', $provs);
        }

        if ($precioMin = $request->query('precio_min')) {
            $query->where('price', '>=', (float) $precioMin);
        }

        if ($precioMax = $request->query('precio_max')) {
            $query->where('price', '<=', (float) $precioMax);
        }

        if ($stocks = $request->query('stock')) {
            $stocks = (array) $stocks;
            $query->byStockBadge($stocks);
        }

        $perPage = $request->query('por_pagina', 48);
        $products = $query->paginate(min((int) $perPage, 96));

        $categories = Product::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $brands = Product::select('brand')
            ->whereNotNull('brand')
            ->distinct()
            ->orderBy('brand')
            ->pluck('brand');

        $ramValues = $this->extractRamValues();

        $categoryBrands = Product::select('category', 'brand')
            ->whereNotNull('brand')->where('brand', '!=', '')
            ->distinct()
            ->orderBy('category')->orderBy('brand')
            ->get()
            ->groupBy('category')
            ->map(fn ($items) => $items->pluck('brand')->take(8)->values());

        $featuredProducts = Product::where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $view = $request->query('vista') === 'alt' ? 'productos-alt' : 'productos';

        return view($view, [
            'products' => $products,
            'featuredProducts' => $featuredProducts->isNotEmpty() ? $featuredProducts : Product::orderBy('sort_order')->orderBy('name')->take(4)->get(),
            'categories' => $categories,
            'brands' => $brands,
            'proveedors' => $proveedors,
            'ramValues' => $ramValues,
            'categoryBrands' => $categoryBrands,
        ]);
    }

    private function extractRamValues(): array
    {
        $names = Product::pluck('name');
        $rams = [];
        foreach ($names as $n) {
            if (preg_match('/(\d+)\s*GB\s*(?:DDR[345]|LPDDR[345X]*|RAM)/i', $n, $m)
                || preg_match('/(?:^|\/|,\s|\s)(\d+)GB(?:\s|$|\/|,)/i', $n, $m)) {
                $r = (int) $m[1];
                if ($r >= 4 && $r <= 128) {
                    $rams[$r] = ($rams[$r] ?? 0) + 1;
                }
            }
        }
        ksort($rams);
        return $rams;
    }
}
