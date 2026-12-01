<?php

namespace App\Http\Controllers;

use App\Models\AiAlerta;
use App\Services\AnomalyService;
use App\Services\AiScopeService;
use App\Support\AduanaCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AiAlertaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $q = AiAlerta::query();
        $modulos = AiScopeService::modulesFor(auth()->user());
        if (!AiScopeService::isAdmin(auth()->user()) && !in_array('*', $modulos, true)) {
            $q->whereIn('modulo', $modulos);
        }
        if ($request->filled('estado')) {
            $q->where('leida', $request->estado === 'abiertas' ? false : true);
        }
        if ($request->filled('severidad')) {
            $q->where('severidad', $request->severidad);
        }
        $alertas = $q->orderByDesc('id')->paginate(20)->withQueryString();

        $base = AiAlerta::query();
        if (!AiScopeService::isAdmin(auth()->user()) && !in_array('*', $modulos, true)) {
            $base->whereIn('modulo', $modulos);
        }
        $conteo = [
            'abiertas' => (clone $base)->abiertas()->count(),
            'altas' => (clone $base)->abiertas()->where('severidad', 'alta')->count(),
        ];

        // Panel inline de corrección (solo administrador o creador de la alerta).
        $arreglar = null;
        if ($request->filled('arreglar')) {
            $candidata = AiAlerta::find($request->integer('arreglar'));
            if ($candidata && $candidata->puedeArreglar(auth()->user())) {
                $arreglar = $candidata;
            }
        }
        $catalogos = $arreglar ? $this->catalogosParaCorreccion() : [];

        return view('ai.alertas', compact('alertas', 'conteo', 'arreglar', 'catalogos'));
    }

    public function analizar()
    {
        $r = app(AnomalyService::class)->analyze();
        return redirect()->route('ai.alertas.index')->with('success', "Análisis completado: {$r['creadas']} nuevas alertas, {$r['abiertas']} abiertas.");
    }

    public function marcar(AiAlerta $alerta)
    {
        $alerta->update(['leida' => true]);
        return back()->with('success', 'Alerta marcada como leída.');
    }

    public function destroy(AiAlerta $alerta)
    {
        $alerta->delete();
        return back()->with('success', 'Alerta eliminada.');
    }

    /** Aplica la corrección de la alerta sobre el registro origen. */
    public function aplicar(AiAlerta $alerta, Request $request)
    {
        if (!$alerta->puedeArreglar(auth()->user())) {
            abort(403, 'Solo el administrador o quien creó la alerta puede corregirla.');
        }

        $datos = (array) $alerta->datos;
        $usuario = auth()->user()->Usuario ?? 'sistema';
        $detalle = '';

        try {
            switch ($alerta->tipo) {
                case 'bl_incompleto':
                    $mapa = [
                        'cliente' => 'cliente_id', 'proveedor' => 'proveedor_id',
                        'pais_origen' => 'pais_origen', 'producto' => 'producto',
                    ];
                    $reglas = [];
                    foreach (($datos['faltan'] ?? []) as $campo) {
                        if (isset($mapa[$campo])) $reglas[$mapa[$campo]] = 'required';
                    }
                    if (!$reglas) $reglas['cliente_id'] = 'required';
                    $v = $request->validate($reglas);
                    DB::table('aduana_bills_of_lading')->where('id', $alerta->referencia_id)
                        ->update($v + ['updated_at' => now()]);
                    $detalle = 'Datos completados en el B/L #' . $alerta->referencia_id . '.';
                    break;

                case 'bl_fechas':
                    $v = $request->validate([
                        'fecha_embarque' => 'required|date',
                        'fecha_descarga' => 'required|date|after_or_equal:fecha_embarque',
                    ]);
                    DB::table('aduana_bills_of_lading')->where('id', $alerta->referencia_id)
                        ->update($v + ['updated_at' => now()]);
                    $detalle = 'Fechas corregidas en el B/L #' . $alerta->referencia_id . '.';
                    break;

                case 'bl_valor_atipico':
                    $v = $request->validate(['valor_factura' => 'required|numeric|min:0']);
                    DB::table('aduana_bills_of_lading')->where('id', $alerta->referencia_id)
                        ->update(['valor_factura' => $v['valor_factura'], 'updated_at' => now()]);
                    $detalle = 'Valor de factura actualizado en el B/L #' . $alerta->referencia_id . '.';
                    break;

                case 'contenedor_estancado':
                    $v = $request->validate([
                        'estado' => 'required|string|max:60',
                        'fecha_arribo' => 'nullable|date',
                    ]);
                    DB::table('aduana_contenedores')->where('id', $alerta->referencia_id)
                        ->update($v + ['updated_at' => now()]);
                    $detalle = 'Contenedor #' . $alerta->referencia_id . ' actualizado a estado ' . $v['estado'] . '.';
                    break;

                case 'vencimiento_cc':
                    $v = $request->validate(['vigencia' => 'required|date']);
                    DB::table('Nomenclador Proveedores')->where('Id Proveedor', $alerta->referencia_id)
                        ->update(['Vigencia CC' => $v['vigencia']]);
                    $detalle = 'Vigencia de CC actualizada para el proveedor ID ' . $alerta->referencia_id . '.';
                    break;

                case 'duplicado_cliente':
                case 'duplicado_proveedor':
                    $esCliente = $alerta->tipo === 'duplicado_cliente';
                    $tabla = $esCliente ? 'aduana_clientes' : 'aduana_proveedores';
                    $fk = $esCliente ? 'cliente_id' : 'proveedor_id';
                    $otroNombre = (string) ($datos['otro'] ?? '');
                    $otroId = null;
                    foreach (DB::table($tabla)->select('id', 'nombre')->where('id', '!=', $alerta->referencia_id)->get() as $fila) {
                        if (AduanaCatalog::norm($fila->nombre) === AduanaCatalog::norm($otroNombre)) {
                            $otroId = $fila->id;
                            break;
                        }
                    }
                    if (!$otroId) {
                        return back()->with('error', 'No se encontró el registro duplicado hermano; vuelve a analizar.');
                    }
                    $v = $request->validate(['accion' => 'required|in:conservar_este,conservar_otro']);
                    [$keep, $delete] = $v['accion'] === 'conservar_este'
                        ? [$alerta->referencia_id, $otroId]
                        : [$otroId, $alerta->referencia_id];
                    DB::transaction(function () use ($tabla, $fk, $keep, $delete) {
                        DB::table('aduana_bills_of_lading')->where($fk, $delete)->update([$fk => $keep]);
                        DB::table($tabla)->where('id', $delete)->delete();
                    });
                    $detalle = 'Duplicado fusionado: se conservó el ID ' . $keep . ' y se eliminó el ID ' . $delete . '.';
                    break;

                default:
                    $v = $request->validate(['resolucion' => 'required|string|min:5']);
                    $detalle = $v['resolucion'];
                    break;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->with('error', 'No se pudo corregir: ' . mb_substr($e->getMessage(), 0, 180));
        }

        $alerta->update([
            'resolucion' => $detalle,
            'resuelto_por' => $usuario,
            'resuelto_en' => now(),
            'leida' => true,
        ]);

        return redirect()->route('ai.alertas.index')->with('success', 'Alerta corregida correctamente.');
    }

    private function catalogosParaCorreccion(): array
    {
        return [
            'bl_clientes' => DB::table('aduana_clientes')->where('activo', 1)->orderBy('nombre')->pluck('nombre', 'id')->all(),
            'bl_proveedores' => DB::table('aduana_proveedores')->where('activo', 1)->orderBy('nombre')->pluck('nombre', 'id')->all(),
            'paises' => AduanaCatalog::paises(),
            'productos' => AduanaCatalog::productos(),
            'estados' => ['EN_TRANSITO', 'DESCARGADO', 'HABILITADO', 'EXTRAIDO', 'DEVUELTO', 'EN_AFORO', 'RETENIDO'],
        ];
    }
}
