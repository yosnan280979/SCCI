<?php

namespace App\Models;


use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudesProveedores extends Model
{
    use HasFactory;

    protected $table = 'Solicitudes Proveedores';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Id Solicitud',
        'Id Proveedor',
        'Respuesta',
        'Fecha Oferta',
        'Selecionado',
        'Id Ctto',
        'Observaciones',
        'Id Tipo Producto',
        'Id Tipo Respuesta',
        'Fecha Dictec',
    ];

    public function solicitud(): BelongsTo
    {
        return $this->belongsTo(Solicitud::class, 'Id Solicitud', 'Id Solicitud');
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Provider::class, 'Id Proveedor', 'Id Proveedor');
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

    public function getNoSolicitudAttribute() { return $this->nombreDe('Solicitudes', 'Id Solicitud', 'No Solicitud', $this->{'Id Solicitud'}); }
    public function getProveedorNombreAttribute() { return $this->nombreDe('Nomenclador Proveedores', 'Id Proveedor', 'Proveedor', $this->{'Id Proveedor'}); }
    public function getNoCttoAttribute() { return $this->nombreDe('Contratos', 'Id Ctto', 'No Ctto', $this->{'Id Ctto'}); }
    public function getTipoProductoNombreAttribute() { return $this->nombreDe('Nomenclador Tipos Productos', 'Id Tipo Producto', 'Tipo Producto', $this->{'Id Tipo Producto'}); }
    public function getTipoRespuestaNombreAttribute() { return $this->nombreDe('Nomenclador de Tipos de respuestas', 'Id Tipo respuesta', 'Tipo Respuesta', $this->{'Id Tipo Respuesta'}); }
}