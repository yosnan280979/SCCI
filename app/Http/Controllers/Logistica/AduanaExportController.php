<?php

namespace App\Http\Controllers\Logistica;

use App\Exports\AduanaGenericExport;
use App\Http\Controllers\Controller;
use App\Models\AduanaBillOfLading;
use App\Models\AduanaContenedor;
use App\Models\AduanaCsvAlerta;
use App\Models\AduanaCsvReport;
use App\Models\AduanaDocumento;
use App\Models\AduanaNaviera;
use App\Models\AduanaPuertoCarga;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AduanaExportController extends Controller
{
    private const MODULES = [
        'contenedores'      => [AduanaContenedor::class, 'Contenedores'],
        'bl'                => [AduanaBillOfLading::class, 'Bills of Lading'],
        'navieras'          => [AduanaNaviera::class, 'Navieras'],
        'puertos'           => [AduanaPuertoCarga::class, 'Puertos de Carga'],
        'alertas'           => [AduanaCsvAlerta::class, 'Alertas CSV'],
        'documentos'        => [AduanaDocumento::class, 'Documentos'],
        'reportes'          => [AduanaCsvReport::class, 'Reportes CSV'],
        'calendario'        => [AduanaContenedor::class, 'Calendario de Arribos'],
        'parte-diario'      => [AduanaContenedor::class, 'Parte Diario'],
        'reportes-generales'=> [AduanaContenedor::class, 'Reportes Generales'],
    ];

    public function export(Request $request, string $modulo, string $tipo)
    {
        abort_unless(isset(self::MODULES[$modulo]), 404);
        abort_unless(in_array($tipo, ['excel', 'pdf', 'print'], true), 404);

        [$class, $title] = self::MODULES[$modulo];
        $model = new $class();
        $table = $model->getTable();
        $cols = array_map(fn($c) => $c->Field, DB::select("SHOW COLUMNS FROM `$table`"));

        $q = $class::query();
        if ($request->filled('selected')) {
            $ids = array_filter(explode(',', $request->selected));
            if ($ids) $q->whereIn('id', $ids);
        } elseif ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $stringCols = [];
            foreach ($cols as $c) {
                $type = DB::selectOne(
                    'SELECT COLUMN_TYPE as Type FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?',
                    [$table, $c]
                )?->Type ?? '';
                if (preg_match('/varchar|text|char/i', (string) $type)) $stringCols[] = $c;
            }
            $q->where(function ($x) use ($stringCols, $term) {
                foreach ($stringCols as $c) $x->orWhere($c, 'like', $term);
            });
        }

        $rows = $q->limit($tipo === 'excel' ? 5000 : 200)->get();
        $data = $rows->map(fn($r) => array_map(fn($c) => is_object($r->{$c}) ? (string) $r->{$c} : $r->{$c}, $cols))->toArray();

        if ($tipo === 'excel') {
            return Excel::download(new AduanaGenericExport($data, $cols), $modulo . '_' . now()->format('Y-m-d') . '.xlsx');
        }

        $html = view('logistica.extras.export-table', [
            'title' => $title, 'cols' => $cols, 'data' => $data,
        ])->render();
        if ($tipo === 'print') return $html;

        $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');
        return $pdf->download($modulo . '_' . now()->format('Y-m-d') . '.pdf');
    }
}
