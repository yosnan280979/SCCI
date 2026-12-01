<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AduanaCsvAlerta extends Model
{
    protected $table = 'aduana_csv_alertas';
    protected $fillable = [
        'contenedor_id','report_id','tipo','mensaje','nivel','leida','fecha_alerta',
    ];
    protected $casts = ['leida' => 'boolean', 'fecha_alerta' => 'datetime'];

    public function contenedor(): BelongsTo
    {
        return $this->belongsTo(AduanaCsvContenedor::class, 'contenedor_id');
    }
    public function report(): BelongsTo
    {
        return $this->belongsTo(AduanaCsvReport::class, 'report_id');
    }
}
