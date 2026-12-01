<?php

namespace App\Http\Middleware;

use App\Support\AduanaCatalog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validación obligatoria en los formularios que alimentan los módulos de IA.
 * Evita duplicados, nombres incompletos, fechas incoherentes y vigencias vencidas.
 */
class ValidateAiData
{
    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH'], true)) {
            return $next($request);
        }
        $nombre = (string) ($request->route()?->getName() ?? '');
        $cfg = $this->config($nombre);
        if (!$cfg) {
            return $next($request);
        }

        $reglas = $cfg['reglas'];
        $mensajes = $cfg['mensajes'] ?? [];

        // Unicidad normalizada (sin acentos, mayúsculas ni puntuación).
        foreach ($cfg['unicos'] ?? [] as $unico) {
            [$campo, $tabla, $columna, $idColumna] = $unico;
            $reglas[$campo][] = function ($attr, $value, $fail) use ($tabla, $columna, $idColumna, $request) {
                $valor = AduanaCatalog::norm($value);
                if ($valor === '') return;
                $id = $this->routeId($request);
                $q = DB::table($tabla);
                if ($id !== null && $idColumna) $q->where($idColumna, '!=', $id);
                foreach ($q->pluck($columna) as $existente) {
                    if (AduanaCatalog::norm($existente) === $valor) {
                        $fail('Ya existe un registro con ese nombre/enumeración. Usa el existente para evitar duplicados detectados por la IA.');
                        return;
                    }
                }
            };
        }

        $validator = Validator::make($request->all(), $reglas, $mensajes);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        return $next($request);
    }

    private function routeId(Request $request)
    {
        foreach (['id', 'bl', 'contenedore', 'naviera', 'puerto'] as $param) {
            $valor = $request->route($param);
            if ($valor !== null && $valor !== '') return $valor;
        }
        return null;
    }

    private function config(string $nombre): ?array
    {
        $comunNombre = [
            'mensajes' => [
                'required' => 'El campo :attribute es obligatorio para que la IA pueda analizar el dato.',
                'after_or_equal' => 'La fecha :attribute no puede ser anterior a la fecha indicada.',
                'after_or_equal:today' => 'La fecha :attribute no puede estar vencida.',
                'in' => 'El valor de :attribute no es válido.',
                'exists' => 'El :attribute seleccionado no existe.',
            ],
        ];

        $catalogoCliente = array_merge($comunNombre, [
            'reglas' => ['Cliente' => ['required', 'string', 'max:255']],
            'unicos' => [['Cliente', 'Nomenclador Clientes', 'Cliente', 'Id Cliente']],
        ]);
        $catalogoPais = array_merge($comunNombre, [
            'reglas' => ['País' => ['required', 'string', 'max:50']],
            'unicos' => [['País', 'Nomenclador Paises', 'País', 'Id País']],
        ]);
        $catalogoTipoProducto = array_merge($comunNombre, [
            'reglas' => ['Tipo Producto' => ['required', 'string', 'max:255']],
            'unicos' => [['Tipo Producto', 'Nomenclador Tipos Productos', 'Tipo Producto', 'Id Tipo Producto']],
        ]);
        $catalogoTipoGeneral = array_merge($comunNombre, [
            'reglas' => ['Tipo Prod general' => ['required', 'string', 'max:50']],
            'unicos' => [['Tipo Prod general', 'Tipo Producto General', 'Tipo Prod general', 'IdTipoprodg']],
        ]);

        $mapa = [
            'logistica.contenedores.store' => array_merge($comunNombre, [
                'reglas' => [
                    'numero' => ['required', 'string', 'max:255'],
                    'estado' => ['required', 'in:EN_TRANSITO,DESCARGADO,HABILITADO,EXTRAIDO,DEVUELTO,EN_AFORO,RETENIDO'],
                    'fecha_arribo' => ['nullable', 'date'],
                    'fecha_entrega_cliente' => ['nullable', 'date', 'after_or_equal:fecha_arribo'],
                    'fecha_extraccion' => ['nullable', 'date', 'after_or_equal:fecha_arribo'],
                    'fecha_devolucion_vacio' => ['nullable', 'date', 'after_or_equal:fecha_extraccion'],
                ],
                'unicos' => [['numero', 'aduana_contenedores', 'numero', 'id']],
            ]),
            'logistica.contenedores.update' => null,
            'logistica.navieras.store' => array_merge($comunNombre, [
                'reglas' => ['nombre' => ['required', 'string', 'max:255']],
                'unicos' => [['nombre', 'aduana_navieras', 'nombre', 'id']],
            ]),
            'logistica.navieras.update' => array_merge($comunNombre, [
                'reglas' => ['nombre' => ['required', 'string', 'max:255']],
                'unicos' => [['nombre', 'aduana_navieras', 'nombre', 'id']],
            ]),
            'logistica.puertos.store' => array_merge($comunNombre, [
                'reglas' => ['nombre' => ['required', 'string', 'max:255']],
                'unicos' => [['nombre', 'aduana_puertos_carga', 'nombre', 'id']],
            ]),
            'logistica.puertos.update' => array_merge($comunNombre, [
                'reglas' => ['nombre' => ['required', 'string', 'max:255']],
                'unicos' => [['nombre', 'aduana_puertos_carga', 'nombre', 'id']],
            ]),
            'nomencladores.clientes.store' => $catalogoCliente,
            'nomencladores.clientes.update' => $catalogoCliente,
            'proveedores.store' => array_merge($comunNombre, [
                'reglas' => [
                    'proveedor' => ['required', 'string', 'max:255'],
                    'fecha_cc' => ['nullable', 'date', 'after_or_equal:today'],
                ],
                'unicos' => [['proveedor', 'Nomenclador Proveedores', 'Proveedor', 'Id Proveedor']],
            ]),
            'proveedores.update' => array_merge($comunNombre, [
                'reglas' => [
                    'proveedor' => ['required', 'string', 'max:255'],
                    'fecha_cc' => ['nullable', 'date', 'after_or_equal:today'],
                ],
                'unicos' => [['proveedor', 'Nomenclador Proveedores', 'Proveedor', 'Id Proveedor']],
            ]),
            'nomencladores.paises.store' => $catalogoPais,
            'nomencladores.paises.update' => $catalogoPais,
            'nomencladores.tipo-producto.store' => $catalogoTipoProducto,
            'nomencladores.tipo-producto.update' => $catalogoTipoProducto,
            'nomencladores.tipo-producto-general.store' => $catalogoTipoGeneral,
            'nomencladores.tipo-producto-general.update' => $catalogoTipoGeneral,
            'contratos.store' => array_merge($comunNombre, [
                'reglas' => [
                    'No Ctto' => ['required', 'string', 'max:255'],
                    'Id Proveedor' => ['required', 'integer'],
                    'Valor Ctto Mon Prov' => ['nullable', 'numeric', 'min:0'],
                    'Valor Ctto CUC' => ['nullable', 'numeric', 'min:0'],
                ],
                'unicos' => [['No Ctto', 'Contratos', 'No Ctto', 'Id Ctto']],
            ]),
            'contratos.update' => array_merge($comunNombre, [
                'reglas' => [
                    'No Ctto' => ['required', 'string', 'max:255'],
                    'Id Proveedor' => ['required', 'integer'],
                    'Valor Ctto Mon Prov' => ['nullable', 'numeric', 'min:0'],
                    'Valor Ctto CUC' => ['nullable', 'numeric', 'min:0'],
                ],
                'unicos' => [['No Ctto', 'Contratos', 'No Ctto', 'Id Ctto']],
            ]),
        ];

        // Catálogos simples: nombre obligatorio y sin duplicados normalizados.
        foreach ([
            'nomencladores.areas'         => ['Area', 'Nomenclador Areas', 'Area', 'Id Area'],
            'nomencladores.bancos'        => ['Banco', 'Nomenclador de Bancos', 'Banco', 'Id Banco'],
            'nomencladores.capacities'    => ['Capacidad', 'Nomenclador Capacidades', 'Capacidad', 'Id Capacidad'],
            'nomencladores.classifications'=> ['Clasificacion', 'Nomenclador Clasificacion', 'Clasificacion', 'Id Clasificacion'],
            'nomencladores.currencies'    => ['Moneda', 'Nomenclador Monedas', 'Moneda', 'Id Moneda'],
            'nomencladores.destinations'  => ['destino', 'Nomenclador Destinos', 'Destino', 'Id Destino'],
            'nomencladores.ministries'    => ['Ministerio', 'Nomenclador de Ministerios', 'Ministerio', 'Id Ministerio'],
            'nomencladores.specialists'   => ['Especialista', 'Nomenclador Especialistas', 'Especialista', 'Id especialista'],
            'nomencladores.tipo-proveedor'=> ['Tipo Proveedor', 'Nomenclador Tipo Proveedor', 'Tipo Proveedor', 'Id Tipo Prov'],
            'nomencladores.importing-companies' => ['Empresa Importadora', 'Nomenclador de Empresas Importadoras', 'Empresa Importadora', 'Id Emp Imp'],
            'nomencladores.operation-types'    => ['Tipo Operacion', 'Nomenclador Tipo Operacion', 'Tipo Operacion', 'Id Tipo Operacion'],
            'nomencladores.documents'          => ['Documento', 'Nomenclador Documentos', 'Documento', 'Id Documento'],
            'nomencladores.balance-centers'    => ['Centro Balance', 'Nomenclador Centros Balance', 'Centro Balance', 'Id Centro Balance'],
            'clientes-estatales'               => ['nombre_empresa', 'clientes_estatales', 'nombre_empresa', 'id'],
            'clientes-fgne'                    => ['nombre', 'clientes_fgne', 'nombre', 'id'],
            'ditec'                            => ['No DITEC', 'DITEC', 'No DITEC', 'Id Ditec'],
            'pagos'                            => ['No_Elemento_Pago', 'Pagos por el Cliente', 'No_Elemento_Pago', 'Id'],
        ] as $prefijo => $cfg) {
            $regla = array_merge($comunNombre, [
                'reglas' => [$cfg[0] => ['required', 'string', 'max:255']],
                'unicos' => [[$cfg[0], $cfg[1], $cfg[2], $cfg[3]]],
            ]);
            $mapa[$prefijo . '.store'] = $regla;
            $mapa[$prefijo . '.update'] = $regla;
        }

        if (isset($mapa['logistica.contenedores.update'])) {
            $mapa['logistica.contenedores.update'] = $mapa['logistica.contenedores.store'];
        }
        return $mapa[$nombre] ?? null;
    }
}
