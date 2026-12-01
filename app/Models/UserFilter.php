<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFilter extends Model
{
    protected $table = 'user_filters';
    protected $fillable = ['user_id', 'ruta', 'nombre', 'query_string'];
}
