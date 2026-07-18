<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SegoController extends Controller
{
    private const CATEGORIES = [
        'cctv' => 'cctv-108',
        'camaras' => 'cctv-108',
        'alarmas' => 'alarmas-contra-robo-113',
        'networking' => 'networking-103',
        'acceso' => 'control-acceso-y-asistencia-120',
        'almacenamiento' => 'almacenamiento-142',
        'videoporteros' => 'cctv-videoporteros-e-intercomuni-122',
        'fuentes' => 'fuentes-transf-ups-etc-153',
        'ofertas' => 'ofertas-244',
    ];

    public function productos()
    {
        $cat = request('cat');
        $q = request('q');

        $cacheKey = 'sego_productos_' . md5($cat . '_' . $q);

        $products = Cache::remember($cacheKey, 600, function () use ($cat, $q) {
            if ($cat && isset(self::CATEGORIES[$cat])) {
                $url = 'https://www.sego.com.pe/shop/category/' . self::CATEGORIES[$cat];
            } elseif ($q) {
                $url = 'https://www.sego.com.pe/shop?search=' . urlencode($q);
            } else {
                $url = 'https://www.sego.com.pe/shop';
            }

            $html = Http::timeout(10)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Laravel)'])
                ->get($url)
                ->body();

            return $this->parseProducts($html);
        });

        return response()->json($products);
    }

    public function parseProducts($html): array
    {
        $products = [];
        $dom = new \DOMDocument();
        @$dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);

        $xpath = new \DOMXPath($dom);

        $items = $xpath->query("//div[contains(@class, 'tp-product-item')]");

        foreach ($items as $item) {
            if (count($products) >= 8) break;

            $templateId = $item->getAttribute('data-product-template-id');

            $nameNode = $xpath->query(".//a[@itemprop='name']", $item)->item(0);
            $name = $nameNode ? trim($nameNode->getAttribute('title') ?: $nameNode->textContent) : '';

            $imgNode = $xpath->query(".//img[contains(@class, 'tp-product-image')]", $item)->item(0);
            $imgSrc = $imgNode ? trim($imgNode->getAttribute('src') ?: '') : '';

            if ($name) {
                $products[] = [
                    'id' => $templateId,
                    'name' => $name,
                    'image' => $imgSrc ?: ('https://www.sego.com.pe/web/image/product.template/' . $templateId . '/image_512'),
                    'url' => 'https://www.sego.com.pe/shop/product/' . $templateId,
                ];
            }
        }

        return $products;
    }
}
