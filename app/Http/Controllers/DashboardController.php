<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\AiScopeService;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $totales = [
                'solicitudes' => $this->getCount('Solicitudes'),
                'contratos'   => $this->getCount('Contratos'),
                'proveedores' => $this->getCount('Nomenclador Proveedores'),
                'usuarios'    => $this->getCount('Nomenclador Usuarios'),
                'asignaciones'=> $this->getCount('Asig por solic'),
                'logistica'   => $this->getCount('aduana_contenedores'),
                'ditec'       => $this->getCount('DITEC'),
                'clientes'    => $this->getCount('Nomenclador Clientes'),
                'finanzas'    => $this->getCount('Pagos por el Cliente'),
                'operaciones' => $this->getCount('Proveedores para Salir al Mercado'),
            ];

            // Alcance por área: los módulos fuera del ámbito del usuario se muestran en 0
            $modulos = AiScopeService::modulesFor(auth()->user());
            $mapa = [
                'solicitudes'=>'solicitudes','contratos'=>'contratos','proveedores'=>'proveedores',
                'logistica'=>'logistica','clientes'=>'clientes','finanzas'=>'finanzas',
                'usuarios'=>'general','asignaciones'=>'general','ditec'=>'general','operaciones'=>'general',
            ];
            if (!AiScopeService::isAdmin(auth()->user()) && !in_array('*',$modulos,true)) {
                foreach ($mapa as $clave=>$modulo) {
                    if (!in_array($modulo,$modulos,true)) $totales[$clave]=0;
                }
            }

            $vencimientosUrgentes = DB::table('Nomenclador Proveedores')
                ->whereNotNull('Vigencia CC')
                ->whereDate('Vigencia CC', '<=', now()->addDays(30))
                ->count();
            if (!AiScopeService::isAdmin(auth()->user()) && !in_array('*',$modulos,true)
                && !in_array('proveedores',$modulos,true)) $vencimientosUrgentes = 0;

            $solicitudesRecientes = $this->getRecentSolicitudes();
            $contratosRecientes   = $this->getRecentContratos();

            Log::info('Dashboard cargado correctamente', [
                'solicitudes' => $totales['solicitudes'],
                'contratos'   => $totales['contratos']
            ]);

            return view('dashboard', compact(
                'totales',
                'solicitudesRecientes',
                'contratosRecientes',
                'vencimientosUrgentes'
            ));

        } catch (\Exception $e) {
            Log::error('Error en DashboardController: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            $totales = array_fill_keys([
                'solicitudes', 'contratos', 'proveedores', 'usuarios',
                'asignaciones', 'logistica', 'ditec', 'clientes',
                'finanzas', 'operaciones'
            ], 0);

            return view('dashboard', [
                'totales'               => $totales,
                'solicitudesRecientes'  => collect(),
                'contratosRecientes'    => collect()
            ]);
        }
    }

    private function getCount($tableName)
    {
        try {
            // Usar DB::raw con sintaxis de escape correcta para nombres con espacios
            return DB::table($tableName)->count();
        } catch (\Exception $e) {
            Log::warning("Error contando tabla {$tableName}: " . $e->getMessage());
            return 0;
        }
    }

    private function getRecentSolicitudes()
    {
        try {
            return DB::table('Solicitudes')
                ->join('Nomenclador Especialistas', 'Solicitudes.Id Especialista', '=', 'Nomenclador Especialistas.Id especialista')
                ->select(
                    'Solicitudes.Id Solicitud',
                    'Solicitudes.No Solicitud',
                    'Solicitudes.Fecha Solicitud',
                    'Nomenclador Especialistas.Especialista'
                )
                ->orderBy('Solicitudes.Fecha Solicitud', 'desc')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            Log::warning("Error obteniendo solicitudes recientes: " . $e->getMessage());
            return collect();
        }
    }

    private function getRecentContratos()
    {
        try {
            return DB::table('Contratos')
                ->join('Nomenclador Proveedores', 'Contratos.Id Proveedor', '=', 'Nomenclador Proveedores.Id Proveedor')
                ->select(
                    'Contratos.Id Ctto',
                    'Contratos.No Ctto',
                    'Contratos.Id Proveedor',
                    'Contratos.Valor Ctto CUC',
                    'Nomenclador Proveedores.Proveedor'
                )
                ->orderBy('Contratos.Id Ctto', 'desc')
                ->take(5)
                ->get();
        } catch (\Exception $e) {
            Log::warning("Error obteniendo contratos recientes: " . $e->getMessage());
            return collect();
        }
    }
}