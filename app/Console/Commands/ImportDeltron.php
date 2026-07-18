<?php

namespace App\Console\Commands;

use App\Models\Product;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Console\Command;
use Symfony\Component\DomCrawler\Crawler;

class ImportDeltron extends Command
{
    protected $signature = 'import:deltron
        {--query= : Termino de busqueda especifico}
        {--limit=500}
        {--per-page=24}
        {--dry-run : Mostrar productos sin guardar}';

    protected $description = 'Importa todos los productos desde Deltron (deltron.com.pe)';

    private Client $http;

    private const SEARCH_URL = 'https://www1.deltron.com.pe/modulos/productos/items/buscadorWeb.php';

    private const SEARCH_TERMS = [
        'laptop', 'notebook', 'computadora', 'desktop', 'pc',
        'monitor', 'pantalla',
        'impresora', 'multifuncional',
        'teclado', 'keyboard', 'mouse', 'raton',
        'audifonos', 'headset', 'parlante', 'speaker',
        'webcam', 'camara',
        'disco duro', 'hdd', 'ssd', 'memoria',
        'procesador', 'cpu', 'intel', 'amd', 'ryzen', 'core',
        'motherboard', 'mother', 'placa', 'tarjeta madre',
        'ram', 'ddr4', 'ddr5',
        'tarjeta video', 'grafica', 'rtx', 'gtx', 'rx',
        'fuente', 'power supply', 'psu',
        'case', 'gabinete', 'cooler', 'ventilador',
        'router', 'access point', 'switch', 'red',
        'tablet', 'ipad',
        'servidor', 'workstation',
        'ups', 'estabilizador', 'regleta',
        'cable', 'adaptador', 'hub', 'usb',
        'mochila', 'maletin', 'funda',
        'silla', 'escritorio',
        'software', 'licencia', 'office', 'windows',
        'tinta', 'toner', 'cartucho', 'papel',
        'proyector', 'escaner', 'scanner',
    ];

    public function handle(): int
    {
        $this->http = new Client([
            'timeout' => 30,
            'verify' => false,
            'cookies' => true,
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language' => 'es-PE,es;q=0.9,en;q=0.8',
            ],
        ]);

        $customQuery = $this->option('query');
        $limit = (int) $this->option('limit');
        $perPage = (int) $this->option('per-page');
        $dryRun = (bool) $this->option('dry-run');
        $imported = 0;

        $queries = $customQuery ? [$customQuery] : self::SEARCH_TERMS;

        foreach ($queries as $q) {
            if ($imported >= $limit) break;

            $this->info("Buscando: \"{$q}\"...");
            $count = $this->searchAndImport($q, $limit - $imported, $perPage, $dryRun);
            $imported += $count;

            if ($count > 0) {
                $this->info("  +{$count} productos de \"{$q}\"");
            } else {
                $this->warn("  Sin resultados para \"{$q}\"");
            }

            usleep(300000);
        }

        $total = Product::count();
        $this->newLine();
        $this->info("Importacion completada. Total en DB: {$total} productos.");

        return self::SUCCESS;
    }

    private function searchAndImport(string $query, int $limit, int $perPage, bool $dryRun): int
    {
        $imported = 0;
        $seen = [];
        $page = 1;

        while ($imported < $limit) {
            $url = self::SEARCH_URL . '?q=' . urlencode($query) . ($page > 1 ? "&page={$page}" : '');

            try {
                $response = $this->http->get($url);
                $html = (string) $response->getBody();
            } catch (GuzzleException $e) {
                if ($page === 1) {
                    // Try without page param on first attempt
                    try {
                        $url = self::SEARCH_URL . '?q=' . urlencode($query);
                        $response = $this->http->get($url);
                        $html = (string) $response->getBody();
                    } catch (GuzzleException $e2) {
                        return $imported;
                    }
                } else {
                    break;
                }
            }

            $crawler = new Crawler($html);
            $items = $crawler->filter('div.product-item');

            if ($items->count() === 0) {
                break;
            }

            $items->each(function (Crawler $node) use (&$imported, &$seen, $limit, $dryRun, $query) {
                if ($imported >= $limit) return;

                $nameNode = $node->filter('.product-title a');
                if ($nameNode->count() === 0) return;
                $name = trim($nameNode->first()->text());
                if (empty($name) || isset($seen[$name])) return;
                $seen[$name] = true;

                $brand = '';
                $brandNode = $node->filter('.product-brand');
                if ($brandNode->count() > 0) {
                    $brand = trim($brandNode->first()->text());
                }

                $code = '';
                $codeNode = $node->filter('.chip-primary');
                if ($codeNode->count() > 0) {
                    $code = trim($codeNode->first()->text());
                }

                $partNumber = '';
                $partNode = $node->filter('.chip-secondary');
                if ($partNode->count() > 0) {
                    $partNumber = trim(str_replace('Part Number:', '', $partNode->first()->text()));
                }

                $stock = '';
                $stockNode = $node->filter('.chip-stock');
                if ($stockNode->count() > 0) {
                    $stock = trim($stockNode->first()->text());
                }

                $image = '';
                $imgNode = $node->filter('.product-media img');
                if ($imgNode->count() > 0) {
                    $src = $imgNode->first()->attr('src') ?? '';
                    if ($src && $src !== '#' && !str_starts_with($src, 'http')) {
                        $src = 'https://www1.deltron.com.pe' . $src;
                    }
                    $image = ($src !== '#' && !str_contains($src, 'blanco.jpg')) ? $src : '';
                }

                $data = [
                    'name' => $name,
                    'brand' => $brand ?: $this->detectBrand($name),
                    'code' => $code,
                    'part_number' => $partNumber,
                    'stock' => $stock,
                    'image' => $image,
                ];

                $mapped = $this->map($data);

                if ($dryRun) {
                    $this->line("  [{$query}] {$mapped['name']} ({$mapped['brand']})");
                    $imported++;
                    return;
                }

                try {
                    Product::updateOrCreate(['name' => $mapped['name']], $mapped);
                    $imported++;
                    if ($imported % 10 === 0) {
                        $this->line("  ... {$imported} productos importados");
                    }
                } catch (\Exception $e) {
                    $this->warn("  Error guardando '{$mapped['name']}': {$e->getMessage()}");
                }
            });

            // Check if there's a next page
            $nextPages = $crawler->filter('.btn-page-number');
            $maxPage = 1;
            $nextPages->each(function (Crawler $btn) use (&$maxPage) {
                $p = (int) ($btn->attr('data-page') ?? 1);
                if ($p > $maxPage) $maxPage = $p;
            });

            if ($page >= $maxPage) break;
            $page++;
            usleep(200000);
        }

        return $imported;
    }

    private function map(array $data): array
    {
        $specs = $data['code'] ? "Codigo: {$data['code']}" : '';
        if ($data['part_number']) {
            $specs .= ($specs ? ' | ' : '') . "Part Number: {$data['part_number']}";
        }

        $nameUpper = strtoupper($data['name']);

        if (preg_match('/\b(NB\s|NOTEBOOK|LAPTOP|PORTATIL)\b/i', $nameUpper)) {
            $category = 'Para estudiar';
            $badge = 'ESTUDIANTE';
        } elseif (preg_match('/\b(PC\s|DESKTOP|COMPUTADORA|ALL-IN-ONE|WORKSTATION|SERVIDOR|PRO\s)\b/i', $nameUpper)) {
            $category = 'Para oficina';
            $badge = 'OFICINA';
        } elseif (preg_match('/\bMON(ITOR)?\s|TELEVISOR|TV\s/i', $nameUpper)) {
            $category = 'Entretenimiento';
            $badge = 'ENTRETENIMIENTO';
        } elseif (preg_match('/\bIMPRESORA|MULTIFUNCIONAL|MULTIFUN|PRINTER|IMPRESION\b/i', $nameUpper)) {
            $category = 'Impresoras y accesorios';
            $badge = 'IMPRESORAS';
        } elseif (preg_match('/\bCAMARA|CCTV|SEGURIDAD|WEBCAM\b/i', $nameUpper)) {
            $category = 'Seguridad';
            $badge = 'SEGURIDAD';
        } elseif (preg_match('/\b(SSD|HDD|DISCO|MEMORIA|RAM|DDR[45])\b/i', $nameUpper)) {
            $category = 'Componentes';
            $badge = 'COMPONENTES';
        } elseif (preg_match('/\b(PROCESADOR|CPU|INTEL\s|AMD\s|RYZEN|CORE\s)\b/i', $nameUpper)) {
            $category = 'Componentes';
            $badge = 'COMPONENTES';
        } elseif (preg_match('/\b(MOTHER|PLACA|MB\s)\b/i', $nameUpper)) {
            $category = 'Componentes';
            $badge = 'COMPONENTES';
        } elseif (preg_match('/\bTARJETA\s(VIDEO|GRAFICA)|RTX\s|GTX\s|RX\s/i', $nameUpper)) {
            $category = 'Zona gamer';
            $badge = 'GAMER';
        } elseif (preg_match('/\b(FUENTE|PSU|POWER\sSUPPLY|CASE|GABINETE)\b/i', $nameUpper)) {
            $category = 'Componentes';
            $badge = 'COMPONENTES';
        } elseif (preg_match('/\bMOUSE|TECLADO|AUDIFONOS|HEADSET|PARLANTE|SPEAKER\b/i', $nameUpper)) {
            $category = 'Accesorios';
            $badge = 'ACCESORIOS';
        } elseif (preg_match('/\bTINTA|TONER|CARTUCHO|PAPEL\b/i', $nameUpper)) {
            $category = 'Impresoras y accesorios';
            $badge = 'IMPRESORAS';
        } elseif (preg_match('/\bROUTER|SWITCH|ACCESS\sPOINT|RED|WIFI|CABLE\b/i', $nameUpper)) {
            $category = 'Redes';
            $badge = 'REDES';
        } elseif (preg_match('/\bMONITOR|PANTALLA\b/i', $nameUpper)) {
            $category = 'Entretenimiento';
            $badge = 'ENTRETENIMIENTO';
        } elseif (preg_match('/\bUPS|ESTABILIZADOR|REGLETA\b/i', $nameUpper)) {
            $category = 'Proteccion';
            $badge = 'PROTECCION';
        } elseif (preg_match('/\bTABLET|IPAD\b/i', $nameUpper)) {
            $category = 'Entretenimiento';
            $badge = 'ENTRETENIMIENTO';
        } elseif (preg_match('/\bPROYECTOR|ESCANER|SCANNER\b/i', $nameUpper)) {
            $category = 'Impresoras y accesorios';
            $badge = 'IMPRESORAS';
        } elseif (preg_match('/\bMOCHILA|MALETIN|FUNDA|SILLA\b/i', $nameUpper)) {
            $category = 'Accesorios';
            $badge = 'ACCESORIOS';
        } elseif (preg_match('/\bGAMER|GAMING\b/i', $nameUpper)) {
            $category = 'Zona gamer';
            $badge = 'GAMER';
        } else {
            $category = 'Accesorios';
            $badge = null;
        }

        return [
            'name' => $data['name'],
            'category' => $category,
            'brand' => $data['brand'],
            'description' => '',
            'specs' => $specs,
            'price' => 0,
            'image' => $data['image'] ?: 'images/tienda.jpg',
            'badge' => $badge,
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }

    private function detectBrand(string $name): string
    {
        $brands = [
            'HP', 'LENOVO', 'DELL', 'ASUS', 'ACER', 'SAMSUNG', 'APPLE', 'MSI',
            'TOSHIBA', 'GIGABYTE', 'INTEL', 'AMD', 'KINGSTON', 'WD', 'SEAGATE',
            'CRUCIAL', 'SANDISK', 'LOGITECH', 'MICROSOFT', 'EPSON', 'CANON',
            'BROTHER', 'PANASONIC', 'TP-LINK', 'D-LINK', 'CISCO', 'HIKVISION',
            'DAHUA', 'THERMALTAKE', 'COOLER MASTER', 'CORSAIR', 'EVGA', 'ZOTAC',
            'PNY', 'ADATA', 'NVIDIA', 'RAZER', 'REDRAGON', 'NOGA', 'ADVANCE',
            'VIEWSONIC', 'BENQ', 'LG', 'PHILIPS', 'SONY', 'JBL', 'MARSHALL',
            'LINKPAL', 'TEROS', 'HIKSEMI', 'TEAMGROUP', 'LANDByte',
        ];
        $upper = strtoupper($name);
        foreach ($brands as $b) {
            if (str_contains($upper, strtoupper($b))) {
                return $b;
            }
        }
        return 'Generico';
    }
}
