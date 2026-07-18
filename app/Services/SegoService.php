<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\DomCrawler\Crawler;

class SegoService
{
    private const BASE_URL = 'https://www.sego.com.pe';

    private const CATEGORIES = [
        'cctv'           => ['slug' => 'cctv-108', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'alarmas'        => ['slug' => 'alarmas-contra-robo-113', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'almacenamiento' => ['slug' => 'almacenamiento-142', 'map' => 'Entretenimiento', 'badge' => 'ALMACENAMIENTO'],
        'acceso'         => ['slug' => 'control-acceso-y-asistencia-120', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'networking'     => ['slug' => 'networking-103', 'map' => 'Redes', 'badge' => 'REDES'],
        'ups'            => ['slug' => 'fuentes-transf-ups-etc-153', 'map' => 'Proteccion', 'badge' => 'PROTECCION'],
        'radios'         => ['slug' => 'radios-moviles-223', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'videoporteros'  => ['slug' => 'videoporteros-e-intercomunicadores-213', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'incendio'       => ['slug' => 'alarmas-contra-incendio-158', 'map' => 'Seguridad', 'badge' => 'SEGURIDAD'],
        'audio'          => ['slug' => 'audio-278', 'map' => 'Entretenimiento', 'badge' => 'ENTRETENIMIENTO'],
        'energia'        => ['slug' => 'energia-solar-288', 'map' => 'Proteccion', 'badge' => 'PROTECCION'],
        'automation'     => ['slug' => 'automatizacion-259', 'map' => 'Accesorios', 'badge' => null],
        'pos'            => ['slug' => 'punto-de-venta-pos-268', 'map' => 'Accesorios', 'badge' => null],
    ];

    public static function calcularPrecioVenta(float $purchasePrice): float
    {
        return round((($purchasePrice * 1.18) * 3.7) * 1.35, 2);
    }

    public function sync(int $limit = 200, ?string $categoryFilter = null, bool $dryRun = false): array
    {
        $imported = 0;
        $updated = 0;
        $errors = 0;

        $apiUrl = config('services.sego.api_url');
        $token = config('services.sego.token');

        if ($apiUrl && $token) {
            return $this->syncViaApi($apiUrl, $token, $limit, $categoryFilter, $dryRun);
        }

        return $this->syncViaScraping($limit, $categoryFilter, $dryRun);
    }

    private function syncViaApi(string $apiUrl, string $token, int $limit, ?string $categoryFilter, bool $dryRun): array
    {
        $imported = 0;
        $updated = 0;
        $errors = 0;

        try {
            $response = Http::withToken($token)
                ->timeout(60)
                ->get("{$apiUrl}/productos", [
                    'limit' => $limit,
                    'categoria' => $categoryFilter,
                ]);

            if (!$response->successful()) {
                Log::error("SEGO API error: {$response->status()} - {$response->body()}");
                return compact('imported', 'updated', 'errors');
            }

            $products = $response->json('data', []);

            foreach ($products as $item) {
                if ($imported + $updated >= $limit) break;

                try {
                    $result = $this->saveProduct($item, $dryRun);
                    if ($result === 'imported') $imported++;
                    if ($result === 'updated') $updated++;
                } catch (\Exception $e) {
                    $errors++;
                    Log::error("SEGO API: error guardando producto: {$e->getMessage()}");
                }
            }
        } catch (\Exception $e) {
            Log::error("SEGO API: error de conexion: {$e->getMessage()}");
            $errors++;
        }

        return compact('imported', 'updated', 'errors');
    }

    private function syncViaScraping(int $limit, ?string $categoryFilter, bool $dryRun): array
    {
        $imported = 0;
        $updated = 0;
        $errors = 0;

        foreach (self::CATEGORIES as $key => $cfg) {
            if ($imported + $updated >= $limit) break;
            if ($categoryFilter && $key !== $categoryFilter) continue;

            $page = 1;
            $pageCount = 0;

            while ($imported + $updated < $limit) {
                $url = self::BASE_URL . "/shop/category/{$cfg['slug']}?page={$page}";

                try {
                    $response = Http::withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                        'Accept-Language' => 'es-PE,es;q=0.9,en;q=0.8',
                    ])->timeout(30)->get($url);

                    if (!$response->successful()) break;

                    $crawler = new Crawler($response->body());
                    $items = $crawler->filter('div.tp-product-item.tp-product-item-grid-1');

                    if ($items->count() === 0) break;

                    $pageCount = 0;
                    $items->each(function (Crawler $node) use (&$imported, &$updated, &$errors, $limit, $dryRun, $key, $cfg, &$pageCount) {
                        if ($imported + $updated >= $limit) return;

                        $titleNode = $node->filter('h6.tp-product-title a');
                        if ($titleNode->count() === 0) return;
                        $name = trim($titleNode->first()->text());
                        if (empty($name)) return;

                        $sku = '';
                        $skuNode = $node->filter('p:has(strong)');
                        if ($skuNode->count() > 0) {
                            $skuText = trim($skuNode->first()->text());
                            $sku = trim(str_replace('SKU:', '', $skuText));
                        }

                        $image = '';
                        $imgNode = $node->filter('img.tp-product-image');
                        if ($imgNode->count() > 0) {
                            $src = $imgNode->first()->attr('src') ?? '';
                            if ($src && !str_starts_with($src, 'http')) {
                                $src = self::BASE_URL . $src;
                            }
                            $image = $src;
                        }

                        $item = [
                            'sku' => $sku,
                            'nombre' => $name,
                            'marca' => $this->detectBrand($name),
                            'categoria' => $cfg['map'],
                            'descripcion' => '',
                            'imagen' => $image,
                            'precio_compra' => null,
                            'stock' => '',
                            'badge' => $cfg['badge'],
                        ];

                        $result = $this->saveProduct($item, $dryRun, $key);
                        if ($result === 'imported') $imported++;
                        if ($result === 'updated') $updated++;
                        if ($result === 'error') $errors++;
                        $pageCount++;
                    });

                    if ($pageCount === 0) break;
                    $page++;
                    usleep(300000);
                } catch (\Exception $e) {
                    Log::error("SEGO scraping error en {$key}: {$e->getMessage()}");
                    $errors++;
                    break;
                }
            }
        }

        return compact('imported', 'updated', 'errors');
    }

    private function saveProduct(array $item, bool $dryRun, string $catKey = ''): string
    {
        $sku = $item['sku'] ?? '';
        $name = $item['nombre'] ?? '';

        $data = [
            'sku' => $sku,
            'codigo_sego' => $sku,
            'name' => $name,
            'category' => $item['categoria'] ?? 'Accesorios',
            'brand' => $item['marca'] ?? $this->detectBrand($name),
            'description' => $item['descripcion'] ?? '',
            'specs' => $sku ? "SKU: {$sku}" : '',
            'stock' => $item['stock'] ?? '',
            'price' => 0,
            'purchase_price' => isset($item['precio_compra']) ? (float) $item['precio_compra'] : null,
            'sale_price' => isset($item['precio_compra']) ? self::calcularPrecioVenta((float) $item['precio_compra']) : null,
            'image' => !empty($item['imagen']) ? $item['imagen'] : $this->getPlaceholder($item['categoria'] ?? 'Accesorios'),
            'badge' => $item['badge'] ?? null,
            'source' => 'sego',
            'proveedor' => 'SEGO',
            'is_featured' => false,
            'sort_order' => 0,
        ];

        if ($dryRun) {
            return 'imported';
        }

        try {
            $existing = null;

            if ($sku) {
                $existing = Product::where('sku', $sku)->first();
            }

            if (!$existing) {
                $existing = Product::where('name', $name)->first();
            }

            if ($existing) {
                $existing->update($data);
                return 'updated';
            }

            Product::create($data);
            return 'imported';
        } catch (\Exception $e) {
            Log::error("SEGO: error guardando '{$name}': {$e->getMessage()}");
            return 'error';
        }
    }

    private function getPlaceholder(string $category): string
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
        return $map[$category] ?? 'images/placeholders/accesorios.svg';
    }

    private function detectBrand(string $name): string
    {
        $brands = [
            'HIKVISION', 'DAHUA', 'HONEYWELL', 'BOSCH', 'SAMSUNG', 'PANASONIC',
            'TP-LINK', 'D-LINK', 'UBIQUITI', 'GRANDSTREAM', 'PELCO', 'AXIS',
            'VIVOTEK', 'AVIGILON', 'SIEMENS', 'SCHNEIDER', 'LEGRAND', 'ZKTECO',
            'RISCO', 'PARADOX', 'DSC', 'ALEPH', 'URMET', 'COMMAX', 'FERMAX',
            'SANTEC', 'ACTI', 'MOBOTIX', 'EATON', 'APC', 'CYBERPOWER',
            'TRIUNFADOR', 'FORZA', 'TITAN', 'INTEL', 'AMD', 'KINGSTON',
            'WD', 'SEAGATE', 'LENOVO', 'DELL', 'HP', 'ASUS', 'ACER', 'MSI',
            'EPSON', 'CANON', 'BROTHER', 'SONY', 'LG', 'JBL', 'MARSHALL',
        ];
        $upper = strtoupper($name);
        foreach ($brands as $b) {
            if (str_contains($upper, strtoupper($b))) return ucwords(strtolower($b));
        }
        return 'Generico';
    }
}
