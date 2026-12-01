<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatosPersonalExtranjero extends Model
{
    use HasFactory;

    protected $table = 'Datos Personal  Extranjero';
    protected $primaryKey = 'Id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'Id',
        'Id proveedor',
        'Funcionario extranjero',
        'Telef',
        'Email',
        'Activo',
        'Cargo',
        'Permiso de Trabajo',
        'Id pais',
        'Fecha Vencimiento',
        'Firmante',
        'Escnot',
        'Aprot',
        'Fechavenpod',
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

    // Relación
    public function proveedor()
    {
        return $this->belongsTo(Provider::class, 'Id proveedor', 'Id Proveedor');
    }
}