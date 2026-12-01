<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserNotificationPref extends Model
{
    protected $table = 'user_notification_prefs';
    protected $fillable = ['user_id', 'evento', 'inapp', 'email'];
    protected $casts = ['inapp' => 'boolean', 'email' => 'boolean'];

    public static function eventos(): array
    {
        return [
            'alertas' => 'Anomalías y alertas de IA',
            'vencimientos' => 'Vencimientos de CC y contratos',
            'sugerencias' => 'Correcciones automáticas aplicadas',
            'solicitudes' => 'Cambios en solicitudes',
            'contratos' => 'Cambios en contratos',
            'logistica' => 'Arribos y estados de contenedores',
        ];
    }
}
