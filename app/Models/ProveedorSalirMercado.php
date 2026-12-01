<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProveedorSalirMercado extends Model
{

    use \App\Traits\Auditable;
    protected $table = 'Proveedores para Salir al Mercado';

    protected $primaryKey = 'Id';

    /**
     * La columna `Id` NO es auto_increment en la BD, por lo que
     * Eloquent debe incluirla en el INSERT. La asignamos manualmente
     * con booted() a partir del MAX(Id) + 1.
     */
    public $incrementing = false;

    protected $keyType = 'int';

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

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->getKey()) {
                $maxId = static::max('Id') ?? 0;
                $model->{$model->getKeyName()} = $maxId + 1;
            }
        });
    }

    // -----------------------
    // Relaciones
    // -----------------------

    /**
     * ✅ FIX: la columna `Proveedor` guarda el Id (452, 525, ...),
     * por lo que hay que relacionar por `Id Proveedor` (no por nombre).
     */
    public function datosProveedor()
    {
        return $this->belongsTo(\App\Models\Provider::class, 'Proveedor', 'Id Proveedor');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'Usuario', 'Usuario');
    }

    /**
     * ✅ FIX: la columna `Tipo Producto` guarda el Id (18, 19, ...),
     * por lo que hay que relacionar por `Id Tipo Producto`.
     */
    public function tipoProducto()
    {
        return $this->belongsTo(\App\Models\TipoProducto::class, 'Tipo Producto', 'Id Tipo Producto');
    }

    // -----------------------
    // Accessors de presentación
    // -----------------------

    public function getUsuarioDisplayAttribute()
    {
        if ($this->relationLoaded('user') && $this->user) {
            return $this->user->{'Nombre completo'} ?? $this->user->Nombre_completo ?? $this->Usuario;
        }
        return $this->Usuario;
    }

    /**
     * Nombre del Tipo Producto con fallback al Id si la relación falla.
     * Uso en vistas/export: $item->tipo_producto_nombre
     */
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

    /**
     * Nombre del Proveedor con fallback al Id si la relación falla.
     * Uso en vistas/export: $item->proveedor_nombre
     */
    public function getProveedorNombreAttribute()
    {
        if ($this->datosProveedor) {
            return $this->datosProveedor->Proveedor;
        }
        $val = $this->Proveedor ?? null;
        if (is_numeric($val)) {
            $p = \App\Models\Provider::find($val);
            return $p ? $p->Proveedor : $val;
        }
        return $val ?? '';
    }

    public function getTipoProductoDisplayAttribute()
    {
        return $this->tipo_producto_nombre;
    }

    public function contactoProveedorArray()
    {
        if (! $this->relationLoaded('datosProveedor') || ! $this->datosProveedor) {
            return [
                'Correo Cuba'       => null,
                'Dirección Cuba'    => null,
                'Dirección Cmatriz' => null,
                'Correo Cmatriz'    => null,
                'Telef Cuba'        => null,
                'Telef Cmatriz'     => null,
            ];
        }

        $p = $this->datosProveedor;

        return [
            'Correo Cuba'       => $p->{'Correo Cuba'} ?? $p->CorreoCuba ?? null,
            'Dirección Cuba'    => $p->{'Dirección Cuba'} ?? $p->DireccionCuba ?? $p->{'Direccion Cuba'} ?? null,
            'Dirección Cmatriz' => $p->{'Dirección Cmatriz'} ?? $p->DireccionCmatriz ?? null,
            'Correo Cmatriz'    => $p->{'Correo Cmatriz'} ?? $p->CorreoCmatriz ?? null,
            'Telef Cuba'        => $p->{'Telef Cuba'} ?? $p->TelefCuba ?? null,
            'Telef Cmatriz'     => $p->{'Telef Cmatriz'} ?? $p->TelefCmatriz ?? null,
        ];
    }
}