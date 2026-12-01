<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AduanaNaviera extends Model
{
    protected $table = 'aduana_navieras';

    protected $fillable = [
        'created_by',
        'updated_by',
        'nombre',
    ];

}
