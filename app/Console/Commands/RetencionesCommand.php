<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RetencionesCommand extends Command
{
    protected $signature = 'scci:retenciones';
    protected $description = 'Aplica las retenciones del gestor documental y deja auditoría';

    public function handle(): int
    {
        $docs = DB::table('gestor_documentos')->whereNotNull('retencion_hasta')
            ->where('retencion_hasta', '<', now()->toDateString())->get();
        $n = 0;
        foreach ($docs as $d) {
            if ($d->archivo) {
                try { \Illuminate\Support\Facades\Storage::disk('public')->delete($d->archivo); } catch (\Throwable $e) {}
            }
            DB::table('retenciones_log')->insert([
                'documento_id' => $d->id, 'titulo' => $d->titulo,
                'usuario' => 'sistema', 'eliminado_en' => now(),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('gestor_documentos')->where('id', $d->id)->delete();
            $n++;
        }
        $this->info("Documentos eliminados por retención: $n");
        return self::SUCCESS;
    }
}
