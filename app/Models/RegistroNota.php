<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistroNota extends Model
{
    protected $table = 'registro_notas';
    protected $fillable = ['tabla', 'registro_id', 'usuario', 'nota', 'archivo'];
}
