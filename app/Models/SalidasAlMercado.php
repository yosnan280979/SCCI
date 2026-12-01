<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalidasAlMercado extends Model
{
    protected $table = 'Proveedores para Salir al Mercado';
    protected $primaryKey = 'Id';
    public $timestamps = false;

    protected $fillable = [
        'Usuario',
        'No Solicitud',
        'añosol',
        'Tipo Producto',
        'Proveedor',
        'Momento',
    ];

    protected $casts = [
        'añosol'  => 'integer',
        'Momento' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'Usuario', 'Usuario');
    }

    public function solicitud()
    {
        return $this->belongsTo(Solicitud::class, 'No Solicitud', 'No Solicitud');
    }

    public function tipoProducto()
    {
        return $this->belongsTo(TipoProducto::class, 'Tipo Producto', 'Id Tipo Producto');
    }

    public function proveedor()
    {
        return $this->belongsTo(Provider::class, 'Proveedor', 'Id Proveedor');
    }

    // ============ Accessors robustos (con fallback al Id) ============

    public function getTipoProductoNombreAttribute()
    {
        if ($this->tipoProducto) {
            return $this->tipoProducto->{'Tipo Producto'};
        }
        $val = $this->{'Tipo Producto'} ?? null;
        if (is_numeric($val)) {
            $tp = \App\Models\TipoProducto::find($val);
            return $tp ? $tp->{'Tipo Producto'} : $val;
        }
        return $val ?? '';
    }

    public function getProveedorNombreAttribute()
    {
        if ($this->proveedor) {
            return $this->proveedor->Proveedor;
        }
        $val = $this->Proveedor ?? null;
        if (is_numeric($val)) {
            $p = \App\Models\Provider::find($val);
            return $p ? $p->Proveedor : $val;
        }
        return $val ?? '';
    }
}