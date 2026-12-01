<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AduanaPuertoCarga extends Model
{
    protected $table = 'aduana_puertos_carga';

    protected $fillable = [
        'created_by',
        'updated_by',
        'nombre',
    ];

}
