<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsigPorSolic extends Model
{
    use HasFactory;

    protected $table = 'Asig por solic';
    protected $primaryKey = 'Id Solicitud';
    public $incrementing = false; // Si no es autoincremental
    public $timestamps = false;

    protected $fillable = [
        'Id Solicitud',
        'Año finan',
        'Asig MCUC',
        'upsize_ts'
    ];

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'Id Solicitud', 'Id Solicitud');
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