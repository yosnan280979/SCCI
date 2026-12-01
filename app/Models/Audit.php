<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $table = 'audits';
    protected $fillable = [
        'user_id', 'usuario', 'action', 'model_type', 'model_id',
        'old_values', 'new_values', 'ip', 'user_agent',
    ];
    protected $casts = ['old_values' => 'array', 'new_values' => 'array'];
}
