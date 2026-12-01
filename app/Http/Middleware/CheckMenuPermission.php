<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckMenuPermission
{
    private const PREFIXES = [
        'solicitudes' => 'solicitudes', 'descripcion-solicitud' => 'solicitudes',
        'asigporsolic' => 'solicitudes', 'solicitudes-proveedores' => 'solicitudes',
        'proveedor-salir-mercado' => 'salir_mercado', 'contratos' => 'contratos',
        'descripcion-contrato' => 'contratos', 'contratos-suministro' => 'contratos',
        'datos-soe' => 'contratos', 'datos-cc' => 'contratos',
        'datos-ctto-suministro' => 'contratos', 'ctto-cvi-ctto-sum' => 'contratos',
        'sol-ctto' => 'contratos', 'asignaciones' => 'asignaciones',
        'logistica' => 'logistica', 'proveedores' => 'clientes_proveedores',
        'datos-bancos-proveedores' => 'clientes_proveedores',
        'datos-personal-extranjero' => 'clientes_proveedores',
        'datos-personal-cubano' => 'clientes_proveedores',
        'proveedor-marcas' => 'clientes_proveedores',
        'clientes-estatales' => 'clientes_proveedores', 'clientes-fgne' => 'clientes_proveedores',
        'proveedor-emp-imp' => 'clientes_proveedores', 'documentos-proveedor' => 'clientes_proveedores',
        'proveedor-ditec' => 'clientes_proveedores', 'tipo-producto-proveedor' => 'clientes_proveedores',
        'paises-proveedor' => 'clientes_proveedores', 'ditec' => 'ditec',
        'pagos' => 'finanzas', 'operaciones' => 'operaciones',
        'usuarios' => 'usuarios', 'auditoria' => 'auditoria',
        'documentos' => 'documentos', 'vencimientos' => 'vencimientos',
        'intelligence' => 'intelligence', 'dashboard' => 'dashboard',
    ];

    public function handle(Request $request, Closure $next)
    {
        $name = $request->route()?->getName() ?? '';
        $first = explode('.', $name)[0];
        if (isset(self::PREFIXES[$first]) && !menuGroupAllowed(self::PREFIXES[$first])) {
            abort(403, 'No tiene permiso para acceder a este módulo.');
        }
        return $next($request);
    }
}
