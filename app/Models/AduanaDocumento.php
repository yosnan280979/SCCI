<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AduanaDocumento extends Model
{
    protected $table = 'aduana_documentos';

    protected $fillable = [
        'documentable_type',
        'documentable_id',
        'nombre_original',
        'nombre_guardado',
        'ruta',
        'tipo_mime',
        'tamaño',
        'user_id',
    ];

}
