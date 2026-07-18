<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class DeltronImageService
{
    public function downloadAll(int $chunkSize = 50, ?callable $onProgress = null): array
    {
        $downloaded = 0;
        $failed = 0;
        $skipped = 0;

        Product::where('proveedor', 'DELTRON')
            ->where('image', 'like', 'http%')
            ->chunk($chunkSize, function ($products) use (&$downloaded, &$failed, &$skipped, $onProgress) {
                foreach ($products as $product) {
                    $result = $this->download($product);
                    match ($result) {
                        'downloaded' => $downloaded++,
                        'failed' => $failed++,
                        default => $skipped++,
                    };
                    if ($onProgress) $onProgress($product, $result);
                }
            });

        return compact('downloaded', 'failed', 'skipped');
    }

    public function download(Product $product): string
    {
        $url = $product->image;

        if (!$url || !str_starts_with($url, 'http')) {
            return 'skipped';
        }

        $ext = $this->getExtension($url);
        $filename = $product->id . '.' . $ext;
        $path = 'productos/' . $filename;

        if (Storage::disk('public')->exists($path)) {
            $product->imagen_local = 'storage/' . $path;
            $product->save();
            return 'already_exists';
        }

        try {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Referer' => 'https://www1.deltron.com.pe/',
            ])
                ->withoutVerifying()
                ->timeout(15)
                ->get($url);

            if (!$response->successful()) {
                Log::warning("DeltronImage: HTTP {$response->status()} para producto {$product->id}");
                return 'failed';
            }

            $contentType = $response->header('Content-Type');
            $body = $response->body();

            if (empty($body) || strlen($body) < 100) {
                Log::warning("DeltronImage: respuesta vacia o muy pequena para {$product->id}");
                return 'failed';
            }

            Storage::disk('public')->put($path, $body);

            $product->imagen_local = 'storage/' . $path;
            $product->image = 'storage/' . $path;
            $product->save();

            usleep(200000);
            return 'downloaded';
        } catch (\Exception $e) {
            Log::error("DeltronImage: error descargando {$url}: {$e->getMessage()}");
            return 'failed';
        }
    }

    private function getExtension(string $url): string
    {
        $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
        return in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])
            ? strtolower($ext)
            : 'jpg';
    }
}
