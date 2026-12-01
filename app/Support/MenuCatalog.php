<?php

namespace App\Support;

class MenuCatalog
{
    /** Grupos y submenús del sistema. La clave se usa en user_menu_permissions. */
    public const GROUPS = [
        'dashboard' => ['label' => 'Dashboard', 'subs' => []],
        'intelligence' => ['label' => 'Inteligencia Comercial', 'subs' => []],
        'solicitudes' => ['label' => 'Solicitudes', 'subs' => [
            'solicitudes.lista' => 'Lista de Solicitudes',
            'solicitudes.descripcion' => 'Descripción Solicitudes',
            'solicitudes.asignaciones' => 'Asignaciones por Solicitud',
            'solicitudes.proveedores' => 'Proveedores por Solicitud',
            'solicitudes.clasificaciones' => 'Clasificaciones',
            'solicitudes.tipos_operacion' => 'Tipos de Operación',
            'solicitudes.fuentes' => 'Fuentes Financiamiento',
            'solicitudes.creditos' => 'Líneas de Crédito',
        ]],
        'salir_mercado' => ['label' => 'Salir al Mercado', 'subs' => []],
        'contratos' => ['label' => 'Contratos', 'subs' => [
            'contratos.lista' => 'Lista de Contratos',
            'contratos.descripcion' => 'Descripción Contratos',
            'contratos.suministro' => 'Contratos Suministro',
            'contratos.soe' => 'Datos SOE',
            'contratos.cc' => 'Datos CC',
            'contratos.ctto_suministro' => 'Datos Ctto Suministro',
            'contratos.cvi' => 'CVI vs Ctto Sum',
            'contratos.solicitud' => 'Solicitud-Contrato',
            'contratos.tipo_cubano' => 'Tipos Contrato Cubano',
            'contratos.momento_soe' => 'Momentos SOE',
            'contratos.momento_cc' => 'Momentos CC',
        ]],
        'asignaciones' => ['label' => 'Asignaciones', 'subs' => []],
        'logistica' => ['label' => 'Logística / Aduana', 'subs' => [
            'logistica.dashboard' => 'Dashboard Aduana',
            'logistica.contenedores' => 'Contenedores',
            'logistica.bl' => 'Bills of Lading',
            'logistica.navieras' => 'Navieras',
            'logistica.puertos' => 'Puertos de Carga',
            'logistica.reportes_generales' => 'Reportes Generales',
            'logistica.calendario' => 'Calendario de Arribos',
            'logistica.parte_diario' => 'Parte Diario',
            'logistica.reportes_csv' => 'Reportes CSV',
            'logistica.documentos' => 'Documentos',
        ]],
        'clientes_proveedores' => ['label' => 'Clientes y Proveedores', 'subs' => [
            'proveedores.lista' => 'Lista Proveedores',
            'proveedores.bancos' => 'Datos Bancarios',
            'proveedores.extranjero' => 'Personal Extranjero',
            'proveedores.cubano' => 'Personal Cubano',
            'proveedores.marcas' => 'Marcas',
            'proveedores.estatales' => 'Clientes Estatales',
            'proveedores.fgne' => 'Clientes FGNE',
            'proveedores.importadoras' => 'Empresas Importadoras',
            'proveedores.documentos' => 'Documentos Proveedores',
            'proveedores.ditec' => 'Proveedor vs DITEC',
            'proveedores.tipo_producto' => 'Tipo Producto vs Proveedor',
            'proveedores.paises' => 'Países vs Proveedores',
            'proveedores.tipos' => 'Tipos de Proveedor',
            'proveedores.paises_cat' => 'Países',
            'proveedores.bancos_cat' => 'Bancos',
            'proveedores.monedas' => 'Monedas',
            'proveedores.documentos_cat' => 'Documentos',
        ]],
        'ditec' => ['label' => 'DITEC', 'subs' => []],
        'finanzas' => ['label' => 'Finanzas', 'subs' => [
            'finanzas.pagos' => 'Pagos Cliente',
            'finanzas.balance' => 'Centros de Balance',
            'finanzas.capacidades' => 'Capacidades',
        ]],
        'operaciones' => ['label' => 'Operaciones', 'subs' => [
            'operaciones.lista' => 'Operaciones',
            'operaciones.tipo_general' => 'Tipos Producto General',
            'operaciones.tipo_producto' => 'Tipos de Producto',
            'operaciones.tipo_respuesta' => 'Tipos de Respuesta',
            'operaciones.actualizar' => 'Tipos Actualización',
        ]],
        'organizacion' => ['label' => 'Organización', 'subs' => [
            'organizacion.clientes' => 'Clientes',
            'organizacion.especialistas' => 'Especialistas',
            'organizacion.user_types' => 'Tipos de Usuario',
            'organizacion.osde' => 'OSDEs',
            'organizacion.areas' => 'Áreas',
            'organizacion.ministries' => 'Ministerios',
            'organizacion.destinations' => 'Destinos',
        ]],
        'usuarios' => ['label' => 'Usuarios', 'subs' => []],
        'auditoria' => ['label' => 'Auditoría', 'subs' => []],
        'documentos' => ['label' => 'Documentos', 'subs' => []],
        'vencimientos' => ['label' => 'Vencimientos', 'subs' => []],
        'manual' => ['label' => 'Manual', 'subs' => []],
        'profile' => ['label' => 'Mi Perfil', 'subs' => []],
    ];

    public static function allKeys(): array
    {
        $keys = [];
        foreach (self::GROUPS as $group => $data) {
            $keys[$group] = $data['label'];
            foreach ($data['subs'] as $key => $label) $keys[$key] = $label;
        }
        return $keys;
    }
}
