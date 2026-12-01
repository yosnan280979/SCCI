<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DatosPersonalCubano extends Model
{
    protected $table = 'Datos Personal Cubano';
    protected $primaryKey = 'Id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'Id',
        'Id proveedor',
        'Funcionario cubano',
        'telef',
        'Email',
        'Carnet Acorec',
        'Vigencia',
        'Activo',
        'Id Tipo Ctto',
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

    // Mutadores para truncar
    public function setFuncionarioCubanoAttribute($value)
    {
        $this->attributes['Funcionario cubano'] = $value ? substr($value, 0, 255) : null;
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['Email'] = $value ? substr($value, 0, 255) : null;
    }

    public function setCarnetAcorecAttribute($value)
    {
        $this->attributes['Carnet Acorec'] = $value ? substr($value, 0, 50) : null;
    }

    public function setTelefAttribute($value)
    {
        $this->attributes['telef'] = $value ? substr($value, 0, 50) : null;
    }

    // Relaciones
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class, 'Id proveedor', 'Id Proveedor');
    }

    public function tipoCtto(): BelongsTo
    {
        return $this->belongsTo(TipoCttoCubano::class, 'Id Tipo Ctto', 'Id Tipo Ctto');
    }

    public function scopeActivo($query, $activo = true)
    {
        return $query->where('Activo', $activo);
    }
}