<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    protected $table      = 'Nomenclador Proveedores';
    protected $primaryKey = 'Id Proveedor';
    public $incrementing  = false;
    protected $keyType    = 'int';
    public $timestamps    = false;

    protected $fillable = [
        'No Exp',
        'Proveedor',
        'País',
        'Activo',
        'Correo',
        'Codigo MINCEX',
        'Fecha CC',
        'Id Tipo Prov',
        'Oficina Cuba',
        'Correo Cuba',
        'Direccion Cuba',
        'Direccion Cmatriz',
        'Correo Cmatriz',
        'Telef Cuba',
        'Telef Cmatriz',
        'Fax Cuba',
        'Fax Cmatriz',
        'Productos',
        'Id Tipo Producto',
        'Vigencia CC',
        'No registro CC',
        'Siglas',
        'Logo',
        'Sitio Web',
        'Fecha Fundacion',
        'Capital Social',
        'Id Moneda',
        'Codigo Postal Cmatriz',
        'Codigo Postal Cuba',
        'Registro Mercantil',
        'Fecha RM',
        'Fecha V RM',
        'Region Cmatriz',
        'Ciudad cmatriz',
        'No Esc Cons',
        'Fecha Esc Cons',
        'Notario',
        'Fecha confa1',
        'Fecha aval BCuba',
        'Fecha aval Bext',
        'Año ultbalance',
        'Fecha alta comite',
        'Acta alta comite',
        'Acuerdo alta comite',
        'Fecha alta consejo',
        'Acta alta consejo',
        'Acuerdo alta consejo',
        'Fecha baja consejo',
        'Acta baja consejo',
        'Acuerdo baja consejo',
        'temp Observ',
    ];

    protected $casts = [
        'Activo'              => 'boolean',
        'Oficina Cuba'        => 'boolean',
        'Logo'                => 'boolean',
        'Fecha CC'            => 'datetime',
        'Vigencia CC'         => 'datetime',
        'Fecha Fundacion'     => 'datetime',
        'Fecha RM'            => 'datetime',
        'Fecha V RM'          => 'datetime',
        'Fecha Esc Cons'      => 'datetime',
        'Fecha confa1'        => 'datetime',
        'Fecha aval BCuba'    => 'datetime',
        'Fecha aval Bext'     => 'datetime',
        'Fecha alta comite'   => 'datetime',
        'Fecha alta consejo'  => 'datetime',
        'Fecha baja consejo'  => 'datetime',
        'Capital Social'      => 'decimal:2',
        'Año ultbalance'      => 'integer',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->getKey()) {
                $maxId = static::max('Id Proveedor') ?? 0;
                $model->{$model->getKeyName()} = $maxId + 1;
            }
        });
    }

    // ========== MUTADORES PARA TRUNCAR ==========

    public function setSiglasAttribute($value)
    {
        $this->attributes['Siglas'] = $value ? substr($value, 0, 10) : null;
    }

    public function setNoEscConsAttribute($value)
    {
        $this->attributes['No Esc Cons'] = $value ? substr($value, 0, 50) : null;
    }

    public function setNotarioAttribute($value)
    {
        $this->attributes['Notario'] = $value ? substr($value, 0, 50) : null;
    }

    public function setActaAltaComiteAttribute($value)
    {
        $this->attributes['Acta alta comite'] = $value ? substr($value, 0, 255) : null;
    }

    public function setNoRegistroCcAttribute($value)
    {
        $this->attributes['No registro CC'] = $value ? substr($value, 0, 255) : null;
    }

    public function setDireccionCubaAttribute($value)
    {
        $this->attributes['Direccion Cuba'] = $value ? substr($value, 0, 500) : null;
    }

    public function setDireccionCmatrizAttribute($value)
    {
        $this->attributes['Direccion Cmatriz'] = $value ? substr($value, 0, 500) : null;
    }

    public function setTempObservAttribute($value)
    {
        $this->attributes['temp Observ'] = $value ? substr($value, 0, 250) : null;
    }

    // ========== MAPEO DE CAMPOS ==========

    public static function dbColumnMap()
    {
        return [
            'no_exp'                => 'No Exp',
            'proveedor'             => 'Proveedor',
            'pais'                  => 'País',
            'activo'                => 'Activo',
            'correo'                => 'Correo',
            'codigo_mincex'         => 'Codigo MINCEX',
            'fecha_cc'              => 'Fecha CC',
            'id_tipo_prov'          => 'Id Tipo Prov',
            'oficina_cuba'          => 'Oficina Cuba',
            'correo_cuba'           => 'Correo Cuba',
            'direccion_cuba'        => 'Direccion Cuba',
            'direccion_cmatriz'     => 'Direccion Cmatriz',
            'correo_cmatriz'        => 'Correo Cmatriz',
            'telef_cuba'            => 'Telef Cuba',
            'telef_cmatriz'         => 'Telef Cmatriz',
            'fax_cuba'              => 'Fax Cuba',
            'fax_cmatriz'           => 'Fax Cmatriz',
            'productos'             => 'Productos',
            'id_tipo_producto'      => 'Id Tipo Producto',
            'vigencia_cc'           => 'Vigencia CC',
            'no_registro_cc'        => 'No registro CC',
            'siglas'                => 'Siglas',
            'logo'                  => 'Logo',
            'sitio_web'             => 'Sitio Web',
            'fecha_fundacion'       => 'Fecha Fundacion',
            'capital_social'        => 'Capital Social',
            'id_moneda'             => 'Id Moneda',
            'codigo_postal_cmatriz' => 'Codigo Postal Cmatriz',
            'codigo_postal_cuba'    => 'Codigo Postal Cuba',
            'registro_mercantil'    => 'Registro Mercantil',
            'fecha_rm'              => 'Fecha RM',
            'fecha_v_rm'            => 'Fecha V RM',
            'region_cmatriz'        => 'Region Cmatriz',
            'ciudad_cmatriz'        => 'Ciudad cmatriz',
            'no_esc_cons'           => 'No Esc Cons',
            'fecha_esc_cons'        => 'Fecha Esc Cons',
            'notario'               => 'Notario',
            'fecha_confa1'          => 'Fecha confa1',
            'fecha_aval_bcuba'      => 'Fecha aval BCuba',
            'fecha_aval_bext'       => 'Fecha aval Bext',
            'ano_ultbalance'        => 'Año ultbalance',
            'fecha_alta_comite'     => 'Fecha alta comite',
            'acta_alta_comite'      => 'Acta alta comite',
            'acuerdo_alta_comite'   => 'Acuerdo alta comite',
            'fecha_alta_consejo'    => 'Fecha alta consejo',
            'acta_alta_consejo'     => 'Acta alta consejo',
            'acuerdo_alta_consejo'  => 'Acuerdo alta consejo',
            'fecha_baja_consejo'    => 'Fecha baja consejo',
            'acta_baja_consejo'     => 'Acta baja consejo',
            'acuerdo_baja_consejo'  => 'Acuerdo baja consejo',
            'temp_observ'           => 'temp Observ',
        ];
    }

    public static function mapToDbColumns(array $data)
    {
        $map    = self::dbColumnMap();
        $result = [];
        foreach ($data as $key => $value) {
            if (isset($map[$key])) {
                $result[$map[$key]] = $value;
            }
        }
        return $result;
    }

    // ========== RELACIONES ==========

    /**
     * Relación con la tabla de países.
     * Ajusta la clase y las llaves si tu modelo se llama distinto.
     */
    public function pais()
    {
        return $this->belongsTo(Pais::class, 'País', 'Id País');
    }

    /**
     * Relación con la tabla de tipos de proveedor.
     * Ajusta la clase y las llaves si tu modelo se llama distinto.
     */
    public function tipoProveedor()
    {
        return $this->belongsTo(TipoProveedor::class, 'Id Tipo Prov', 'Id Tipo Prov');
    }

    public function tipoProducto()
    {
        return $this->belongsTo(TipoProducto::class, 'Id Tipo Producto', 'Id Tipo Producto');
    }

    public function datosPersonalCubano()
    {
        return $this->hasMany(DatosPersonalCubano::class, 'Id proveedor', 'Id Proveedor');
    }

    public function datosPersonalExtranjero()
    {
        return $this->hasMany(DatosPersonalExtranjero::class, 'Id proveedor', 'Id Proveedor');
    }

    // ========== ACCESORES ==========

    public function getCargosCubanosAttribute()
    {
        return $this->datosPersonalCubano
            ->pluck('Funcionario cubano')
            ->filter()
            ->implode(', ');
    }

    public function getCargosExtranjerosAttribute()
    {
        return $this->datosPersonalExtranjero
            ->pluck('Cargo')
            ->filter()
            ->implode(', ');
    }
}