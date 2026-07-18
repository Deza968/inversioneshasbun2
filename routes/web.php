<?php

use App\Http\Controllers\DeltronCatalogoController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $featuredProducts = Product::query()
        ->where('is_featured', true)
        ->orderBy('sort_order')
        ->take(4)
        ->get();

    return view('inicio', [
        'featuredProducts' => $featuredProducts,
    ]);
});

Route::get('/quienes-somos', function () {
    return view('quienes-somos');
});

Route::get('/servicios', function () {
    return view('servicios');
});

Route::get('/productos', [ProductController::class, 'index']);

Route::get('/deltron/productos', [DeltronCatalogoController::class, 'index'])->name('deltron.catalogo');

Route::get('/api/deltron/monitores', function () {
    return Product::where('proveedor', 'DELTRON')
        ->where(function ($q) {
            $q->where('category', 'like', '%monit%')
              ->orWhere('name', 'like', 'Monitor%');
        })
        ->where('name', 'not like', '%brazo%')
        ->where('name', 'not like', '%soporte%')
        ->where('name', 'not like', '%extensor%')
        ->where('name', 'not like', '%centro de trabajo%')
        ->orderBy('name')
        ->take(8)
        ->get(['id', 'name', 'brand', 'sale_price', 'price', 'stock', 'image', 'imagen_local', 'specs', 'description']);
});

Route::get('/api/deltron/productos/{cat}', function ($cat) {
    $filters = [
        'laptops' => function ($q) {
            $q->where(function ($q2) {
                $q2->where('category', 'like', '%laptop%')
                   ->orWhere('name', 'like', '%laptop%')
                   ->orWhere('name', 'like', '%notebook%');
            })
            ->where('name', 'not like', '%backpack%')
            ->where('name', 'not like', '%mochila%')
            ->where('name', 'not like', '%bolso%')
            ->where('name', 'not like', '%funda%')
            ->where('name', 'not like', '%malet%');
        },
        'computadoras' => function ($q) {
            $q->where(function ($q2) {
                $q2->where('name', 'like', '%computadora%')
                   ->orWhere('name', 'like', '%desktop%')
                   ->orWhere('name', 'like', '%mini pc%')
                   ->orWhere('name', 'like', '%workstation%')
                   ->orWhere('name', 'like', 'ThinkCentre%')
                   ->orWhere('name', 'like', 'ThinkStation%')
                   ->orWhere('name', 'like', 'ProDesk%')
                   ->orWhere('name', 'like', 'EliteDesk%');
            })
            ->where('name', 'not like', '%all-in-one%')
            ->where('name', 'not like', '%monitor%')
            ->where('name', 'not like', '%pantalla%')
            ->where('name', 'not like', '%caja de mantenimiento%')
            ->where('name', 'not like', '%centro de trabajo%')
            ->where('name', 'not like', '%disco duro%')
            ->where('name', 'not like', '%case%')
            ->where('name', 'not like', '%gabinete%')
            ->where('name', 'not like', '%antivirus%')
            ->where('name', 'not like', '%auricular%')
            ->where('name', 'not like', '%soporte%')
            ->where('name', 'not like', '%backpack%');
        },
        'gamer' => function ($q) {
            $q->where(function ($q2) {
                $q2->where('category', 'like', '%gamer%')
                   ->orWhere('name', 'like', '%gamer%')
                   ->orWhere('name', 'like', '%gaming%');
            });
        },
    ];

    $filter = $filters[$cat] ?? null;
    if (!$filter) return response()->json([]);

    return Product::where('proveedor', 'DELTRON')
        ->where($filter)
        ->orderBy('name')
        ->take(8)
        ->get(['id', 'name', 'brand', 'sale_price', 'price', 'stock', 'image', 'imagen_local', 'specs', 'description']);
});

Route::get('/categoria/{categoria}', function ($categoria) {
    $nombres = [
        'linea-blanca' => 'Línea Blanca',
        'televisores' => 'Televisores',
        'electrodomesticos' => 'Electrodomésticos',
        'laptops' => 'Laptops',
    ];

    $titulo = $nombres[$categoria] ?? ucfirst(str_replace('-', ' ', $categoria));

    return view('categoria', ['titulo' => $titulo]);
});

Route::get('/api/sego/productos', [\App\Http\Controllers\SegoController::class, 'productos']);

Route::get('/contacto', function () {
    return view('contacto');
});
