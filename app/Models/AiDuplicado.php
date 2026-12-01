<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiDuplicado extends Model
{
    protected $table = 'ai_duplicados';
    protected $fillable = ['tabla','keep_id','delete_id','etiqueta','motivo','datos','estado','revisado_por'];
    protected $casts = ['datos' => 'array'];
    public function scopePendientes($q) { return $q->where('estado','pendiente'); }
}
