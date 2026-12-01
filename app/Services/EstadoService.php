<?php

namespace App\Services;

/** Transiciones permitidas por módulo. Se aplican antes de escribir la bitácora. */
class EstadoService
{
    private const MAPA = [
        'contratos' => [
            'pendiente' => ['en_revision', 'aprobado', 'rechazado'],
            'en_revision' => ['aprobado', 'rechazado'],
            'aprobado' => ['firmado', 'en_ejecucion', 'cancelado'],
            'firmado' => ['en_ejecucion', 'cancelado'],
            'en_ejecucion' => ['concluido', 'cancelado'],
            'concluido' => [],
            'cancelado' => [],
            'rechazado' => ['pendiente'],
        ],
        'solicitudes' => [
            'borrador' => ['en_revision', 'enviada'],
            'enviada' => ['en_revision', 'rechazada'],
            'en_revision' => ['aprobada', 'rechazada'],
            'aprobada' => ['en_contratacion', 'concluida'],
            'en_contratacion' => ['concluida', 'cancelada'],
            'concluida' => [],
            'rechazada' => ['borrador'],
            'cancelada' => [],
        ],
        'logistica' => [
            'EN_TRANSITO' => ['DESCARGADO', 'EN_AFORO', 'RETENIDO'],
            'EN_AFORO' => ['DESCARGADO', 'RETENIDO'],
            'RETENIDO' => ['DESCARGADO', 'EN_AFORO'],
            'DESCARGADO' => ['HABILITADO', 'EXTRAIDO'],
            'HABILITADO' => ['EXTRAIDO', 'ENTREGADO'],
            'EXTRAIDO' => ['DEVUELTO', 'ENTREGADO'],
            'ENTREGADO' => [],
            'DEVUELTO' => [],
        ],
    ];

    public static function modulos(): array
    {
        return array_keys(self::MAPA);
    }

    public static function siguientes(string $modulo, ?string $actual): array
    {
        if ($actual === null || $actual === '') {
            return array_keys(self::MAPA[$modulo] ?? []);
        }
        return self::MAPA[$modulo][$actual] ?? [];
    }

    public static function permitida(string $modulo, ?string $actual, string $nuevo): bool
    {
        if ($actual === null || $actual === '') return true;
        return in_array($nuevo, self::siguientes($modulo, $actual), true);
    }
}
