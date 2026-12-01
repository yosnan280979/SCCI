<?php

namespace App\Http\Controllers\Logistica;

use App\Exports\AduanaReporteExport;
use App\Http\Controllers\Controller;
use App\Models\AduanaBillOfLading;
use App\Models\AduanaContenedor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AduanaReportesController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'Contenedores'   => AduanaContenedor::count(),
            'En tránsito'    => AduanaContenedor::where('estado', 'EN_TRANSITO')->count(),
            'Descargados'    => AduanaContenedor::where('estado', 'DESCARGADO')->count(),
            'Habilitados'    => AduanaContenedor::where('estado', 'HABILITADO')->count(),
            'B/L totales'    => AduanaBillOfLading::count(),
            'B/L pendientes' => AduanaBillOfLading::whereNull('fecha_extraccion')->count(),
            'Canal rojo'     => AduanaContenedor::where('canal_aduana', 'ROJO')->count(),
            'Arribos mes'    => AduanaContenedor::whereMonth('fecha_arribo', now()->month)
                ->whereYear('fecha_arribo', now()->year)->count(),
        ];
        $porEstado = AduanaContenedor::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')->pluck('total', 'estado')->toArray();
        $arribos = AduanaContenedor::whereNotNull('fecha_arribo')
            ->where('fecha_arribo', '>=', now()->subMonths(12))
            ->select(DB::raw("DATE_FORMAT(fecha_arribo, '%Y-%m') as mes"), DB::raw('count(*) as total'))
            ->groupBy('mes')->orderBy('mes')->pluck('total', 'mes')->toArray();
        return view('logistica.extras.dashboard', compact('stats', 'porEstado', 'arribos'));
    }

    private function query(Request $request)
    {
        $q = AduanaContenedor::with(['billOfLading.cliente', 'billOfLading.proveedor'])
            ->whereNotNull('fecha_arribo');
        if ($request->filled('mes')) $q->whereMonth('fecha_arribo', (int) $request->mes);
        if ($request->filled('anio')) $q->whereYear('fecha_arribo', (int) $request->anio);
        if ($request->filled('estado')) $q->where('estado', $request->estado);
        if ($request->filled('especialista')) {
            $q->whereHas('billOfLading', fn($b) => $b->where('especialista', $request->especialista));
        }
        if ($request->filled('programa')) {
            $q->whereHas('billOfLading', fn($b) => $b->where('programa', $request->programa));
        }
        return $q;
    }

    public function reportesGenerales(Request $request)
    {
        $contenedores = $this->query($request)->orderBy('fecha_arribo', 'desc')->paginate(20)->withQueryString();
        $stats = [
            'total'       => AduanaContenedor::whereNotNull('fecha_arribo')->count(),
            'en_aduana'   => AduanaContenedor::whereIn('estado', ['DESCARGADO', 'HABILITADO', 'EN_AFORO'])->count(),
            'canal_rojo'  => AduanaContenedor::where('canal_aduana', 'ROJO')->count(),
            'valor_total' => AduanaBillOfLading::sum('valor_factura') ?? 0,
        ];
        $porEstado = AduanaContenedor::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')->pluck('total', 'estado')->toArray();
        $estados = array_keys($porEstado);
        $especialistas = AduanaBillOfLading::whereNotNull('especialista')->distinct()->orderBy('especialista')->pluck('especialista')->toArray();
        $programas = AduanaBillOfLading::whereNotNull('programa')->distinct()->orderBy('programa')->pluck('programa')->toArray();
        return view('logistica.extras.reportes-generales', compact('contenedores', 'stats', 'estados', 'especialistas', 'programas'));
    }

    public function exportarExcel(Request $request)
    {
        $items = $this->query($request)->orderBy('fecha_arribo', 'desc')->limit(5000)->get()
            ->map(fn($c) => [
                'Contenedor' => $c->numero, 'Tipo' => $c->tipo,
                'B/L' => $c->billOfLading?->numero, 'Cliente' => $c->billOfLading?->cliente?->nombre,
                'Proveedor' => $c->billOfLading?->proveedor?->nombre, 'Estado' => $c->estado,
                'Canal' => $c->canal_aduana, 'Arribo' => optional($c->fecha_arribo)->format('d/m/Y'),
                'Extracción' => optional($c->fecha_extraccion)->format('d/m/Y'),
                'Especialista' => $c->billOfLading?->especialista, 'Programa' => $c->billOfLading?->programa,
                'Valor factura' => $c->billOfLading?->valor_factura, 'Moneda' => $c->billOfLading?->moneda,
            ])->toArray();
        return Excel::download(new AduanaReporteExport($items), 'reporte_contenedores_' . now()->format('Y-m-d') . '.xlsx');
    }

    public function exportarPdf(Request $request)
    {
        $items = $this->query($request)->orderBy('fecha_arribo', 'desc')->limit(500)->get();
        $pdf = Pdf::loadView('logistica.extras.reportes-generales-pdf', compact('items'))->setPaper('A4', 'landscape');
        return $pdf->download('reporte_contenedores_' . now()->format('Y-m-d') . '.pdf');
    }
}
