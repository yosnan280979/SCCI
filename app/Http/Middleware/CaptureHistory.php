<?php

namespace App\Http\Middleware;

use App\Models\RegistroHistorial;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Guarda el valor anterior de cada edición individual para poder deshacerla. */
class CaptureHistory
{
    private const MAP = [
        'contratos' => ['Contratos', 'Id Ctto'],
        'proveedores' => ['Nomenclador Proveedores', 'Id Proveedor'],
        'nomencladores.clientes' => ['Nomenclador Clientes', 'Id Cliente'],
        'nomencladores.paises' => ['Nomenclador Paises', 'Id País'],
        'nomencladores.tipo-producto' => ['Nomenclador Tipos Productos', 'Id Tipo Producto'],
        'nomencladores.tipo-producto-general' => ['Tipo Producto General', 'IdTipoprodg'],
        'nomencladores.areas' => ['Nomenclador Areas', 'Id Area'],
        'nomencladores.bancos' => ['Nomenclador de Bancos', 'Id Banco'],
        'nomencladores.capacities' => ['Nomenclador Capacidades', 'Id Capacidad'],
        'nomencladores.classifications' => ['Nomenclador Clasificacion', 'Id Clasificacion'],
        'nomencladores.currencies' => ['Nomenclador Monedas', 'Id Moneda'],
        'nomencladores.destinations' => ['Nomenclador Destinos', 'Id Destino'],
        'nomencladores.ministries' => ['Nomenclador de Ministerios', 'Id Ministerio'],
        'nomencladores.specialists' => ['Nomenclador Especialistas', 'Id especialista'],
        'nomencladores.tipo-proveedor' => ['Nomenclador Tipo Proveedor', 'Id Tipo Prov'],
        'logistica.bl' => ['aduana_bills_of_lading', 'id'],
        'logistica.contenedores' => ['aduana_contenedores', 'id'],
        'solicitudes' => ['Solicitudes', 'Id Solicitud'],
        'clientes-estatales' => ['clientes_estatales', 'id'],
        'clientes-fgne' => ['clientes_fgne', 'id'],
        'ditec' => ['DITEC', 'Id Ditec'],
        'pagos' => ['Pagos por el Cliente', 'Id'],
        'nomencladores.importing-companies' => ['Nomenclador de Empresas Importadoras', 'Id Emp Imp'],
        'nomencladores.operation-types' => ['Nomenclador Tipo Operacion', 'Id Tipo Operacion'],
        'nomencladores.documents' => ['Nomenclador Documentos', 'Id Documento'],
        'nomencladores.balance-centers' => ['Nomenclador Centros Balance', 'Id Centro Balance'],
    ];

    public function handle(Request $request, Closure $next)
    {
        // Los formularios HTML envían POST con _method=PUT/PATCH.
        $metodo = strtoupper((string) ($request->input('_method') ?: $request->method()));
        if (!in_array($metodo, ['PUT', 'PATCH'], true)) return $next($request);
        $nombre = (string) ($request->route()?->getName() ?? '');

        $cfg = null;
        foreach (self::MAP as $prefijo => $valor) {
            if ($nombre === $prefijo . '.update' || $nombre === $prefijo) { $cfg = $valor; break; }
        }
        if (!$cfg) return $next($request);
        [$tabla, $pk] = $cfg;

        $id = null;
        foreach (['id', 'bl', 'contenedore'] as $param) {
            $v = $request->route($param);
            if ($v !== null && $v !== '') { $id = $v; break; }
        }
        if ($id === null) return $next($request);

        try {
            $fila = DB::table($tabla)->where($pk, $id)->first();
            if ($fila) {
                RegistroHistorial::create([
                    'tabla' => $tabla, 'registro_id' => (int) $id,
                    'usuario' => auth()->user()->Usuario ?? 'sistema',
                    'accion' => mb_substr('edicion_individual:' . $nombre, 0, 40),
                    'antes' => json_encode($fila, JSON_INVALID_UTF8_SUBSTITUTE | JSON_UNESCAPED_UNICODE),
                    'despues' => null,
                ]);
            }
        } catch (\Throwable $e) {
            // El historial es complementario; no bloquea la edición.
        }
        return $next($request);
    }
}
