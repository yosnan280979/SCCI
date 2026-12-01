<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'Nomenclador Clientes';
    protected $primaryKey = 'Id Cliente';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'Cliente', 'Bases Presentadas', 'Fecha Bases', 'OSDE',
    ];

    public function osde()
    {
        return $this->belongsTo(OSDE::class, 'Id OSDE', 'Id Osde');
    }

    public function getNombre()
    {
        return $this->Cliente;
    }
}