<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Services\DeltronService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeltronSync extends Command
{
    protected $signature = 'deltron:sync
        {--limit=500 : Maximo de productos a importar}
        {--query= : Termino de busqueda especifico}
        {--csv= : Ruta a archivo CSV para importar}
        {--dry-run : Simular sin guardar}';

    protected $description = 'Sincroniza productos desde Deltron (web o CSV)';

    public function handle(DeltronService $deltron): int
    {
        $csv = $this->option('csv');

        if ($csv) {
            return $this->importFromCsv($csv);
        }

        $limit = (int) $this->option('limit');
        $query = $this->option('query');
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('Modo DRY-RUN: no se guardaran productos');
        }

        $this->info('Sincronizando productos desde Deltron...');

        $result = $deltron->sync($limit, $query, $dryRun);

        $this->newLine();
        $this->info('Resultados:');
        $this->table(
            ['Metrica', 'Valor'],
            [
                ['Importados (nuevos)', $result['imported']],
                ['Actualizados', $result['updated']],
                ['Errores', $result['errors']],
                ['Total en DB', $result['total']],
            ]
        );

        return self::SUCCESS;
    }

    private function importFromCsv(string $path): int
    {
        if (!file_exists($path)) {
            $this->error("Archivo no encontrado: {$path}");
            return self::FAILURE;
        }

        $this->info("Importando desde CSV: {$path}");
        $imported = 0;
        $updated = 0;
        $errors = 0;

        $handle = fopen($path, 'r');
        $headers = fgetcsv($handle);

        $headerMap = array_flip(array_map('strtolower', $headers));

        $expected = ['codigo', 'nombre', 'marca', 'categoria', 'descripcion', 'precio', 'stock', 'imagen'];
        $missing = array_diff($expected, array_keys($headerMap));
        if (!empty($missing)) {
            $this->warn('Faltan columnas: ' . implode(', ', $missing));
            $this->warn('Columnas detectadas: ' . implode(', ', $headers));
        }

        $line = 1;
        while (($row = fgetcsv($handle)) !== false) {
            $line++;
            $data = array_combine($headers, $row);

            try {
                $codigo = trim($data['CODIGO'] ?? $data['codigo'] ?? '');
                $nombre = trim($data['NOMBRE'] ?? $data['nombre'] ?? '');

                if (empty($nombre) && empty($codigo)) {
                    continue;
                }

                $productData = [
                    'code' => $codigo,
                    'name' => $nombre,
                    'brand' => trim($data['MARCA'] ?? $data['marca'] ?? ''),
                    'category' => trim($data['CATEGORIA'] ?? $data['categoria'] ?? 'General'),
                    'description' => trim($data['DESCRIPCION'] ?? $data['descripcion'] ?? ''),
                    'specs' => trim($data['ESPECIFICACIONES'] ?? $data['especificaciones'] ?? $data['specs'] ?? ''),
                    'stock' => trim($data['STOCK'] ?? $data['stock'] ?? ''),
                    'price' => (float) ($data['PRECIO'] ?? $data['precio'] ?? 0),
                    'purchase_price' => (float) ($data['PRECIO_COMPRA'] ?? $data['precio_compra'] ?? 0),
                    'sale_price' => (float) ($data['PRECIO_VENTA'] ?? $data['precio_venta'] ?? 0),
                    'image' => trim($data['IMAGEN'] ?? $data['imagen'] ?? ''),
                    'badge' => trim($data['BADGE'] ?? $data['etiqueta'] ?? ''),
                    'proveedor' => 'DELTRON',
                    'source' => 'deltron',
                    'estado' => 'activo',
                ];

                if (empty($productData['sale_price']) && $productData['purchase_price'] > 0) {
                    $productData['sale_price'] = DeltronService::calcularPrecioVenta($productData['purchase_price']);
                }

                $existing = null;
                if ($codigo) {
                    $existing = Product::where('code', $codigo)->first();
                }
                if (!$existing) {
                    $existing = Product::where('name', $nombre)->first();
                }

                if ($existing) {
                    $existing->update($productData);
                    $updated++;
                } else {
                    Product::create($productData);
                    $imported++;
                }
            } catch (\Exception $e) {
                $errors++;
                Log::error("CSV import error linea {$line}: {$e->getMessage()}");
            }
        }

        fclose($handle);

        $this->table(
            ['Metrica', 'Valor'],
            [
                ['Importados', $imported],
                ['Actualizados', $updated],
                ['Errores', $errors],
            ]
        );

        return self::SUCCESS;
    }
}
