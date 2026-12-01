<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroHistorial extends Model
{
    protected $table = 'registro_historial';
    protected $fillable = ['tabla', 'registro_id', 'usuario', 'accion', 'antes', 'despues'];
}
