<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoProductoProveedor extends Model
{
    protected $table = 'Tipo Producto vs Proveedor';
    public $incrementing = false;
    public $timestamps = false;

    protected $primaryKey = ['Id Tipo Producto', 'Id Proveedor'];

    protected $fillable = [
        'Id Tipo Producto',
        'Id Proveedor',
        'Datos',
    ];

    public function tipoProducto()
    {
        return $this->belongsTo(TipoProducto::class, 'Id Tipo Producto', 'Id Tipo Producto');
    }

    public function proveedor()
    {
        return $this->belongsTo(Provider::class, 'Id Proveedor', 'Id Proveedor');
    }

    /**
     * Devuelve el valor de la columna "Datos"; si está vacío,
     * construye un resumen con la información de contacto del proveedor
     * (correos y teléfonos disponibles).
     *
     * Uso en vistas: $item->datos_con_fallback
     */
    public function getDatosConFallbackAttribute()
    {
        // 1) Si hay Datos reales, se devuelven tal cual
        if (!empty(trim($this->Datos ?? ''))) {
            return $this->Datos;
        }

        // 2) Si no hay proveedor cargado, mensaje genérico
        if (!$this->proveedor) {
            return 'Sin datos de contacto';
        }

        $prov = $this->proveedor;
        $partes = [];

        // Correos (se omiten vacíos y duplicados)
        $emails = array_filter([
            trim($prov->{'Correo'} ?? ''),
            trim($prov->{'Correo Cuba'} ?? ''),
            trim($prov->{'Correo Cmatriz'} ?? ''),
        ]);
        $emails = array_values(array_unique($emails));
        if (!empty($emails)) {
            $partes[] = '✉ ' . implode(' / ', $emails);
        }

        // Teléfonos (se omiten vacíos y duplicados)
        $telefonos = array_filter([
            trim($prov->{'Telef Cuba'} ?? ''),
            trim($prov->{'Telef Cmatriz'} ?? ''),
        ]);
        $telefonos = array_values(array_unique($telefonos));
        if (!empty($telefonos)) {
            $partes[] = '☎ ' . implode(' / ', $telefonos);
        }

        return !empty($partes) ? implode(' · ', $partes) : 'Sin datos de contacto';
    }

    /**
     * Indica si el registro tiene Datos propios (no fallback).
     * Útil para las vistas y para mostrar el texto en gris cuando es fallback.
     */
    public function getTieneDatosRealesAttribute(): bool
    {
        return !empty(trim($this->Datos ?? ''));
    }
}