<?php

namespace App\Services;

use App\Models\Product;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\DomCrawler\Crawler;

class DeltronService
{
    private Client $http;

    private const BASE_URL = 'https://www1.deltron.com.pe';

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
        // Additional terms for low-coverage categories
        'hp', 'dell', 'lenovo', 'samsung', 'brother', 'epson', 'canon', 'logitech',
        'aser', 'kingston', 'sandisk', 'seagate', 'western digital', 'wd',
        'duracell', 'generico', 'portatil', 'inalambrico', 'bluetooth',
        'escritorio normal', 'silla oficina', 'silla escritorio', 'mueble',
        'extension', 'multicontacto', 'voltaje', 'corriente',
        'cable hdmi', 'cable vga', 'cable usb', 'cable red', 'cable audio',
        'adaptador corriente', 'cargador', 'bateria',
        'diseno grafico', 'diseno web', 'grafico', 'ilustracion',
        'estudio', 'educacion', 'aprendizaje', 'cursos',
        'hogar', 'oficina en casa', 'teleworking', 'teletrabajo',
        'ventilador laptop', 'base laptop', 'soporte laptop', 'stand',
        'mousepad', 'alfombrilla', 'protector pantalla',
        'limpieza', 'aire comprimido', 'paño',
        'organizador', 'caja', 'estuche', 'maleta',
        'disco externo', 'flash', 'pendrive', 'memoria usb',
        'juego', 'gaming', 'gamer', 'mecanico',
        'inalambrico', 'recargable', 'pila', 'cargador bateria',
        'cctv', 'camara seguridad', 'dvr', 'nvr', 'sensor',
        'alarma', 'detector', 'cerca electrico',
    ];

    public function __construct()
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
    }

    public static function calcularPrecioVenta(float $purchasePrice): float
    {
        return round((($purchasePrice * 1.18) * 3.7) * 1.35, 2);
    }

    public function sync(int $limit = 500, ?string $customQuery = null, bool $dryRun = false): array
    {
        $imported = 0;
        $updated = 0;
        $errors = 0;

        $queries = $customQuery ? [$customQuery] : self::SEARCH_TERMS;

        foreach ($queries as $q) {
            if ($imported >= $limit) break;

            $result = $this->searchAndImport($q, $limit - $imported, $dryRun);
            $imported += $result['imported'];
            $updated += $result['updated'];
            $errors += $result['errors'];

            usleep(300000);
        }

        return [
            'imported' => $imported,
            'updated' => $updated,
            'errors' => $errors,
            'total' => Product::count(),
        ];
    }

    private function searchAndImport(string $query, int $limit, bool $dryRun): array
    {
        $imported = 0;
        $updated = 0;
        $errors = 0;
        $seen = [];
        $page = 1;

        while ($imported < $limit) {
            $url = self::SEARCH_URL . '?q=' . urlencode($query) . ($page > 1 ? "&page={$page}" : '');

            try {
                $response = $this->http->get($url);
                $html = (string) $response->getBody();
            } catch (GuzzleException $e) {
                if ($page === 1) {
                    try {
                        $url = self::SEARCH_URL . '?q=' . urlencode($query);
                        $response = $this->http->get($url);
                        $html = (string) $response->getBody();
                    } catch (GuzzleException $e2) {
                        break;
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

            $pageCount = 0;
            $items->each(function (Crawler $node) use (&$imported, &$updated, &$errors, &$seen, $limit, $dryRun, &$pageCount) {
                if ($imported >= $limit) return;

                $nameNode = $node->filter('.product-title a');
                if ($nameNode->count() === 0) return;
                $name = trim($nameNode->first()->text());
                if (empty($name) || isset($seen[$name])) return;
                $seen[$name] = true;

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

                $brand = '';
                $brandNode = $node->filter('.product-brand');
                if ($brandNode->count() > 0) {
                    $brand = trim($brandNode->first()->text());
                }
                if (empty($brand)) {
                    $brand = $this->detectBrand($name);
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
                        $src = self::BASE_URL . $src;
                    }
                    $image = ($src !== '#' && !str_contains($src, 'blanco.jpg')) ? $src : '';
                }

                $data = [
                    'code' => $code,
                    'part_number' => $partNumber,
                    'name' => $name,
                    'brand' => $brand,
                    'stock' => $stock,
                    'image' => $image ?: 'images/placeholders/componentes.svg',
                    'source' => 'deltron',
                    'price' => 0,
                    'purchase_price' => null,
                    'sale_price' => null,
                ];

                $mapped = $this->mapProductData($data);

                if ($dryRun) {
                    $imported++;
                    $pageCount++;
                    return;
                }

                try {
                    $existing = Product::where('name', $mapped['name'])->first();

                    if ($existing) {
                        $existing->update($mapped);
                        $updated++;
                    } else {
                        Product::create($mapped);
                        $imported++;
                    }
                    $pageCount++;
                } catch (\Exception $e) {
                    $errors++;
                    Log::warning("DeltronSync: error guardando '{$mapped['name']}': {$e->getMessage()}");
                }
            });

            if ($pageCount === 0) break;

            $nextPages = $crawler->filter('.btn-page-number');
            $maxPage = 1;
            $nextPages->each(function (Crawler $btn) use (&$maxPage) {
                $p = (int) ($btn->attr('data-page') ?? 1);
                if ($p > $maxPage) $maxPage = $p;
            });

            if ($page > $maxPage) break;
            $page++;
            usleep(200000);
        }

        return [
            'imported' => $imported,
            'updated' => $updated,
            'errors' => $errors,
        ];
    }

    private function mapProductData(array $data): array
    {
        $specs = '';
        if ($data['code']) {
            $specs = "Codigo: {$data['code']}";
        }
        if ($data['part_number']) {
            $specs .= ($specs ? ' | ' : '') . "Part Number: {$data['part_number']}";
        }

        $nameUpper = strtoupper($data['name']);
        $category = 'Accesorios';
        $badge = null;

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
        }

        return [
            'code' => $data['code'],
            'part_number' => $data['part_number'],
            'name' => $data['name'],
            'category' => $category,
            'brand' => $data['brand'],
            'description' => '',
            'specs' => $specs,
            'stock' => $data['stock'],
            'price' => $data['price'] ?? 0,
            'purchase_price' => $data['purchase_price'],
            'sale_price' => $data['sale_price'],
            'image' => $data['image'] ?: 'images/placeholders/componentes.svg',
            'badge' => $badge,
            'is_featured' => false,
            'sort_order' => 0,
            'source' => 'deltron',
            'proveedor' => 'DELTRON',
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
