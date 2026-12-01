<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Support\AduanaCatalog;

class AduanaBillOfLading extends Model
{
    use SoftDeletes;

    protected $table = 'aduana_bills_of_lading';

    protected $fillable = [
        'mes_reporte',
        'numero',
        'c_bl',
        'naviera',
        'transitaria',
        'transitaria_exterior',
        'puerto_carga',
        'pais_origen',
        'flete',
        'seguro_proveedor',
        'seguro_imeco',
        'puerto_descarga',
        'fecha_embarque',
        'fecha_descarga',
        'd_dev',
        'd_rect',
        'p_aduana',
        'c_b',
        'cliente_id',
        'proveedor_id',
        'area_id',
        'user_id',
        'created_by',
        'updated_by',
        'programa',
        'especialista',
        'producto',
        'factura_numero',
        'valor_factura',
        'moneda',
        'contrato',
        'registro_vua',
        'fecha_registro_vua',
        'documentos_vua',
        'fecha_recepcion_doc',
        'fecha_levante',
        'fecha_habilitado',
        'fecha_entreguese',
        'fecha_extraccion',
        'observaciones',
        'tiene_errores',
        'servicios',
        'arancel',
        'arancel_usd',
        'registro_vua_numero',
        'prestacion',
        'lev',
        'alerta',
    ];

    protected $casts = [
        'fecha_embarque' => 'datetime',
        'fecha_descarga' => 'datetime',
        'd_dev' => 'datetime',
        'd_rect' => 'datetime',
        'p_aduana' => 'datetime',
        'fecha_registro_vua' => 'datetime',
        'fecha_recepcion_doc' => 'datetime',
        'fecha_levante' => 'datetime',
        'fecha_habilitado' => 'datetime',
        'fecha_entreguese' => 'datetime',
        'fecha_extraccion' => 'datetime',
    ];


    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'Id Cliente');
    }

    public function proveedor()
    {
        return $this->belongsTo(Provider::class, 'proveedor_id', 'Id Proveedor');
    }


    public function getAreaNombreAttribute()
    {
        return \App\Models\Area::where('Id Area', $this->area_id)->value('Area') ?? $this->area_id;
    }

    public function getEspecialistaNombreAttribute()
    {
        return $this->especialista ?: '-';
    }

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

    public function getClienteNombreAttribute()
    {
        return AduanaCatalog::nameFor('clientes', $this->{'cliente_id'}) ?? '-';
    }

    public function getProveedorNombreAttribute()
    {
        return AduanaCatalog::nameFor('proveedores', $this->{'proveedor_id'}) ?? '-';
    }
}
