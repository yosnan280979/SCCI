<?php

namespace App\Jobs;

use App\Services\OcrService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OcrProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $resultadoId, public string $archivo, public ?string $usuario = null) {}

    public function handle(OcrService $ocr): void
    {
        try {
            $full = Storage::disk('local')->path($this->archivo);
            $result = $ocr->extract($full);
            DB::table('ocr_resultados')->where('id', $this->resultadoId)->update([
                'resultado' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                'estado' => 'listo', 'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            DB::table('ocr_resultados')->where('id', $this->resultadoId)->update([
                'resultado' => json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE),
                'estado' => 'error', 'updated_at' => now(),
            ]);
        }
    }
}
