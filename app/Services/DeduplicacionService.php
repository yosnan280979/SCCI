<?php

namespace App\Services;

use App\Models\AiDuplicado;
use App\Support\AduanaCatalog;
use Illuminate\Support\Facades\DB;

/** Detecta y fusiona duplicados de catálogos y contratos con revisión previa. */
class DeduplicacionService
{
    private const CONFIG = [
        ['Nomenclador Clientes', 'Cliente', 'Id Cliente', 'clientes'],
        ['Nomenclador Proveedores', 'Proveedor', 'Id Proveedor', 'proveedores'],
        ['Contratos', 'No Ctto', 'Id Ctto', null],
    ];

    private const REFS = [
        'Nomenclador Clientes' => [
            ['Contratos Suministro','Id Cliente'], ['Solicitudes','Id Cliente'],
        ],
        'Nomenclador Proveedores' => [
            ['Contratos','Id Proveedor'], ['Datos Bancos Proveedores','Id proveedor'],
            ['Datos Personal  Extranjero','Id proveedor'], ['Datos Personal Cubano','Id proveedor'],
            ['Doc por Proveedor','Id Proveedor'], ['Paises vs Proveedores','Id proveedor'],
            ['Proveedor vs DITEC','Id Proveedor'], ['Proveedores vs Emp Imp','Id proveedor'],
            ['Proveedores vs Marcas','Id proveedor'], ['Solicitudes Proveedores','Id Proveedor'],
            ['Tipo Producto vs Proveedor','Id Proveedor'],
        ],
        'Contratos' => [
            ['Datos SOE','Id Ctto'], ['Descripcion Contrato','Id Ctto'],
            ['sol ctto','Id Ctto'], ['Solicitudes Proveedores','Id Ctto'],
        ],
    ];

    public function analyze(): array
    {
        $nuevas = 0;
        foreach (self::CONFIG as [$tabla,$col,$pk,$catalogo]) {
            try { $nuevas += $this->porNombre($tabla,$col,$pk); } catch (\Throwable $e) {}
            if ($catalogo) {
                try { $nuevas += $this->porAlias($tabla,$col,$pk,$catalogo); } catch (\Throwable $e) {}
            }
        }
        return ['nuevas'=>$nuevas,'pendientes'=>AiDuplicado::pendientes()->count()];
    }

    private function porNombre(string $tabla,string $col,string $pk): int
    {
        $grupos=[];
        foreach (DB::table($tabla)->select($pk,$col)->orderBy($pk)->get() as $r) {
            $k=AduanaCatalog::norm($r->{$col});
            if($k!=='') $grupos[$k][]=$r;
        }
        $n=0;
        foreach ($grupos as $rows) {
            if(count($rows)<2) continue;
            $keep=$rows[0];
            foreach(array_slice($rows,1) as $dup){
                $n += (int)$this->proponer($tabla,$keep->{$pk},$dup->{$pk},
                    (string)$dup->{$col}, 'Nombre duplicado exacto/normalizado de ID '.$keep->{$pk});
            }
        }
        return $n;
    }

    private function porAlias(string $tabla,string $col,string $pk,string $catalogo): int
    {
        $n=0;
        foreach (DB::table($tabla)->select($pk,$col)->get() as $r) {
            $alias=AduanaCatalog::aliasFor($catalogo,$r->{$col});
            if(!$alias) continue;
            $keep=DB::table($tabla)->where($col,$alias)->orderBy($pk)->first();
            if($keep && $keep->{$pk} != $r->{$pk}){
                $n += (int)$this->proponer($tabla,$keep->{$pk},$r->{$pk},
                    (string)$r->{$col}, 'Variante conocida → '.$alias.' (ID '.$keep->{$pk}.')');
            }
        }
        return $n;
    }

    private function proponer(string $tabla,$keep,$delete,string $etiqueta,string $motivo): bool
    {
        if(AiDuplicado::where('tabla',$tabla)->where('delete_id',$delete)->exists()) return false;
        AiDuplicado::create([
            'tabla'=>$tabla,'keep_id'=>(int)$keep,'delete_id'=>(int)$delete,
            'etiqueta'=>mb_substr($etiqueta,0,250),'motivo'=>$motivo,
            'datos'=>[],'estado'=>'pendiente',
        ]);
        return true;
    }

    public function fusionar(array $ids,string $usuario): array
    {
        $ok=0;$errores=[];
        foreach($ids as $id){
            $d=AiDuplicado::find($id);
            if(!$d || $d->estado!=='pendiente') continue;
            try{
                DB::transaction(function() use($d,$usuario){
                    $pk=$this->pk($d->tabla);
                    $fila=DB::table($d->tabla)->where($pk,$d->delete_id)->first();
                    if(!$fila) throw new \RuntimeException('El registro ya no existe');
                    $ref=[];
                    foreach(self::REFS[$d->tabla] ?? [] as [$tabla,$col]){
                        try{
                            $n=DB::table($tabla)->where($col,$d->delete_id)->update([$col=>$d->keep_id]);
                            if($n) $ref[]="$tabla.$col: $n";
                        }catch(\Throwable $e){
                            throw new \RuntimeException("No se pudo reasignar $tabla.$col: ".$e->getMessage());
                        }
                    }
                    DB::table($d->tabla)->where($pk,$d->delete_id)->delete();
                    $d->update([
                        'estado'=>'fusionado','revisado_por'=>request()->user()?->Usuario ?? $usuario,
                        'datos'=>['fila_eliminada'=>$this->limpiar((array)$fila),'referencias_actualizadas'=>$ref],
                    ]);
                });
                $ok++;
            }catch(\Throwable $e){
                $d->update(['estado'=>'error','motivo'=>mb_substr($e->getMessage(),0,500)]);
                $errores[]='ID '.$id.': '.mb_substr($e->getMessage(),0,120);
            }
        }
        return ['fusionados'=>$ok,'errores'=>$errores];
    }

    public function rechazar(array $ids,string $usuario): int
    {
        $n=0;
        foreach($ids as $id){
            $d=AiDuplicado::find($id);
            if($d && $d->estado==='pendiente'){
                $d->update(['estado'=>'rechazado','revisado_por'=>$usuario]);$n++;
            }
        }
        return $n;
    }

    private function limpiar($v)
    {
        if (is_array($v)) return array_map([$this,'limpiar'], $v);
        if (is_string($v)) return json_decode(json_encode($v, JSON_INVALID_UTF8_SUBSTITUTE), true);
        return $v;
    }

    private function pk(string $tabla): string
    {
        foreach(self::CONFIG as $c) if($c[0]===$tabla) return $c[2];
        throw new \RuntimeException('Tabla no soportada: '.$tabla);
    }
}
