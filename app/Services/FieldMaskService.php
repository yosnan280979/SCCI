<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Oculta campos sensibles según el rol del usuario. */
class FieldMaskService
{
    private const SENSIBLES = ['Correo', 'email', 'E-mail', 'Valor', 'Valor USD', 'Valor CUC', 'PWD', 'Telefono', 'Teléfono'];

    public static function visible(string $campo, $user = null): bool
    {
        $user ??= auth()->user();
        if (!$user) return false;
        if (AiScopeService::isAdmin($user)) return true;
        $rol = (string) ($user->userType->{'Tipo Usuario'} ?? '');
        $fila = DB::table('field_permissions')->where('rol', $rol)->where('campo', $campo)->first();
        return $fila ? (bool) $fila->visible : !in_array($campo, self::SENSIBLES, true);
    }

    public static function show($valor, string $campo, $user = null): string
    {
        if ($valor === null || $valor === '') return '';
        if (!self::visible($campo, $user)) return '••••';
        return is_scalar($valor) ? (string) $valor : json_encode($valor, JSON_UNESCAPED_UNICODE);
    }
}
