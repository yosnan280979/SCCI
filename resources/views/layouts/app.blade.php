<!DOCTYPE html>
<html lang="es" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SCCI - Sistema de Control de Contratacion e Importaciones">
    <title>@yield('title', config('app.name', 'SCCI'))</title>

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('scci-theme');
                var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var mode = (saved === 'dark' || saved === 'light') ? saved : (sysDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', mode);
                document.documentElement.setAttribute('data-bs-theme', mode);
                document.documentElement.classList.toggle('dark', mode === 'dark');
            } catch (e) {}
        })();
        try {
            document.documentElement.classList.toggle('scci-large', localStorage.getItem('scci-large') === '1');
            document.documentElement.classList.toggle('scci-contrast', localStorage.getItem('scci-contrast') === '1');
        } catch (e) {}
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0E7490">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="SCCI">

    <link href="{{ asset('vendor/bootstrap/5.3.3/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/6.5.2/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/1.13.6/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/buttons/2.4.1/css/buttons.bootstrap5.min.css') }}">
    <link href="{{ asset('vendor/select2/4.1.0-rc.0/css/select2.min.css') }}" rel="stylesheet" />

    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">

    {{-- CHART.JS GLOBAL (Asegura que cargue antes de los scripts de las vistas) --}}
    <script src="{{ asset('vendor/chart.js/4.4.1/chart.umd.min.js') }}"></script>

    <style>
        #scci-welcome {
            position: fixed; inset: 0; z-index: 99999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            background-color: var(--bg-body); transition: opacity 0.6s ease;
        }
        #scci-welcome.hidden-init { display: none !important; }
        #scci-welcome.hide { opacity: 0; pointer-events: none; }
        .welcome-logo {
            width: 100px; height: 100px; background: #fff; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: var(--shadow-lg); margin-bottom: 20px;
            animation: welcome-pulse 2s ease-in-out infinite alternate;
        }
        .welcome-logo img { width: 70px; height: 70px; object-fit: contain; }
        .welcome-title { font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin: 0; }
        .welcome-subtitle { color: var(--text-muted); font-size: .9rem; margin-top: 8px; }
        @keyframes welcome-pulse { 0% { transform: scale(1); } 100% { transform: scale(1.05); } }
    </style>
    @stack('styles')
</head>
<body>
@if(session()->has('scci_impersonate_original'))
<div class="alert alert-warning text-center mb-0 rounded-0" style="position:sticky;top:0;z-index:1056">
    <i class="fas fa-user-secret me-2"></i>Estás viendo el sistema como <strong>{{ auth()->user()->Usuario }}</strong>.
    <a href="{{ route('mejoras.vercomo.back') }}" class="btn btn-sm btn-dark ms-2"><i class="fas fa-undo me-1"></i>Volver a mi usuario</a>
</div>
@endif

    <script>
        if (sessionStorage.getItem('scci_welcome_shown')) {
            document.write('<style>#scci-welcome { display: none !important; }</style>');
        }
    </script>

    <div id="scci-welcome">
        <div class="welcome-logo">
            <img src="{{ asset('images/icon.png') }}" alt="SCCI">
        </div>
        <h1 class="welcome-title">Bienvenido a {{ config('app.name', 'SCCI') }}</h1>
        <p class="welcome-subtitle">Preparando tu entorno de trabajo...</p>
    </div>

    <div class="scci-shell" id="app">
        {{-- ==================== SIDEBAR ==================== --}}
        <aside class="scci-sidebar" id="scciSidebar">
            <div class="scci-sidebar__header">
                <img src="{{ asset('images/icon.png') }}" alt="SCCI" class="scci-sidebar__logo-img" onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';">
                <div class="scci-sidebar__logo" style="display:none;">SC</div>
                <div class="scci-sidebar__brand">
                    <span class="scci-sidebar__brand-title">{{ config('app.name', 'SCCI') }}</span>
                    <span class="scci-sidebar__brand-sub">Sistema de Control de Contratación e Importaciones</span>
                </div>
            </div>

            <nav class="scci-sidebar__scroll">
                <ul class="scci-nav">
                    @if(auth()->check() && menuGroupAllowed('dashboard'))
                    <li class="scci-nav__item">
                        <a href="{{ route('dashboard') }}" class="scci-nav__link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="scci-nav__icon fas fa-home"></i><span>Dashboard</span>
                        </a>
                    </li>
                    @endif
                    @auth
                    <li class="scci-nav__item">
                        <a href="{{ route('mi.trabajo') }}" class="scci-nav__link {{ request()->routeIs('mi.trabajo') ? 'active' : '' }}">
                            <i class="scci-nav__icon fas fa-inbox"></i><span>Mi trabajo</span>
                        </a>
                    </li>
                    @endauth

                    {{-- INTELIGENCIA E IA --}}
                    @auth
                    <li class="scci-nav__item has-submenu {{ request()->routeIs('intelligence.*','avanzado.scoring.index','ai.*','waves.ai','ventaja.*') ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-brain"></i><span>Inteligencia e IA</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            <li><a href="{{ route('intelligence.dashboard') }}" class="scci-nav__link {{ request()->routeIs('intelligence.dashboard') ? 'active' : '' }}">Panel comercial</a></li>
                            <li><a href="{{ route('intelligence.kpis') }}" class="scci-nav__link {{ request()->routeIs('intelligence.kpis') ? 'active' : '' }}">Indicadores</a></li>
                            <li><a href="{{ route('avanzado.scoring.index') }}" class="scci-nav__link {{ request()->routeIs('avanzado.scoring.index') ? 'active' : '' }}">Scoring de proveedores</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a href="{{ route('ai.assistant') }}" class="scci-nav__link {{ request()->routeIs('ai.assistant*','ai.chat*') ? 'active' : '' }}">Asistente IA</a></li>
                            <li><a href="{{ route('ai.alertas.index') }}" class="scci-nav__link {{ request()->routeIs('ai.alertas*') ? 'active' : '' }}">Anomalías e IA</a></li>
                            <li><a href="{{ route('ai.sugerencias.index') }}" class="scci-nav__link {{ request()->routeIs('ai.sugerencias*') ? 'active' : '' }}">Autocorrección IA</a></li>
                            <li><a href="{{ route('ai.duplicados.index') }}" class="scci-nav__link {{ request()->routeIs('ai.duplicados*') ? 'active' : '' }}">Duplicados IA</a></li>
                            <li><a href="{{ route('ai.importar') }}" class="scci-nav__link {{ request()->routeIs('ai.importar*') ? 'active' : '' }}">Importación inteligente</a></li>
                            <li><a href="{{ route('waves.ai') }}" class="scci-nav__link {{ request()->routeIs('waves.ai') ? 'active' : '' }}">IA - Tres Olas</a></li>
                            <li><a href="{{ route('ventaja.index') }}" class="scci-nav__link {{ request()->routeIs('ventaja.*') ? 'active' : '' }}"><i class="fas fa-rocket me-1"></i>Ventaja Competitiva IA</a></li>
                        </ul>
                    </li>
                    @endauth

                    {{-- SOLICITUDES --}}
                    @if(auth()->check() && menuGroupAllowed('solicitudes'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs(['solicitudes.*','descripcion-solicitud.*','asigporsolic.*','solicitudes-proveedores.*','nomencladores.classifications.*','nomencladores.operation-types.*','nomencladores.financing-sources.*','nomencladores.credit-lines.*']) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-file-invoice"></i><span>Solicitudes</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('solicitudes.lista'))
                            <li><a href="{{ route('solicitudes.index') }}" class="scci-nav__link {{ request()->routeIs('solicitudes.*') ? 'active' : '' }}">Lista de Solicitudes</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.descripcion'))
                            <li><a href="{{ route('descripcion-solicitud.index') }}" class="scci-nav__link {{ request()->routeIs('descripcion-solicitud.*') ? 'active' : '' }}">Descripción Solicitudes</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.asignaciones'))
                            <li><a href="{{ route('asigporsolic.index') }}" class="scci-nav__link {{ request()->routeIs('asigporsolic.*') ? 'active' : '' }}">Asignaciones por Solicitud</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.proveedores'))
                            <li><a href="{{ route('solicitudes-proveedores.index') }}" class="scci-nav__link {{ request()->routeIs('solicitudes-proveedores.*') ? 'active' : '' }}">Proveedores por Solicitud</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.clasificaciones'))
                            <li><a href="{{ route('nomencladores.classifications.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.classifications.*') ? 'active' : '' }}">Clasificaciones</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.tipos_operacion'))
                            <li><a href="{{ route('nomencladores.operation-types.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.operation-types.*') ? 'active' : '' }}">Tipos de Operación</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.fuentes'))
                            <li><a href="{{ route('nomencladores.financing-sources.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.financing-sources.*') ? 'active' : '' }}">Fuentes Financiamiento</a></li>
                            @endif
                            @if(menuAllowed('solicitudes.creditos'))
                            <li><a href="{{ route('nomencladores.credit-lines.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.credit-lines.*') ? 'active' : '' }}">Líneas de Crédito</a></li>
                            @endif
                            <li><a href="{{ route('waves.sourcing') }}" class="scci-nav__link {{ request()->routeIs('waves.sourcing') ? 'active' : '' }}">Sourcing y adjudicación</a></li>
                        </ul>
                    </li>
                    @endif

{{-- CONTRATOS --}}
                    @if(auth()->check() && menuGroupAllowed('contratos'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs(['contratos.*','descripcion-contrato.*','contratos-suministro.*','datos-soe.*','datos-cc.*','datos-ctto-suministro.*','ctto-cvi-ctto-sum.*','sol-ctto.*','nomencladores.tipo-ctto-cubano.*','nomencladores.momento-soe.*','nomencladores.momento-cc.*']) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-file-signature"></i><span>Contratos</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('contratos.lista'))
                            <li><a href="{{ route('contratos.index') }}" class="scci-nav__link {{ request()->routeIs('contratos.*') ? 'active' : '' }}">Lista de Contratos</a></li>
                            <li><a href="{{ route('firmas.index') }}" class="scci-nav__link {{ request()->routeIs('firmas.*') ? 'active' : '' }}">Firmas de contratos</a></li>
                            @endif
                            @if(menuAllowed('contratos.descripcion'))
                            <li><a href="{{ route('descripcion-contrato.index') }}" class="scci-nav__link {{ request()->routeIs('descripcion-contrato.*') ? 'active' : '' }}">Descripción Contratos</a></li>
                            @endif
                            @if(menuAllowed('contratos.suministro'))
                            <li><a href="{{ route('contratos-suministro.index') }}" class="scci-nav__link {{ request()->routeIs('contratos-suministro.*') ? 'active' : '' }}">Contratos Suministro</a></li>
                            @endif
                            @if(menuAllowed('contratos.soe'))
                            <li><a href="{{ route('datos-soe.index') }}" class="scci-nav__link {{ request()->routeIs('datos-soe.*') ? 'active' : '' }}">Datos SOE</a></li>
                            @endif
                            @if(menuAllowed('contratos.cc'))
                            <li><a href="{{ route('datos-cc.index') }}" class="scci-nav__link {{ request()->routeIs('datos-cc.*') ? 'active' : '' }}">Datos CC</a></li>
                            @endif
                            @if(menuAllowed('contratos.ctto_suministro'))
                            <li><a href="{{ route('datos-ctto-suministro.index') }}" class="scci-nav__link {{ request()->routeIs('datos-ctto-suministro.*') ? 'active' : '' }}">Datos Ctto Suministro</a></li>
                            @endif
                            @if(menuAllowed('contratos.cvi'))
                            <li><a href="{{ route('ctto-cvi-ctto-sum.index') }}" class="scci-nav__link {{ request()->routeIs('ctto-cvi-ctto-sum.*') ? 'active' : '' }}">CVI vs Ctto Sum</a></li>
                            @endif
                            @if(menuAllowed('contratos.solicitud'))
                            <li><a href="{{ route('sol-ctto.index') }}" class="scci-nav__link {{ request()->routeIs('sol-ctto.*') ? 'active' : '' }}">Solicitud-Contrato</a></li>
                            @endif
                            @if(menuAllowed('contratos.tipo_cubano'))
                            <li><a href="{{ route('nomencladores.tipo-ctto-cubano.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.tipo-ctto-cubano.*') ? 'active' : '' }}">Tipos Contrato Cubano</a></li>
                            @endif
                            @if(menuAllowed('contratos.momento_soe'))
                            <li><a href="{{ route('nomencladores.momento-soe.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.momento-soe.*') ? 'active' : '' }}">Momentos SOE</a></li>
                            @endif
                            @if(menuAllowed('contratos.momento_cc'))
                            <li><a href="{{ route('nomencladores.momento-cc.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.momento-cc.*') ? 'active' : '' }}">Momentos CC</a></li>
                            @endif
                            <li><a href="{{ route('waves.obligaciones') }}" class="scci-nav__link {{ request()->routeIs('waves.obligaciones') ? 'active' : '' }}">Obligaciones y renovaciones</a></li>
                            @if(menuGroupAllowed('asignaciones'))
                            <li><a href="{{ route('asignaciones.index') }}" class="scci-nav__link {{ request()->routeIs('asignaciones.*') ? 'active' : '' }}">Asignaciones</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- LOGÍSTICA --}}
                    @if(auth()->check() && menuGroupAllowed('logistica'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs('logistica.*') ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-shipping-fast"></i><span>Logística</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('logistica.dashboard'))
                            <li><a href="{{ route('logistica.extras.dashboard') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                            @endif
                            @if(menuAllowed('logistica.contenedores'))
                            <li><a href="{{ route('logistica.contenedores.index') }}" class="scci-nav__link {{ request()->routeIs('logistica.contenedores.*') ? 'active' : '' }}">Contenedores</a></li>
                            @endif
                            @if(menuAllowed('logistica.bl'))
                            <li><a href="{{ route('logistica.bl.index') }}" class="scci-nav__link {{ request()->routeIs('logistica.bl.index') ? 'active' : '' }}">Bills of Lading</a></li>
                            <li><a href="{{ route('logistica.bl.ocr') }}" class="scci-nav__link {{ request()->routeIs('logistica.bl.ocr*') ? 'active' : '' }}">Importar B/L con OCR</a></li>
                            <li><a href="{{ route('logistica.bl.scan') }}" class="scci-nav__link {{ request()->routeIs('logistica.bl.scan*') ? 'active' : '' }}">Escanear B/L (QR)</a></li>
                            @endif
                            @if(menuAllowed('logistica.navieras'))
                            <li><a href="{{ route('logistica.navieras.index') }}" class="scci-nav__link {{ request()->routeIs('logistica.navieras.*') ? 'active' : '' }}">Navieras</a></li>
                            @endif
                            @if(menuAllowed('logistica.puertos'))
                            <li><a href="{{ route('logistica.puertos.index') }}" class="scci-nav__link {{ request()->routeIs('logistica.puertos.*') ? 'active' : '' }}">Puertos de Carga</a></li>
                            @endif
                            @if(menuAllowed('logistica.reportes_generales'))
                            <li><a href="{{ route('logistica.extras.reportes-gene') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.reportes-gene*') ? 'active' : '' }}">Reportes Generales</a></li>
                            @endif
                            <li><a href="{{ route('avanzado.geomap.index') }}" class="scci-nav__link {{ request()->routeIs('avanzado.geomap.index') ? 'active' : '' }}">Mapa de Origen</a></li>
                             @if(menuAllowed('logistica.calendario'))
                            <li><a href="{{ route('logistica.extras.calendario') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.calendario') ? 'active' : '' }}">Calendario de Arribos</a></li>
                            @endif
                            @if(menuAllowed('logistica.parte_diario'))
                            <li><a href="{{ route('logistica.extras.parte-diario') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.parte*') ? 'active' : '' }}">Parte Diario</a></li>
                            @endif
                            @if(menuAllowed('logistica.reportes_csv'))
                            <li><a href="{{ route('logistica.extras.reportes') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.reportes*','logistica.extras.alertas*') ? 'active' : '' }}">Reportes CSV</a></li>
                            @endif
                            @if(menuAllowed('logistica.documentos'))
                            <li><a href="{{ route('logistica.extras.documentos') }}" class="scci-nav__link {{ request()->routeIs('logistica.extras.documentos') ? 'active' : '' }}">Documentos</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    <li class="scci-nav__item has-submenu {{ request()->routeIs('waves.cumplimiento','waves.compras','waves.spend') ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-layer-group"></i><span>Gestión Avanzada</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            <li><a href="{{ route('waves.cumplimiento') }}" class="scci-nav__link {{ request()->routeIs('waves.cumplimiento') ? 'active' : '' }}">Cumplimiento comercial</a></li>
                            <li><a href="{{ route('waves.compras') }}" class="scci-nav__link {{ request()->routeIs('waves.compras') ? 'active' : '' }}">Órdenes y facturación</a></li>
                            <li><a href="{{ route('waves.spend') }}" class="scci-nav__link {{ request()->routeIs('waves.spend') ? 'active' : '' }}">Gasto por categoría</a></li>
                        </ul>
                    </li>

                    {{-- CLIENTES Y PROVEEDORES --}}
                    @if(auth()->check() && menuGroupAllowed('clientes_proveedores'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs([
                        'proveedores.*','datos-bancos-proveedores.*','datos-personal-extranjero.*','datos-personal-cubano.*',
                        'proveedor-marcas.*','proveedor-emp-imp.*','documentos-proveedor.*','proveedor-ditec.*',
                        'tipo-producto-proveedor.*','paises-proveedor.*','nomencladores.tipo-proveedor.*',
                        'nomencladores.paises.*','nomencladores.bancos.*','nomencladores.currencies.*','nomencladores.documents.*',
                        'clientes-estatales.*','clientes-fgne.*'
                    ]) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-truck-loading"></i><span>Clientes y Proveedores</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('proveedores.lista'))
                            <li><a href="{{ route('proveedores.index') }}" class="scci-nav__link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">Lista Proveedores</a></li>
                            @endif
                            @if(menuAllowed('proveedores.bancos'))
                            <li><a href="{{ route('datos-bancos-proveedores.index') }}" class="scci-nav__link {{ request()->routeIs('datos-bancos-proveedores.*') ? 'active' : '' }}">Datos Bancarios</a></li>
                            @endif
                            @if(menuAllowed('proveedores.extranjero'))
                            <li><a href="{{ route('datos-personal-extranjero.index') }}" class="scci-nav__link {{ request()->routeIs('datos-personal-extranjero.*') ? 'active' : '' }}">Personal Extranjero</a></li>
                            @endif
                            @if(menuAllowed('proveedores.cubano'))
                            <li><a href="{{ route('datos-personal-cubano.index') }}" class="scci-nav__link {{ request()->routeIs('datos-personal-cubano.*') ? 'active' : '' }}">Personal Cubano</a></li>
                            @endif
                            @if(menuAllowed('proveedores.marcas'))
                            <li><a href="{{ route('proveedor-marcas.index') }}" class="scci-nav__link {{ request()->routeIs('proveedor-marcas.*') ? 'active' : '' }}">Marcas</a></li>
                            @endif
                            @if(menuAllowed('proveedores.estatales'))
                            <li><a href="{{ route('clientes-estatales.index') }}" class="scci-nav__link {{ request()->routeIs('clientes-estatales.*') ? 'active' : '' }}">Clientes Estatales</a></li>
                            @endif
                            @if(menuAllowed('proveedores.fgne'))
                            <li><a href="{{ route('clientes-fgne.index') }}" class="scci-nav__link {{ request()->routeIs('clientes-fgne.*') ? 'active' : '' }}">Clientes FGNE</a></li>
                            @endif
                            @if(menuAllowed('proveedores.importadoras'))
                            <li><a href="{{ route('proveedor-emp-imp.index') }}" class="scci-nav__link {{ request()->routeIs('proveedor-emp-imp.*') ? 'active' : '' }}">Empresas Importadoras</a></li>
                            @endif
                            @if(menuAllowed('proveedores.documentos'))
                            <li><a href="{{ route('documentos-proveedor.index') }}" class="scci-nav__link {{ request()->routeIs('documentos-proveedor.*') ? 'active' : '' }}">Documentos Proveedores</a></li>
                            @endif
                            @if(menuAllowed('proveedores.ditec'))
                            <li><a href="{{ route('proveedor-ditec.index') }}" class="scci-nav__link {{ request()->routeIs('proveedor-ditec.*') ? 'active' : '' }}">Proveedor vs DITEC</a></li>
                            @endif
                            @if(menuAllowed('proveedores.tipo_producto'))
                            <li><a href="{{ route('tipo-producto-proveedor.index') }}" class="scci-nav__link {{ request()->routeIs('tipo-producto-proveedor.*') ? 'active' : '' }}">Tipo Producto vs Proveedor</a></li>
                            @endif
                            @if(menuAllowed('proveedores.paises'))
                            <li><a href="{{ route('paises-proveedor.index') }}" class="scci-nav__link {{ request()->routeIs('paises-proveedor.*') ? 'active' : '' }}">Países vs Proveedores</a></li>
                            @endif
                            @if(menuAllowed('proveedores.tipos'))
                            <li><a href="{{ route('nomencladores.tipo-proveedor.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.tipo-proveedor.*') ? 'active' : '' }}">Tipos de Proveedor</a></li>
                            @endif
                            @if(menuAllowed('proveedores.paises_cat'))
                            <li><a href="{{ route('nomencladores.paises.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.paises.*') ? 'active' : '' }}">Países</a></li>
                            @endif
                            @if(menuAllowed('proveedores.bancos_cat'))
                            <li><a href="{{ route('nomencladores.bancos.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.bancos.*') ? 'active' : '' }}">Bancos</a></li>
                            @endif
                            @if(menuAllowed('proveedores.monedas'))
                            <li><a href="{{ route('nomencladores.currencies.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.currencies.*') ? 'active' : '' }}">Monedas</a></li>
                            @endif
                            @if(menuAllowed('proveedores.documentos_cat'))
                            <li><a href="{{ route('nomencladores.documents.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.documents.*') ? 'active' : '' }}">Documentos</a></li>
                            @endif
                            @if(menuGroupAllowed('ditec'))
                            <li><a href="{{ route('ditec.index') }}" class="scci-nav__link {{ request()->routeIs('ditec.*') ? 'active' : '' }}">DITEC</a></li>
                            @endif
                            <li><a href="{{ route('waves.riesgo') }}" class="scci-nav__link {{ request()->routeIs('waves.riesgo') ? 'active' : '' }}">Riesgo de proveedores</a></li>
                        </ul>
                    </li>
                    @endif

                    {{-- FINANZAS --}}
                    @if(auth()->check() && menuGroupAllowed('finanzas'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs(['pagos.*','nomencladores.balance-centers.*','nomencladores.capacities.*']) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-coins"></i><span>Finanzas</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('finanzas.pagos'))
                            <li><a href="{{ route('pagos.index') }}" class="scci-nav__link {{ request()->routeIs('pagos.*') ? 'active' : '' }}">Pagos Cliente</a></li>
                            @endif
                            @if(menuAllowed('finanzas.balance'))
                            <li><a href="{{ route('nomencladores.balance-centers.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.balance-centers.*') ? 'active' : '' }}">Centros de Balance</a></li>
                            @endif
                            @if(menuAllowed('finanzas.capacidades'))
                            <li><a href="{{ route('nomencladores.capacities.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.capacities.*') ? 'active' : '' }}">Capacidades</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif


                    {{-- OPERACIONES --}}
                    @if(auth()->check() && menuGroupAllowed('operaciones'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs(['operaciones.*','nomencladores.tipo-producto-general.*','nomencladores.tipo-producto.*','nomencladores.tipo-respuesta.*','nomencladores.actualizar.*','datos.*']) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-cogs"></i><span>Operaciones</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            <li><a href="{{ route('datos.index') }}" class="scci-nav__link {{ request()->routeIs('datos.*') ? 'active' : '' }}">Conciliar Catálogos</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            @if(menuAllowed('operaciones.lista'))
                            <li><a href="{{ route('operaciones.index') }}" class="scci-nav__link {{ request()->routeIs('operaciones.*') ? 'active' : '' }}">Operaciones</a></li>
                            @endif
                            @if(menuAllowed('operaciones.tipo_general'))
                            <li><a href="{{ route('nomencladores.tipo-producto-general.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.tipo-producto-general.*') ? 'active' : '' }}">Tipos Producto General</a></li>
                            @endif
                            @if(menuAllowed('operaciones.tipo_producto'))
                            <li><a href="{{ route('nomencladores.tipo-producto.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.tipo-producto.*') ? 'active' : '' }}">Tipos de Producto</a></li>
                            @endif
                            @if(menuAllowed('operaciones.tipo_respuesta'))
                            <li><a href="{{ route('nomencladores.tipo-respuesta.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.tipo-respuesta.*') ? 'active' : '' }}">Tipos de Respuesta</a></li>
                            @endif
                            @if(menuAllowed('operaciones.actualizar'))
                            <li><a href="{{ route('nomencladores.actualizar.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.actualizar.*') ? 'active' : '' }}">Tipos Actualización</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- SALIR AL MERCADO --}}
                    @if(auth()->check() && menuGroupAllowed('operaciones'))
                    <li class="scci-nav__item">
                        <a href="{{ route('proveedor-salir-mercado.index') }}" class="scci-nav__link {{ request()->routeIs('proveedor-salir-mercado.*') ? 'active' : '' }}">
                            <i class="scci-nav__icon fas fa-store"></i><span>Salir al Mercado</span>
                        </a>
                    </li>
                    @endif

                    {{-- ORGANIZACIÓN --}}
                    @if(auth()->check() && menuGroupAllowed('organizacion'))
                    <li class="scci-nav__item has-submenu {{ request()->routeIs(['nomencladores.clientes.*','nomencladores.specialists.*','nomencladores.user-types.*','nomencladores.osde.*','nomencladores.areas.*','nomencladores.ministries.*','nomencladores.destinations.*']) ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-sitemap"></i><span>Organización</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuAllowed('organizacion.clientes'))
                            <li><a href="{{ route('nomencladores.clientes.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.clientes.*') ? 'active' : '' }}">Clientes</a></li>
                            @endif
                            @if(menuAllowed('organizacion.especialistas'))
                            <li><a href="{{ route('nomencladores.specialists.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.specialists.*') ? 'active' : '' }}">Especialistas</a></li>
                            @endif
                            @if(menuAllowed('organizacion.user_types'))
                            <li><a href="{{ route('nomencladores.user-types.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.user-types.*') ? 'active' : '' }}">Tipos de Usuario</a></li>
                            @endif
                            @if(menuAllowed('organizacion.osde'))
                            <li><a href="{{ route('nomencladores.osde.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.osde.*') ? 'active' : '' }}">OSDEs</a></li>
                            @endif
                            @if(auth()->check() && auth()->user()->area && auth()->user()->area->Area === 'Informatica')
                            @if(menuAllowed('organizacion.areas'))
                            <li><a href="{{ route('nomencladores.areas.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.areas.*') ? 'active' : '' }}">Áreas</a></li>
                            @endif
                            @endif
                            @if(menuAllowed('organizacion.ministries'))
                            <li><a href="{{ route('nomencladores.ministries.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.ministries.*') ? 'active' : '' }}">Ministerios</a></li>
                            @endif
                            @if(menuAllowed('organizacion.destinations'))
                            <li><a href="{{ route('nomencladores.destinations.index') }}" class="scci-nav__link {{ request()->routeIs('nomencladores.destinations.*') ? 'active' : '' }}">Destinos</a></li>
                            @endif
                        </ul>
                    </li>
                    @endif

                    {{-- USUARIOS --}}
                    @if(auth()->check() && auth()->user()->area && auth()->user()->area->Area === 'Informatica')
                    <li class="scci-nav__item has-submenu {{ request()->routeIs('usuarios.*','waves.flujos') ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-users-cog"></i><span>Usuarios y Flujos</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            <li><a href="{{ route('usuarios.index') }}" class="scci-nav__link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">Usuarios</a></li>
                            <li><a href="{{ route('waves.flujos') }}" class="scci-nav__link {{ request()->routeIs('waves.flujos') ? 'active' : '' }}">Flujos y delegaciones</a></li>
                        </ul>
                    </li>
                    @endif

                    {{-- MI PERFIL --}}
                    @if(menuGroupAllowed('auditoria') || menuGroupAllowed('documentos') || menuGroupAllowed('vencimientos') || auth()->check())
                    <li class="scci-nav__item has-submenu {{ request()->routeIs('auditoria.*','documentos.*','vencimientos.*','aprobaciones.*') ? 'open' : '' }}">
                        <a href="#" class="scci-nav__link">
                            <i class="scci-nav__icon fas fa-clipboard-check"></i><span>Control y Seguimiento</span>
                            <i class="fas fa-chevron-down scci-nav__chev"></i>
                        </a>
                        <ul class="scci-nav__sub">
                            @if(menuGroupAllowed('auditoria'))
                            <li><a href="{{ route('auditoria.index') }}" class="scci-nav__link {{ request()->routeIs('auditoria.*') ? 'active' : '' }}">Auditoría</a></li>
                            @endif
                            @if(menuGroupAllowed('documentos'))
                            <li><a href="{{ route('documentos.index') }}" class="scci-nav__link {{ request()->routeIs('documentos.*') ? 'active' : '' }}">Documentos</a></li>
                            @endif
                            @if(menuGroupAllowed('vencimientos'))
                            <li><a href="{{ route('vencimientos.index') }}" class="scci-nav__link {{ request()->routeIs('vencimientos.*') ? 'active' : '' }}">Vencimientos</a></li>
                            @endif
                            @auth
                            <li><a href="{{ route('aprobaciones.index') }}" class="scci-nav__link {{ request()->routeIs('aprobaciones.*') ? 'active' : '' }}">Aprobaciones</a></li>
                            @endauth
                        </ul>
                    </li>
                    @endif
<li class="scci-nav__item">
                        <a href="{{ route('manual') }}" class="scci-nav__link {{ request()->routeIs('manual') ? 'active' : '' }}"><i class="scci-nav__icon fas fa-book"></i><span>Manual</span></a>
                    </li>
                    <li class="scci-nav__item">
                        <a href="{{ route('profile.index') }}" class="scci-nav__link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <i class="scci-nav__icon fas fa-user-circle"></i><span>Mi Perfil</span>
                        </a>
                    </li>

                    {{-- LOGOUT --}}
                    <li class="scci-nav__item">
                        <a href="{{ route('logout') }}" class="scci-nav__link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="scci-nav__icon fas fa-sign-out-alt"></i><span>Cerrar Sesión</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
                    </li>
                </ul>
            </nav>

            <div class="scci-sidebar__footer">
                <div>© {{ date('Y') }} {{ config('app.name', 'SCCI') }}</div>
                <div style="font-size:0.65rem; margin-top:4px;">Yosnan Freyre González</div>
            </div>
        </aside>
        <div class="scci-sidebar-overlay" onclick="document.getElementById('scciSidebar').classList.remove('show');document.body.classList.remove('scci-sidebar-open')"></div>

        {{-- ==================== MAIN ==================== --}}
        <div class="scci-main">
            <header class="scci-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm d-lg-none scci-menu-toggle" type="button" aria-label="Abrir menú" onclick="document.getElementById('scciSidebar').classList.toggle('show');document.body.classList.toggle('scci-sidebar-open')">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1 class="scci-topbar__title">@yield('page_title', 'Panel de Control')</h1>
                </div>
                <div class="scci-topbar__right">
                    @auth
                    <form method="GET" action="{{ route('buscar') }}" class="d-none d-lg-block">
                        <input name="q" class="form-control form-control-sm" placeholder="Buscar en todo el sistema..." style="width:230px">
                    </form>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link position-relative" type="button" data-bs-toggle="dropdown" aria-label="Notificaciones">
                            <i class="fas fa-bell"></i>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width:300px">
                            <li><h6 class="dropdown-header">Notificaciones</h6></li>
                            @forelse(auth()->user()->notifications()->latest()->limit(5)->get() as $n)
                                <li><a class="dropdown-item small" href="{{ $n->data['url'] ?? route('notificaciones.index') }}">{{ $n->data['title'] ?? 'Notificacion' }}</a></li>
                            @empty
                                <li><span class="dropdown-item-text small text-muted">Sin notificaciones</span></li>
                            @endforelse
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item small" href="{{ route('notificaciones.index') }}">Ver todas</a></li>
                        </ul>
                    </div>
                    @endauth

                    @auth
                    {{-- Filtros guardados --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link" type="button" data-bs-toggle="dropdown" aria-label="Filtros guardados" title="Filtros guardados">
                            <i class="fas fa-filter"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width:260px">
                            <li><h6 class="dropdown-header">Filtros guardados</h6></li>
                            @forelse(App\Models\UserFilter::where('user_id', auth()->user()->Usuario)->where('ruta', request()->path() ? '/'.request()->path() : '/')->get() as $f)
                                <li><a class="dropdown-item small" href="{{ route('mejoras.filtros.apply', $f->id) }}">{{ $f->nombre }}</a></li>
                            @empty
                                <li><span class="dropdown-item-text small text-muted">Sin filtros en esta pantalla</span></li>
                            @endforelse
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item small" type="button" data-bs-toggle="modal" data-bs-target="#scciFilterModal"><i class="fas fa-plus me-1"></i>Guardar filtro actual</button></li>
                        </ul>
                    </div>

                    {{-- Herramientas --}}
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link" type="button" data-bs-toggle="dropdown" aria-label="Herramientas" title="Herramientas">
                            <i class="fas fa-screwdriver-wrench"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" style="min-width:250px">
                            <li><a class="dropdown-item small" href="{{ route('mejoras.salud') }}"><i class="fas fa-heart-pulse me-2"></i>Salud del sistema</a></li>
                             <li><a class="dropdown-item small" href="{{ route('plataforma.observabilidad') }}"><i class="fas fa-gauge-high me-2"></i>Observabilidad</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.cumplimiento') }}"><i class="fas fa-shield-halved me-2"></i>Cumplimiento comercial</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.obligaciones') }}"><i class="fas fa-file-signature me-2"></i>Obligaciones contractuales</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.compras') }}"><i class="fas fa-cart-arrow-down me-2"></i>Órdenes y facturación</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.sourcing') }}"><i class="fas fa-gavel me-2"></i>Sourcing y adjudicación</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.riesgo') }}"><i class="fas fa-user-shield me-2"></i>Riesgo de proveedores</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.flujos') }}"><i class="fas fa-project-diagram me-2"></i>Flujos y delegaciones</a></li>
                             <li><a class="dropdown-item small" href="{{ route('waves.spend') }}"><i class="fas fa-chart-pie me-2"></i>Gasto por categoría</a></li>
                            <li><a class="dropdown-item small" href="{{ route('aprobaciones.create') }}"><i class="fas fa-paper-plane me-2"></i>Solicitar aprobación</a></li>
                            <li><a class="dropdown-item small" href="{{ route('api.docs') }}"><i class="fas fa-code me-2"></i>Documentación API</a></li>
                            <li><a class="dropdown-item small" href="{{ route('avanzado.conciliacion.index') }}"><i class="fas fa-scale-balanced me-2"></i>Conciliación financiera</a></li>
                            <li><a class="dropdown-item small" href="{{ route('avanzado.geomap.index') }}"><i class="fas fa-globe-americas me-2"></i>Mapa de importaciones</a></li>
                            <li><a class="dropdown-item small" href="{{ route('avanzado.historial.index') }}"><i class="fas fa-rotate-left me-2"></i>Historial y deshacer</a></li>
                            <li><a class="dropdown-item small" href="{{ route('normalizacion.index') }}"><i class="fas fa-broom me-2"></i>Normalizar catálogos</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.settings.index') }}"><i class="fas fa-sliders me-2"></i>Configuración</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.sessions.index') }}"><i class="fas fa-user-shield me-2"></i>Sesiones y tokens</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.webhooks.index') }}"><i class="fas fa-plug me-2"></i>Webhooks salientes</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.estados.index') }}"><i class="fas fa-route me-2"></i>Bitácora de estados</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.documentos.index') }}"><i class="fas fa-folder-open me-2"></i>Gestión documental</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.bi.index') }}"><i class="fas fa-database me-2"></i>BI materializado</a></li>
                            <li><a class="dropdown-item small" href="{{ route('plataforma.finanzas.index') }}"><i class="fas fa-scale-balanced me-2"></i>Reportes financieros</a></li>
                            <li><button class="dropdown-item small" type="button" data-bs-toggle="modal" data-bs-target="#scciColumnasModal"><i class="fas fa-table-columns me-2"></i>Columnas visibles</button></li>
                            <li><a class="dropdown-item small" href="{{ route('idioma','es') }}"><i class="fas fa-flag me-2"></i>Español</a></li>
                            <li><a class="dropdown-item small" href="{{ route('idioma','en') }}"><i class="fas fa-flag me-2"></i>English</a></li>
                            <li><button class="dropdown-item small" type="button" data-bs-toggle="modal" data-bs-target="#scciNoteModal"><i class="fas fa-sticky-note me-2"></i>Notas y adjuntos</button></li>
                            @if(in_array(request()->route()?->getName(), ['logistica.bl.index','logistica.contenedores.index','contratos.index'], true))
                            <li><button class="dropdown-item small" type="button" data-bs-toggle="modal" data-bs-target="#scciBulkModal"><i class="fas fa-list-check me-2"></i>Edición masiva</button></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><button class="dropdown-item small" type="button" id="scciLargeToggle"><i class="fas fa-text-height me-2"></i>Texto grande</button></li>
                            <li><button class="dropdown-item small" type="button" id="scciContrastToggle"><i class="fas fa-circle-half-stroke me-2"></i>Alto contraste</button></li>
                            <li><button class="dropdown-item small" type="button" id="scciPushToggle"><i class="fas fa-bell-on me-2"></i>Notificaciones push</button></li>
                            @if(\App\Services\AiScopeService::isAdmin(auth()->user()))
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">Ver como usuario</h6></li>
                            @foreach(App\Models\User::where('Activo',1)->orderBy('Usuario')->limit(12)->get() as $u)
                                <li><a class="dropdown-item small" href="{{ route('mejoras.vercomo', $u->getKey()) }}">{{ $u->Usuario }}</a></li>
                            @endforeach
                            @endif
                        </ul>
                    </div>
                    @endauth

                    @auth
                    <div class="btn-group btn-group-sm scci-lang-switch" role="group" aria-label="Idioma">
                        <a href="{{ route('idioma','es') }}" class="btn btn-outline-secondary {{ session('scci_locale','es') === 'es' ? 'active' : '' }}" title="Español">ES</a>
                        <a href="{{ route('idioma','en') }}" class="btn btn-outline-secondary {{ session('scci_locale','es') === 'en' ? 'active' : '' }}" title="English">EN</a>
                    </div>
                    @endauth

                    <button class="scci-theme-toggle" type="button" aria-label="Cambiar tema">
                        <i class="fas fa-sun icon-sun"></i>
                        <i class="fas fa-moon icon-moon"></i>
                    </button>
                    @auth
                        <div class="d-none d-md-flex flex-column text-end lh-1">
                            <span class="fw-600">{{ auth()->user()->Usuario }}</span>
                            <small class="text-muted">{{ auth()->user()->userType->{'Tipo Usuario'} ?? '' }}</small>
                        </div>
                        <div class="scci-avatar">{{ strtoupper(substr(auth()->user()->Usuario, 0, 1)) }}</div>
                    @endauth
                </div>
            </header>

            <main class="scci-content">
                @yield('content')
            </main>

            <footer style="padding:14px 28px; text-align:center; font-size:.72rem; color:var(--text-muted); border-top:1px solid var(--border-color);">
                © {{ date('Y') }} {{ config('app.name', 'SCCI') }} · {{ session('scci_locale')==='en' ? 'All rights reserved' : 'Todos los derechos reservados' }} · {{ session('scci_locale')==='en' ? 'Created by' : 'Creado por' }}: Yosnan Freyre González
            </footer>
        </div>
    </div>

    @auth
    {{-- Guardar filtro --}}
    <div class="modal fade" id="scciFilterModal" tabindex="-1">
      <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('mejoras.filtros.save') }}">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Guardar filtro actual</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="ruta" id="scciFilterRuta">
            <input type="hidden" name="query_string" id="scciFilterQuery">
            <label class="form-label small">Nombre del filtro</label>
            <input name="nombre" class="form-control" required placeholder="Ej. Abiertas de logística">
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Guardar</button></div>
        </form>
      </div></div>
    </div>

    {{-- Notas --}}
    <div class="modal fade" id="scciNoteModal" tabindex="-1">
      <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('mejoras.notas.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Nota sobre un registro</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <div class="row g-2">
              <div class="col-6"><label class="form-label small">Tabla</label><input name="tabla" class="form-control" required placeholder="Ej. Contratos"></div>
              <div class="col-6"><label class="form-label small">ID del registro</label><input type="number" name="registro_id" class="form-control" required></div>
            </div>
            <label class="form-label small mt-2">Nota</label>
            <textarea name="nota" rows="3" class="form-control" required></textarea>
            <label class="form-label small mt-2">Adjunto (opcional)</label>
            <input type="file" name="archivo" class="form-control">
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Guardar nota</button></div>
        </form>
      </div></div>
    </div>

    {{-- Edición masiva --}}
    <div class="modal fade" id="scciBulkModal" tabindex="-1">
      <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('mejoras.bulk.edit') }}" id="scciBulkForm">
          @csrf
          <div class="modal-header"><h5 class="modal-title">Edición masiva</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
          <div class="modal-body">
            <input type="hidden" name="ruta" value="{{ request()->route()?->getName() }}">
            <div id="scciBulkIds"></div>
            <label class="form-label small">Campo a cambiar</label>
            <select name="campo" class="form-select" id="scciBulkCampo">
              @if(request()->route()?->getName() === 'logistica.bl.index')
                <option value="area_id">Área</option><option value="programa">Programa</option><option value="especialista">Especialista</option>
              @elseif(request()->route()?->getName() === 'logistica.contenedores.index')
                <option value="estado">Estado</option><option value="canal_aduana">Canal aduana</option>
              @else
                <option value="Concluido">Concluido</option><option value="Cancelado">Cancelado</option><option value="Id Moneda">Moneda</option>
              @endif
            </select>
            <label class="form-label small mt-2">Nuevo valor</label>
            <input name="valor" class="form-control" required>
            <small class="text-muted d-block mt-2">Se aplicará solo a los registros seleccionados en la lista.</small>
          </div>
          <div class="modal-footer"><button class="btn btn-primary">Aplicar a seleccionados</button></div>
        </form>
      </div></div>
    </div>
    @endauth

    @auth
    <div class="modal fade" id="scciColumnasModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Columnas visibles</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body"><div id="scciColumnasOpciones"></div></div>
      <div class="modal-footer"><button class="btn btn-primary" id="scciColumnasGuardar">Guardar</button></div>
    </div></div></div>
    @endauth

    <script src="{{ asset('vendor/bootstrap/5.3.3/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/scci_i18n_dict.js') }}"></script>
    <script src="{{ asset('js/scci_columns.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script>if('serviceWorker' in navigator){navigator.serviceWorker.register('{{ asset('sw.js') }}').catch(()=>{});}</script>
    <script>
    (function(){
      // Sincronización offline de formularios: guarda la petición y la reenvía al recuperar conexión.
      var CLAVE='scci_offline_forms';
      var EN={{ json_encode(session('scci_locale') === 'en') }};
      function leer(){ try{ return JSON.parse(localStorage.getItem(CLAVE)||'[]'); }catch(e){ return []; } }
      function guardar(v){ localStorage.setItem(CLAVE, JSON.stringify(v)); }
      function aviso(texto){ var d=document.createElement('div');
        d.className='alert alert-warning position-fixed bottom-0 end-0 m-3 shadow';
        d.style.zIndex=9999; d.textContent=texto; document.body.appendChild(d);
        setTimeout(function(){ d.remove(); }, 5000); }
      document.addEventListener('submit', function(e){
        var f=e.target;
        if(navigator.onLine || !f.method || f.method.toUpperCase()!=='POST') return;
        if(f.querySelector('[name=_token]')===null && f.action.indexOf('/offline/')<0) return;
        e.preventDefault();
        var datos=new FormData(f), obj={};
        datos.forEach(function(v,k){ if(typeof v==='string') obj[k]=v; });
        var q=leer();
        q.push({url:f.action, metodo:'POST', payload:JSON.stringify(obj), fecha:new Date().toISOString()});
        guardar(q);
        aviso(EN?'Saved offline. It will be sent when connection returns.':'Guardado sin conexión. Se enviará al recuperar la conexión.');
      }, true);
      function vaciar(){
        var q=leer(); if(!q.length || !navigator.onLine) return;
        var restantes=[];
        q.forEach(function(item){
          fetch('/offline/sync', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}, body:JSON.stringify({url:item.url, metodo:item.metodo, payload:item.payload})})
            .then(function(r){ if(!r.ok) restantes.push(item); })
            .catch(function(){ restantes.push(item); });
        });
        guardar(restantes);
      }
      window.addEventListener('online', function(){
        aviso(EN?'Connection restored. Synchronizing pending forms…':'Conexión restaurada. Sincronizando formularios pendientes…');
        setTimeout(vaciar, 800);
      });
      vaciar();
    })();
    </script>
    <script>
      document.querySelectorAll('#scciSidebar .scci-nav__link').forEach(function (a) {
        a.addEventListener('click', function () {
          if (window.innerWidth < 992 && this.getAttribute('href') !== '#') {
            document.getElementById('scciSidebar').classList.remove('show');
            document.body.classList.remove('scci-sidebar-open');
          }
        });
      });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var welcome = document.getElementById('scci-welcome');
            if (welcome && !sessionStorage.getItem('scci_welcome_shown')) {
                setTimeout(function () {
                    welcome.classList.add('hide');
                    sessionStorage.setItem('scci_welcome_shown', 'true');
                    setTimeout(function () { welcome.remove(); }, 800);
                }, 2000);
            }
        });
    </script>
    <script>
      // Ctrl+K enfoca la búsqueda global
      document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
          var input = document.querySelector('input[name="q"]');
          if (input) { e.preventDefault(); input.focus(); input.select(); }
        }
      });
      // Accesibilidad
      var lg = document.getElementById('scciLargeToggle');
      var ct = document.getElementById('scciContrastToggle');
      if (lg) lg.addEventListener('click', function () {
        var on = document.documentElement.classList.toggle('scci-large');
        localStorage.setItem('scci-large', on ? '1' : '0');
      });
      if (ct) ct.addEventListener('click', function () {
        var on = document.documentElement.classList.toggle('scci-contrast');
        localStorage.setItem('scci-contrast', on ? '1' : '0');
      });
      // Filtro actual
      var fm = document.getElementById('scciFilterModal');
      if (fm) fm.addEventListener('show.bs.modal', function () {
        document.getElementById('scciFilterRuta').value = location.pathname;
        document.getElementById('scciFilterQuery').value = location.search.replace(/^\?/, '');
      });
      // Edición masiva: copiar selección
      var bm = document.getElementById('scciBulkModal');
      if (bm) bm.addEventListener('show.bs.modal', function () {
        var box = document.getElementById('scciBulkIds');
        box.innerHTML = '';
        var sel = document.querySelectorAll('input[name="selected_ids[]"]:checked');
        if (!sel.length) sel = document.querySelectorAll('input[name="ids[]"]:checked');
        sel.forEach(function (c) {
          var i = document.createElement('input');
          i.type = 'hidden'; i.name = 'ids[]'; i.value = c.value;
          box.appendChild(i);
        });
        if (!sel.length) {
          box.innerHTML = '<div class="alert alert-warning small mb-0">Selecciona registros en la lista antes de continuar.</div>';
        }
      });
    </script>
    <script>
      // Web Push con VAPID: suscripción real del dispositivo
      var pushBtn = document.getElementById('scciPushToggle');
      if (pushBtn) pushBtn.addEventListener('click', async function () {
        if (!('Notification' in window) || !('pushManager' in window)) { alert('Este navegador no admite Web Push.'); return; }
        var perm = await Notification.requestPermission();
        if (perm !== 'granted') { alert('Permiso denegado.'); return; }
        try {
          var key = '{{ \App\Services\SettingsService::get('vapid_public', '') }}';
          var reg = await navigator.serviceWorker.ready;
          var sub = await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key });
          var j = sub.toJSON();
          await fetch('{{ route('plataforma.push.subscribe') }}', {
            method: 'POST', headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body: JSON.stringify({endpoint:j.endpoint, p256dh:j.keys.p256dh, auth:j.keys.auth, dispositivo:navigator.userAgent})
          });
          pushBtn.innerHTML = '<i class="fas fa-bell me-2"></i>Push activado';
        } catch (e) { alert('No se pudo activar Web Push: ' + e.message); }
      });
      @auth
      setInterval(async function () {
        if (!('Notification' in window) || Notification.permission !== 'granted') return;
        try {
          var r = await fetch('{{ route('avanzado.notif.count') }}');
          var j = await r.json();
          var last = parseInt(sessionStorage.getItem('scci_last_unread') || j.unread, 10);
          sessionStorage.setItem('scci_last_unread', j.unread);
          if (j.unread > last && navigator.serviceWorker) {
            (await navigator.serviceWorker.ready).showNotification('SCCI · ' + j.unread + ' notificaciones', {
              body: 'Tienes nuevas notificaciones en el sistema.', icon: '{{ asset('images/icon.png') }}'
            });
          }
        } catch (e) {}
      }, 60000);
      @endauth
    </script>
    @if(session('scci_locale') === 'en')
    <script>
    (function(){
      var textos=[];
      var w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);
      var n;
      while((n=w.nextNode())){
        var t=(n.nodeValue||'').trim();
        if(t!=='' && t.length<=60 && /[a-zA-ZÁÉÍÓÚáéíóúÑñ]/.test(t)) textos.push(t);
      }
      document.querySelectorAll('[placeholder],[title],[aria-label],[alt]').forEach(function(el){
        ['placeholder','title','aria-label','alt'].forEach(function(a){
          var v=(el.getAttribute(a)||'').trim();
          if(v!=='' && v.length<=60 && /[a-zA-ZÁÉÍÓÚáéíóúÑñ]/.test(v)) textos.push(v);
        });
      });
      var token=document.querySelector('meta[name="csrf-token"]');
      if(!token || !textos.length) return;
      fetch('{{ route('i18n.collect') }}',{
        method:'POST',
        headers:{'Content-Type':'application/json','X-CSRF-TOKEN':token.getAttribute('content')},
        body:JSON.stringify({textos:Array.from(new Set(textos))})
      }).catch(function(){});
    })();
    </script>
    @endif
    @stack('scripts')
</body>
</html>