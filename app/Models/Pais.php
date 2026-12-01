<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pais extends Model
{
    protected $table = 'Nomenclador Paises';
    protected $primaryKey = 'Id País';
    protected $keyType = 'int';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'Id País',
        'País'
    ];

    /**
     * Relación con DITEC
     */
    public function ditecs(): HasMany
    {
        return $this->hasMany(DITEC::class, 'Id Pais', 'Id País');
    }

    /**
     * Relación con proveedores (en Nomenclador Proveedores)
     */
    public function proveedores(): HasMany
    {
        return $this->hasMany(Provider::class, 'Id País', 'Id País');
    }

    /**
     * Relación muchos a muchos con proveedores (pivote Paises vs Proveedores)
     */
    public function proveedoresOficinas(): BelongsToMany
    {
        return $this->belongsToMany(
            Provider::class,
            'Paises vs Proveedores',
            'Id Pais',
            'Id Proveedor'
        )->withPivot('Oficina');
    }

    /**
     * Relación con bancos (Nomenclador de Bancos)
     */
    public function bancos(): HasMany
    {
        return $this->hasMany(Banco::class, 'Id Pais', 'Id País');
    }
}