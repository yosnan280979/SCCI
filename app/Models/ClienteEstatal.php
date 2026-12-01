<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteEstatal extends Model
{
    protected $table = 'clientes_estatales';

    protected $fillable = [
        'no_cons',
        'no_bases_generales',
        'ministerio',
        'nombre_empresa',
        'codigo_reeup',
        'resolucion_creacion',
        'direccion',
        'telefono',
        'director',
        'resolucion_director',
        'email',
        'cuentas_bancarias',
        'convenios',                 // ← columna real en la BD
        'anio_2020', 'anio_2021', 'anio_2022', 'anio_2023',
        'anio_2024', 'anio_2025', 'anio_2026',
    ];

    public function getNombre()
    {
        return $this->nombre_empresa;
    }
}