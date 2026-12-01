<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archivo extends Model
{
    protected $table = 'documents';
    protected $fillable = [
        'nombre', 'ruta', 'mime', 'size', 'modulo',
        'documentable_type', 'documentable_id', 'uploaded_by',
    ];

    public function documentable()
    {
        return $this->morphTo();
    }
}
