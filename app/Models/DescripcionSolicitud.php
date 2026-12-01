<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DescripcionSolicitud extends Model
{
    use HasFactory;

    protected $table = 'Descripcion Solicitud';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Id Solicitud',
        'Producto',
        'UM',
        'Cantidad',
        'Precio CUC',
        'Precio Mon Prov',
        'Id Moneda',
        'upsize_ts'
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'Id Solicitud', 'Id Solicitud');
    }

    public function moneda()
    {
        return $this->belongsTo(Currency::class, 'Id Moneda', 'Id Moneda');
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

    public function getNoSolicitudAttribute()
    {
        return $this->nombreDe('Solicitudes', 'Id Solicitud', 'No Solicitud', $this->{'Id Solicitud'});
    }
}