<?php

namespace App\Console\Commands;

use App\Services\DeltronImageService;
use Illuminate\Console\Command;

class DeltronImportImages extends Command
{
    protected $signature = 'deltron:import-images
        {--force : Re-descargar imagenes existentes}
        {--product= : ID de producto especifico}';

    protected $description = 'Descarga localmente las imagenes de productos Deltron';

    public function handle(DeltronImageService $service): int
    {
        $productId = $this->option('product');

        if ($productId) {
            $product = \App\Models\Product::find($productId);
            if (!$product) {
                $this->error("Producto {$productId} no encontrado");
                return self::FAILURE;
            }
            $this->info("Descargando imagen para: {$product->name}");
            $result = $service->download($product);
            $this->line("Resultado: {$result}");
            return self::SUCCESS;
        }

        $this->info('Iniciando descarga masiva de imagenes Deltron...');
        $start = now();

        $result = $service->downloadAll(50, function ($product, $status) {
            $this->output->write('.');
        });

        $elapsed = now()->diffInSeconds($start);

        $this->newLine(2);
        $this->table(
            ['Metrica', 'Valor'],
            [
                ['Descargadas', $result['downloaded']],
                ['Fallidas', $result['failed']],
                ['Omitidas', $result['skipped']],
                ['Tiempo', "{$elapsed}s"],
            ]
        );

        return self::SUCCESS;
    }
}
