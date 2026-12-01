<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClienteFgne extends Model
{
    protected $table = 'clientes_fgne';

    protected $fillable = [
        'no_registro', 'fgne_codigo', 'nombre', 'codigo_nit', 'objeto_social',
        'direccion', 'telefonos', 'email', 'cuenta_mn', 'cuenta_usd', 'cuenta_mlc',
        'sucursal_banco', 'representacion', 'ci_representante', 'ficha',
        'actualiz_fecha', 'actualiz_fecha2', 'bases_generales', 'fecha_referencia',
        'actualizacion_referencia', 'actualizacion_referencia2',
        'ctto_consignacion', 'fecha_ctto_consignacion', 'ctto_in_bond', 'fecha_ctto_in_bond',
    ];

    public function getNombre()
    {
        return $this->nombre;
    }
}