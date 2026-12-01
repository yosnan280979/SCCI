<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Configuración adjustable desde la interfaz, con valores por defecto. */
class SettingsService
{
    public const DEFAULTS = [
        'pwd_min_length' => 8,
        'pwd_require_upper' => 1,
        'pwd_require_digit' => 1,
        'pwd_require_symbol' => 0,
        'pwd_expire_days' => 90,
        'pwd_history_count' => 5,
        'security_alerts' => 1,
        'webhook_retries' => 3,
        'glosario_enabled' => 1,
    ];

    public static function get(string $clave, $default = null)
    {
        $v = DB::table('scci_settings')->where('clave', $clave)->value('valor');
        if ($v === null) return self::DEFAULTS[$clave] ?? $default;
        return is_numeric($v) ? $v + 0 : $v;
    }

    public static function all(): array
    {
        $out = self::DEFAULTS;
        foreach (DB::table('scci_settings')->get() as $r) $out[$r->clave] = $r->valor;
        return $out;
    }

    public static function set(string $clave, $valor): void
    {
        DB::table('scci_settings')->updateOrInsert(['clave' => $clave], [
            'valor' => (string) $valor, 'updated_at' => now(), 'created_at' => now(),
        ]);
    }
}
