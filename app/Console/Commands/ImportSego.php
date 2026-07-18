<?php

namespace App\Console\Commands;

use App\Models\Product;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Symfony\Component\DomCrawler\Crawler;

class ImportSego extends Command
{
    protected $signature = 'import:sego
        {--category= : cctv, alarmas, almacenamiento, acceso, networking, ups, radios, videoporteros}
        {--limit=200}
        {--dry-run : Mostrar productos sin guardar}';

    protected $description = 'Importa todos los productos desde SEGO (sego.com.pe)';

    private Client $http;

    private const BASE = 'https://www.sego.com.pe';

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

    public function handle(): int
    {
        $this->http = new Client([
            'timeout' => 30,
            'verify' => false,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'es-PE,es;q=0.9,en;q=0.8',
            ],
        ]);

        $catFilter = $this->option('category');
        $limit = (int) $this->option('limit');
        $dryRun = (bool) $this->option('dry-run');
        $totalImported = 0;

        foreach (self::CATEGORIES as $key => $cfg) {
            if ($catFilter && $key !== $catFilter) continue;

            $remaining = $limit - $totalImported;
            if ($remaining <= 0) break;

            $this->info("Procesando categoria: {$key}...");
            $count = $this->scrapeCategory($key, $cfg, $remaining, $dryRun);
            $totalImported += $count;

            if ($count > 0) {
                $this->info("  +{$count} productos de {$key}");
            } else {
                $this->warn("  Sin productos en {$key}");
            }
        }

        $total = Product::count();
        $this->newLine();
        $this->info("Importacion completada. Total en DB: {$total} productos.");

        return self::SUCCESS;
    }

    private function scrapeCategory(string $catKey, array $cfg, int $limit, bool $dryRun): int
    {
        $imported = 0;
        $seen = [];
        $page = 1;

        while ($imported < $limit) {
            $url = self::BASE . "/shop/category/{$cfg['slug']}?page={$page}";

            try {
                $response = $this->http->get($url);
                $html = (string) $response->getBody();
            } catch (GuzzleException $e) {
                if ($page === 1) {
                    $this->warn("  Error HTTP: {$e->getMessage()}");
                }
                break;
            }

            $crawler = new Crawler($html);
            $items = $crawler->filter('div.tp-product-item.tp-product-item-grid-1');

            if ($items->count() === 0) {
                break;
            }

            $pageCount = 0;
            $items->each(function (Crawler $node) use (&$imported, &$seen, $limit, $dryRun, $catKey, $cfg, &$pageCount) {
                if ($imported >= $limit) return;

                $titleNode = $node->filter('h6.tp-product-title a');
                if ($titleNode->count() === 0) return;
                $name = trim($titleNode->first()->text());
                if (empty($name) || isset($seen[$name])) return;
                $seen[$name] = true;

                // SKU
                $sku = '';
                $skuP = $node->filter('p:has(strong)');
                if ($skuP->count() > 0) {
                    $skuText = trim($skuP->first()->text());
                    $sku = trim(str_replace('SKU:', '', $skuText));
                }

                // Imagen
                $image = '';
                $imgNode = $node->filter('img.tp-product-image');
                if ($imgNode->count() > 0) {
                    $src = $imgNode->first()->attr('src') ?? '';
                    if ($src && !str_starts_with($src, 'http')) {
                        $src = self::BASE . $src;
                    }
                    $image = $src;
                }

                $mapped = [
                    'name' => $name,
                    'category' => $cfg['map'],
                    'brand' => $this->detectBrand($name),
                    'description' => '',
                    'specs' => $sku ? "SKU: {$sku}" : '',
                    'price' => 0,
                    'image' => $image ?: 'images/tienda.jpg',
                    'badge' => $cfg['badge'],
                    'is_featured' => false,
                    'sort_order' => 0,
                ];

                if ($dryRun) {
                    $this->line("  [{$catKey}] {$name}");
                    $imported++;
                    $pageCount++;
                    return;
                }

                try {
                    Product::updateOrCreate(['name' => $mapped['name']], $mapped);
                    $imported++;
                    $pageCount++;
                    if ($imported % 20 === 0) {
                        $this->line("  ... {$imported} productos importados");
                    }
                } catch (\Exception $e) {
                    $this->warn("  Error: {$e->getMessage()}");
                }
            });

            if ($pageCount === 0) break;
            $page++;
            usleep(300000);
        }

        return $imported;
    }

    private function detectBrand(string $name): string
    {
        $brands = ['HIKVISION','DAHUA','HONEYWELL','BOSCH','SAMSUNG','PANASONIC',
            'TP-LINK','D-LINK','UBIQUITI','GRANDSTREAM','PELCO','AXIS',
            'VIVOTEK','AVIGILON','SIEMENS','SCHNEIDER','LEGRAND','ZKTECO',
            'RISCO','PARADOX','DSC','ALEPH','URMET','COMMAX','FERMAX',
            'SANTEC','ACTI','MOBOTIX','EATON','APC','CYBERPOWER','TRIUNFADOR',
            'FORZA','TITAN','INTEL','AMD','KINGSTON','WD','SEAGATE',
            'LENOVO','DELL','HP','ASUS','ACER','MSI','EPSON','CANON',
            'BROTHER','SONY','LG','SAMSUNG','PANASONIC','JBL','BOSCH',
            'HONEYWELL','SIEMENS','SCHNEIDER'];
        $upper = strtoupper($name);
        foreach ($brands as $b) {
            if (str_contains($upper, strtoupper($b))) return ucwords(strtolower($b));
        }
        return 'Generico';
    }
}
