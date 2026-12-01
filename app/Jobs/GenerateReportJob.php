<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class GenerateReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $usuario, public string $correo) {}

    public function handle(): void
    {
        $lineas = [
            'SCCI · Reporte automático',
            'Generado: ' . now()->format('d/m/Y H:i'),
            '',
            'Solicitudes: ' . DB::table('Solicitudes')->count(),
            'Contratos: ' . DB::table('Contratos')->count(),
            'B/L: ' . DB::table('aduana_bills_of_lading')->whereNull('deleted_at')->count(),
            'Contenedores: ' . DB::table('aduana_contenedores')->whereNull('deleted_at')->count(),
        ];
        $nombre = 'reporte_' . now()->format('Ymd_His') . '.txt';
        Storage::disk('local')->put('reportes/' . $nombre, implode("\n", $lineas));
        \App\Jobs\SendMailJob::dispatch($this->correo, 'SCCI · Reporte automático', implode("\n", $lineas));
    }
}
