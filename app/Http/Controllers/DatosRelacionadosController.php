<?php

namespace App\Http\Controllers;

use App\Support\AduanaCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Conciliación de menús hermanos: salidas, clientes y tipos de producto. */
class DatosRelacionadosController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        $salidas = DB::table('Salidas al Mercado')->count();
        $proveedoresSalir = DB::table('Proveedores para Salir al Mercado')
            ->select(DB::raw('COUNT(DISTINCT `No Solicitud`) n'))->value('n');

        $base = DB::table('Nomenclador Clientes')->pluck('Cliente')->map(fn($v) => AduanaCatalog::norm($v))->all();
        $baseSet = array_flip($base);
        $estatales = DB::table('clientes_estatales')->pluck('nombre_empresa')
            ->map(fn($v) => AduanaCatalog::norm($v))->filter()->unique()->all();
        $aduana = DB::table('aduana_clientes')->pluck('nombre')
            ->map(fn($v) => AduanaCatalog::norm($v))->filter()->unique()->all();
        $fgne = DB::table('clientes_fgne')->pluck('nombre')
            ->map(fn($v) => AduanaCatalog::norm($v))->filter()->unique()->all();
        $nuevosClientes = array_values(array_unique(array_diff(array_merge($estatales, $aduana), $base)));

        $productos = DB::table('Nomenclador Tipos Productos')->count();
        $asignados = DB::table('Nomenclador Tipos Productos')->whereNotNull('Id tipo prodg')->count();
        $generales = DB::table('Tipo Producto General')->count();
        $listaProductos = DB::table('Nomenclador Tipos Productos')->orderBy('Tipo Producto')->get(['Id Tipo Producto','Tipo Producto','Siglas','Id tipo prodg']);
        $listaGenerales = DB::table('Tipo Producto General')->orderBy('Tipo Prod general')->get();

        return view('datos-relacionados', compact(
            'salidas', 'proveedoresSalir', 'nuevosClientes', 'fgne', 'productos',
            'asignados', 'generales', 'listaProductos', 'listaGenerales'
        ));
    }

    public function importarSalidas()
    {
        $n = 0;
        $maxId = (int) DB::table('Salidas al Mercado')->max('Id Salida Mercado');
        $maxNo = (int) DB::table('Salidas al Mercado')->max('No Sal Mer');
        $grupos = DB::table('Proveedores para Salir al Mercado')
            ->select('No Solicitud', 'añosol', 'Usuario', DB::raw('MIN(Momento) primera'))
            ->groupBy('No Solicitud', 'añosol', 'Usuario')->get();
        if (DB::table('Salidas al Mercado')->count() >= $grupos->count()) {
            return back()->with('success', 'El listado de Salidas al Mercado ya está completo.');
        }
        foreach ($grupos as $g) {
            $anio = (int) $g->añosol;
            if ($anio < 1900 || $anio > 2100) $anio = 0;
            $numero = ++$maxNo;
            if (DB::table('Salidas al Mercado')->where('No Sal Mer', $numero)->exists()) continue;
            $especialista = (int) (DB::table('Nomenclador Especialistas')->where('Especialista', $g->Usuario)->value('Id especialista') ?: 0);
            $fecha = $g->primera && strtotime($g->primera) > 0 ? $g->primera : date('Y-m-d H:i:s');
            DB::table('Salidas al Mercado')->insert([
                'Id Salida Mercado' => ++$maxId,
                'No Sal Mer' => $numero,
                'Id Especialista' => $especialista,
                'Año Sal Mer' => $anio,
                'Fecha sal Mer' => $fecha,
                'Fecha pri oferta' => $fecha,
            ]);
            $n++;
        }
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('salidas_mercado', null, 'DatosRelacionadosController', 'Generación/importación de salidas al mercado', ['creadas'=>$n]); } catch (\Throwable $e2) {}
        return back()->with('success', $n . ' salidas al mercado generadas desde el listado de proveedores.');
    }

    public function importarClientes()
    {
        $base = array_flip(DB::table('Nomenclador Clientes')->pluck('Cliente')
            ->map(fn($v) => AduanaCatalog::norm($v))->filter()->all());
        $nombres = [];
        foreach (DB::table('clientes_estatales')->pluck('nombre_empresa') as $v) $nombres[] = trim((string) $v);
        foreach (DB::table('aduana_clientes')->pluck('nombre') as $v) $nombres[] = trim((string) $v);
        $max = (int) DB::table('Nomenclador Clientes')->max('Id Cliente');
        $n = 0;
        foreach (array_unique($nombres) as $nombre) {
            $clave = AduanaCatalog::norm($nombre);
            if ($clave === '' || isset($base[$clave])) continue;
            $base[$clave] = true;
            DB::table('Nomenclador Clientes')->insert([
                'Id Cliente' => ++$max, 'Cliente' => mb_substr($nombre, 0, 50),
                'Bases Presentadas' => 0, 'Fecha Bases' => null,
            ]);
            $n++;
        }
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('clientes', null, 'DatosRelacionadosController', 'Importación de clientes (estatales/aduana → nomenclador)', ['creados'=>$n]); } catch (\Throwable $e2) {}
        return back()->with('success', $n . ' clientes incorporados (empresas estatales y aduana). Se excluyeron personas naturales de FGNE.');
    }

    /** Crea tipos generales derivados de las palabras clave de cada producto. */
    public function generarGenerales()
    {
        $reglas = [
            'CONSTRUCCIÓN Y MATERIALES' => ['CEMENTO', 'MATERIALES P/ LA CONSTRUCCION', 'MATERIAS PRIMAS PARA LA CONSTRUCCION', 'LOSAS', 'PAVIMENTO', 'AZULEJO', 'CERAMICA', 'CERÁMICA', 'MARMOL', 'TRAVERTINO', 'PIEDRA', 'YESO', 'IMPERMEABILIZANTE', 'ASFALTICA', 'PANELERIA', 'CONSTRUCCIONES MODULARES', 'ANDAMIOS', 'ENCOFRADOS', 'REFRACTARIO', 'ABRASIVO', 'AISLAMIENTO', 'JUNTAS', 'EMPOTRAMIENTO HIDRAULICO'],
            'ACERO Y METALES' => ['ACERO', 'HIERRO', 'CHAPA', 'PERFILES', 'VARRILLAS', 'TUBOS', 'ALAMBRES', 'MALLAS', 'LAMINAS', 'LÁMINAS', 'HERRAJES', 'CERRAJERIA', 'TORNILLERIA', 'CARPINTERIA METALICA', 'ASBESTO', 'GRIFERIA'],
            'MAQUINARIA Y REPUESTOS' => ['MAQUINARIA', 'BOMBAS', 'MOTORES', 'ELECTRODOS', 'INSTRUMENTOS', 'HORNOS', 'PLANTAS COMPLETAS', 'BANDAS TRANSPORTADORAS', 'REPUESTO'],
            'ELECTRICIDAD Y ELECTRÓNICA' => ['ELÉCTRICO', 'ELECTRICO', 'LUMINARIAS', 'TOMACORRIENTES', 'ELECTRÓNICA', 'ELECTRONICA', 'INFORMÁTICA', 'INFORMATICA', 'SEGURIDAD', 'CORRIENTES DEBILES', 'SOLARES', 'ENERGIA RENOVABLE', 'FOTOVOLTAICA', 'CCTV'],
            'QUÍMICOS Y PINTURAS' => ['QUÍMICOS', 'QUIMICOS', 'ACEITES', 'LUBRICANTES', 'GASES', 'POLIMEROS', 'VINILOS', 'ACRILICOS', 'ACRÍLICOS', 'ESMALTES', 'PINTURAS', 'LACAS', 'BARNICES'],
            'MADERA, MUEBLES Y VIDRIO' => ['MADERA', 'MUEBLES', 'CARPINTERIA PVC', 'PANEL DE PVC', 'PERFILES DE PVC', 'VIDRIOS', 'VIDRIO', 'ESCAYOLA'],
            'ALIMENTOS' => ['ALIMENTOS'],
            'AUTOMOTRIZ' => ['NEUMATICOS', 'NEUMÁTICOS', 'BATERIAS'],
            'TEXTIL Y EMPAQUE' => ['ZARANDA', 'TELAS METALICAS', 'EMPAQUE', 'EMBALAJE'],
            'FERRETERÍA Y HERRAMIENTAS' => ['FERRETERIA', 'HERRAMIENTAS', 'MANGUERAS', 'RACORES', 'VÁLVULAS', 'VALVULAS', 'VAPOR'],
            'LABORATORIO Y SALUD' => ['LABORATORIO', 'MEDICINALES'],
            'SERVICIOS Y GESTIÓN' => ['CREDITO', 'CONVENIO', 'GESTION'],
        ];

        $productos = DB::table('Nomenclador Tipos Productos')->get(['Id Tipo Producto', 'Tipo Producto', 'Id tipo prodg']);
        $creados = 0; $asignados = 0;
        $maxId = (int) DB::table('Tipo Producto General')->max('IdTipoprodg');
        foreach ($productos as $p) {
            $nombre = mb_strtoupper($p->{'Tipo Producto'}, 'UTF-8');
            $categoria = 'OTROS PRODUCTOS';
            foreach ($reglas as $general => $palabras) {
                foreach ($palabras as $palabra) {
                    if (mb_strpos($nombre, mb_strtoupper($palabra, 'UTF-8')) !== false) { $categoria = $general; break 2; }
                }
            }
            $general = DB::table('Tipo Producto General')->where('Tipo Prod general', $categoria)->first();
            if (!$general) {
                $generalId = ++$maxId;
                DB::table('Tipo Producto General')->insert([
                    'IdTipoprodg' => $generalId, 'Tipo Prod general' => $categoria,
                    'Grupo' => null, 'Arancel CUC' => 0, 'Arancel CUP' => 0,
                ]);
                $creados++;
            } else {
                $generalId = $general->IdTipoprodg;
            }
            if ($p->{'Id tipo prodg'} != $generalId) {
                DB::table('Nomenclador Tipos Productos')->where('Id Tipo Producto', $p->{'Id Tipo Producto'})
                    ->update(['Id tipo prodg' => $generalId]);
                $asignados++;
            }
        }
        return back()->with('success', $creados . ' tipos generales creados y ' . $asignados . ' productos asignados automáticamente.');
    }

    public function crearGeneral(Request $request)
    {
        $v = $request->validate([
            'nombre' => 'required|string|max:150',
            'productos' => 'required|array|min:1',
            'productos.*' => 'integer',
        ]);
        $id = (int) DB::table('Tipo Producto General')->max('IdTipoprodg') + 1;
        DB::table('Tipo Producto General')->insert([
            'IdTipoprodg' => $id, 'Tipo Prod general' => $v['nombre'],
            'Grupo' => null, 'Arancel CUC' => 0, 'Arancel CUP' => 0,
        ]);
        DB::table('Nomenclador Tipos Productos')->whereIn('Id Tipo Producto', $v['productos'])
            ->update(['Id tipo prodg' => $id]);
        return back()->with('success', 'Tipo general creado y ' . count($v['productos']) . ' productos asignados.');
    }
}
