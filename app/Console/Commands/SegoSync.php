<?php

namespace App\Console\Commands;

use App\Services\SegoService;
use Illuminate\Console\Command;

class SegoSync extends Command
{
    protected $signature = 'sego:sync
        {--limit=200 : Maximo de productos a importar}
        {--category= : Filtrar por categoria (cctv, alarmas, networking, etc)}
        {--dry-run : Simular sin guardar}';

    protected $description = 'Sincroniza productos desde SEGO';

    public function handle(SegoService $sego): int
    {
        $limit = (int) $this->option('limit');
        $category = $this->option('category');
        $dryRun = (bool) $this->option('dry-run');

        if ($dryRun) {
            $this->warn('Modo DRY-RUN: no se guardaran productos');
        }

        $this->info('Sincronizando productos desde SEGO...');

        $start = now();
        $result = $sego->sync($limit, $category, $dryRun);
        $elapsed = now()->diffInSeconds($start);

        $this->newLine();
        $this->info("Completado en {$elapsed}s");
        $this->table(
            ['Metrica', 'Valor'],
            [
                ['Importados (nuevos)', $result['imported']],
                ['Actualizados', $result['updated']],
                ['Errores', $result['errors']],
                ['Proveedor', 'SEGO'],
            ]
        );

        return self::SUCCESS;
    }
}
