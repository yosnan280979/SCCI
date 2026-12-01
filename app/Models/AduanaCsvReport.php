<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AduanaCsvReport extends Model
{
    use SoftDeletes;

    protected $table = 'aduana_csv_reports';
    protected $fillable = [
        'fecha_reporte','nombre_archivo','datos_raw','total_terminal',
        'total_no_devueltos','total_extraidos','total_recepciones',
        'total_criticos','estadisticas','user_id',
    ];
    protected $casts = ['datos_raw' => 'array', 'estadisticas' => 'array'];

    public function contenedores(): HasMany
    {
        return $this->hasMany(AduanaCsvContenedor::class, 'report_id');
    }

    public function alertas(): HasMany
    {
        return $this->hasMany(AduanaCsvAlerta::class, 'report_id');
    }
}
