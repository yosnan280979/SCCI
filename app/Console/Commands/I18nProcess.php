<?php

namespace App\Console\Commands;

use App\Services\TranslationService;
use Illuminate\Console\Command;

class I18nProcess extends Command
{
    protected $signature = 'scci:i18n-process';
    protected $description = 'Traduce automáticamente los textos nuevos capturados en las vistas';

    public function handle(): int
    {
        $archivo = storage_path('app/ai/i18n_pending.json');
        $pendientes = is_file($archivo) ? (json_decode((string) file_get_contents($archivo), true) ?: []) : [];
        if (!$pendientes) {
            $this->info('Sin textos pendientes.');
            return self::SUCCESS;
        }
        $textos = array_values($pendientes);
        foreach (array_chunk($textos, 15) as $grupo) {
            TranslationService::translateMany($grupo);
        }
        file_put_contents($archivo, '[]');
        $this->info('Traducidos automáticamente: ' . count($textos));
        return self::SUCCESS;
    }
}
