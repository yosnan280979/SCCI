<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAlerta extends Model
{
    protected $table = 'ai_alertas';

    protected $fillable = [
        'tipo', 'severidad', 'modulo', 'referencia_id',
        'titulo', 'mensaje', 'datos', 'creado_por', 'resolucion',
        'resuelto_por', 'resuelto_en', 'leida',
    ];

    protected $casts = [
        'datos' => 'array',
        'leida' => 'boolean',
        'resuelto_en' => 'datetime',
    ];

    public function scopeAbiertas($q)
    {
        return $q->where('leida', false);
    }

    public static function conteoAbiertas(): int
    {
        return (int) static::abiertas()->count();
    }

    public function puedeArreglar($user): bool
    {
        if (!$user) return false;
        if (\App\Services\AiScopeService::isAdmin($user)) return true;
        return $this->creado_por !== null && $this->creado_por === ($user->Usuario ?? null);
    }

    public function estaResuelta(): bool
    {
        return $this->resolucion !== null && $this->resolucion !== '';
    }
}
