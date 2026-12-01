<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiSugerencia extends Model
{
    protected $table = 'ai_sugerencias';

    protected $fillable = [
        'tipo', 'tabla', 'registro_id', 'campo', 'valor_actual',
        'valor_propuesto', 'confianza', 'motivo', 'estado',
        'aplicada_at', 'aplicada_por',
    ];

    protected $casts = [
        'aplicada_at' => 'datetime',
    ];

    public function scopePendientes($q)
    {
        return $q->where('estado', 'pendiente');
    }

    public static function conteoPendientes(): int
    {
        return (int) static::pendientes()->count();
    }
}
