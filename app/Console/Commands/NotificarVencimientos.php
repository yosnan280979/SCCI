<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RecipientService;
use Illuminate\Support\Facades\DB;

class NotificarVencimientos extends Command
{
    protected $signature = 'scci:notificar-vencimientos';
    protected $description = 'Envia un correo con los vencimientos de CC proximos';

    public function handle(): int
    {
        $rows = DB::select("SELECT `Proveedor`, `Vigencia CC` FROM `Nomenclador Proveedores` WHERE `Vigencia CC` IS NOT NULL AND `Vigencia CC` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY `Vigencia CC` LIMIT 50");
        if (!$rows) {
            $this->info('Sin vencimientos en los próximos 30 días.');
            return self::SUCCESS;
        }
        $lineas = [];
        foreach ($rows as $r) {
            $lineas[] = '• ' . $r->Proveedor . ' — ' . (string) $r->{'Vigencia CC'};
        }
        $cuerpo = "SCCI · Vencimientos de CC en los próximos 30 días:\n\n" . implode("\n", $lineas);

        $porter = app(RecipientService::class);
        $res = $porter->queue(
            $porter->admins(),
            'SCCI - Vencimientos de CC próximos',
            $cuerpo
        );
        $this->info('Vencimientos: ' . count($rows) . ' · correos enviados: ' . count($res['enviados'])
            . (count($res['fallidos']) ? ' · fallidos: ' . count($res['fallidos']) : ''));
        return self::SUCCESS;
    }
}
