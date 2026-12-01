<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AduanaContenedor extends Model
{
    use SoftDeletes;

    protected $table = 'aduana_contenedores';

    protected $fillable = [
        'numero',
        'tipo',
        'cubicaje',
        'peso',
        'estado',
        'canal_aduana',
        'bill_of_lading_id',
        'area_id',
        'user_id',
        'created_by',
        'updated_by',
        'c_c',
        'fecha_arribo',
        'fecha_recepcion_doc',
        'fecha_entrega_cliente',
        'fecha_extraccion',
        'fecha_devolucion_vacio',
    ];

    protected $casts = [
        'fecha_arribo' => 'datetime',
        'fecha_recepcion_doc' => 'datetime',
        'fecha_entrega_cliente' => 'datetime',
        'fecha_extraccion' => 'datetime',
        'fecha_devolucion_vacio' => 'datetime',
    ];


    public function billOfLading()
    {
        return $this->belongsTo(AduanaBillOfLading::class, 'bill_of_lading_id');
    }


    public function getAreaNombreAttribute()
    {
        return \App\Models\Area::where('Id Area', $this->area_id)->value('Area') ?? $this->area_id;
    }

    public const TIPOS = [
        'DV' => "20' Standard",
        'HC' => "40' High Cube",
        'RF' => 'Refrigerado',
    ];
    public const ESTADOS = [
        'EN_TRANSITO' => 'En Tránsito',
        'DESCARGADO'  => 'Descargado',
        'HABILITADO'  => 'Habilitado',
        'EXTRAIDO'    => 'Extraído',
        'DEVUELTO'    => 'Devuelto',
        'EN_AFORO'    => 'En Aforo',
        'RETENIDO'    => 'Retenido',
    ];
    public const CANALES = ['VERDE' => 'Verde', 'NARANJA' => 'Naranja', 'ROJO' => 'Rojo'];
    public const PROGRAMAS = ['TERCERO', 'VIVIENDA', 'COPACCE', 'GEICON', 'CONSIGNACIÓN'];

    private function nombreDe(string $table, string $pk, string $col, $valor)
    {
        if ($valor === null || $valor === '' || $valor === 0 || $valor === '0') return '-';
        static $cache = [];
        $key = $table . '|' . $valor;
        if (!array_key_exists($key, $cache)) {
            $cache[$key] = DB::table($table)->where($pk, $valor)->value($col) ?: $valor;
        }
        return (string) $cache[$key];
    }

    public function getBlNumeroAttribute()
    {
        return $this->nombreDe('aduana_bills_of_lading', 'id', 'numero', $this->{'bill_of_lading_id'});
    }
}
