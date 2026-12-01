<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aprobacion extends Model
{
    protected $table = 'aprobaciones';
    protected $fillable = [
        'modulo', 'referencia_id', 'titulo', 'descripcion', 'solicitado_por',
        'aprobador', 'estado', 'notas', 'resuelto_por', 'resuelto_en',
    ];
    protected $casts = ['resuelto_en' => 'datetime'];

    public function scopePendientes($q)
    {
        return $q->where('estado', 'pendiente');
    }
}
