<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AduanaCsvContenedor extends Model
{
    protected $table = 'aduana_csv_contenedores';
    protected $fillable = [
        'report_id','numero','tipo','longitud','categoria','dias','total_dias',
        'organismo','importador','provincia','naviera','bl','ubicacion',
        'transportista','fecha_entrada','fecha_salida','es_critico','es_antiguo',
    ];
    protected $casts = [
        'fecha_entrada' => 'date','fecha_salida' => 'date',
        'es_critico' => 'boolean','es_antiguo' => 'boolean',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(AduanaCsvReport::class, 'report_id');
    }
    public function alertas(): HasMany
    {
        return $this->hasMany(AduanaCsvAlerta::class, 'contenedor_id');
    }
    public function scopeCriticos($q) { return $q->where('es_critico', true); }
    public function scopeAntiguos($q) { return $q->where('es_antiguo', true); }
}
