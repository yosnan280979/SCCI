<?php

namespace App\Services;

/** Alcance de datos de IA según el área del usuario. */
class AiScopeService
{
    private const MODULOS = [
        1  => ['general','solicitudes','contratos','proveedores','logistica','finanzas','sistema'],
        2  => ['general','solicitudes','contratos','proveedores','logistica'],
        3  => ['general','solicitudes','contratos','proveedores','logistica'],
        4  => ['general','solicitudes','proveedores'],
        5  => ['general','logistica','contratos'],
        6  => ['general','finanzas','contratos'],
        7  => ['general','contratos','proveedores'],
        8  => ['*'],
        9  => ['general'],
        11 => ['general','finanzas','contratos'],
        12 => ['general','productos'],
        13 => ['general','logistica','contratos'],
    ];

    private const TABLAS = [
        1  => ['*'],
        2  => ['Nomenclador Clientes','Nomenclador Proveedores','Nomenclador Paises','Nomenclador Tipos Productos','aduana_bills_of_lading'],
        3  => ['Nomenclador Clientes','Nomenclador Proveedores','Nomenclador Paises','aduana_bills_of_lading'],
        4  => ['Nomenclador Clientes','Nomenclador Proveedores'],
        5  => ['aduana_bills_of_lading','Nomenclador Paises'],
        6  => ['Nomenclador Proveedores','aduana_bills_of_lading'],
        7  => ['Nomenclador Proveedores'],
        8  => ['*'],
        9  => ['Nomenclador Clientes'],
        11 => ['Nomenclador Proveedores','aduana_bills_of_lading'],
        12 => ['Nomenclador Tipos Productos'],
        13 => ['aduana_bills_of_lading','Nomenclador Paises'],
    ];

    public static function modulesFor($user): array
    {
        if (!$user) return ['general'];
        $area = (int) ($user->{'Id Area'} ?? 0);
        return self::MODULOS[$area] ?? ['general'];
    }

    public static function tablesFor($user): array
    {
        if (!$user) return [];
        $area = (int) ($user->{'Id Area'} ?? 0);
        return self::TABLAS[$area] ?? [];
    }

    public static function isAdmin($user): bool
    {
        return (string) ($user->area->Area ?? '') === 'Informatica';
    }
}
