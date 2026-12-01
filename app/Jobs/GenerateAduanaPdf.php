<?php

namespace App\Jobs;

use App\Models\AduanaContenedor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateAduanaPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public string $modulo, public string $titulo, public ?string $selected = null) {}

    public function handle(): void
    {
        $q = AduanaContenedor::query();
        if ($this->selected) {
            $q->whereIn('id', array_filter(explode(',', $this->selected)));
        }
        $items = $q->limit(500)->get();
        $html = view('logistica.extras.reportes-generales-pdf', compact('items'))->render();
        $name = 'exports/' . $this->modulo . '_' . now()->format('Ymd_His') . '.pdf';
        Storage::disk('public')->put($name, Pdf::loadHTML($html)->setPaper('A4', 'landscape')->output());
    }
}
