<?php

namespace App\Support;

use App\Models\Cliente;
use App\Models\Pais;
use App\Models\Provider;
use App\Models\TipoProducto;
use Illuminate\Support\Facades\DB;

/**
 * Puente entre el modulo de Logistica (Aduana) y los nomencladores del sistema.
 * Los catagogos de clientes, proveedores, paises y productos ya no viven en
 * tablas aduana_*, sino en los nomencladores usados por Clientes y Proveedores.
 */
class AduanaCatalog
{
    /** Variantes conocidas unificadas durante la migracion de catalogos. */
    private const ALIASES = [
        'clientes' => [
            'elite srl' => 'MIPYME ELITE SRL',
            'mergraf surl' => 'MIPYME MERGRAF SURL',
            'electrorok srl' => 'MIPYME ELECTROROK SRL',
            'gao construcciones srl' => 'MIPYMEGAO CONSTRUCCIONES SURL',
            'empresa comercializadora escambray' => 'Comercializadora Escambray',
            'serconst' => 'CNA SERCONST',
            'construcciones reina delgado' => 'MIPYME CONSTRUCCIONES REYNA DELGADO SRL',
            'solifoam srl' => 'MIPYME SOLIFOAM SRL',
            'reyes serviconst surl' => 'MIPYME REYES-SERVICONST SURL',
            'tcp alexey urquiza silva' => 'TCP ALEXEI URQUIZA SILVA',
            'henry fernandez linares' => 'TCP HENRY FERNANDEZ LINARES',
            'corem srl' => 'MIPYME COREM SRL',
            'proyecto pm srl' => 'MIPYME PROYECTO PM SRL',
        ],
        'proveedores' => [
            'remodelaciones caracol' => 'REMODELACIONES CARACOL SA DE CV',
            'fujian trebor trading company ltd' => 'FUJIAN TREBOR TRADING CO',
            'grupo givia inc' => 'Givia Group Inc',
            'global graphic machine' => 'GLOBAL GRAPHIC MACHINES SL',
            'dr accesories srl' => 'DR ACCESSORIES SRL',
            'hi tec caribe sa' => 'HI-TEC CARIBE S.A',
            'zhejian grace import and export' => 'ZHEJIANG GRACE IMPORT& EXPORT CO LTD',
            'zhejiang grace import' => 'ZHEJIANG GRACE IMPORT& EXPORT CO LTD',
            'zhenjiang grace' => 'ZHEJIANG GRACE IMPORT& EXPORT CO LTD',
            'zhejian grace import and export co ltd' => 'ZHEJIANG GRACE IMPORT& EXPORT CO LTD',
            'gurea industrial automotive' => 'GUREA INDUSTRIAL & AUTOMOTIVE EQUIPMENT, S.L.',
            'osbarma srl' => 'OSBARMA SL',
            'hong kong heliora international' => 'Hong Kong Heliora International Co., Limi',
            'honk kong heliora international' => 'Hong Kong Heliora International Co., Limi',
            'decolux' => 'DECOLUX SA',
            'compañia mercantil de las americas' => 'COMPAÑÍA MERCANTIL DE LAS AMERICAS S.A',
            'corecasa mpyd sa' => 'CORECASA MPYD, S.A.',
            'captura aid trade as' => 'CAPTURA AID AND TRADE AS',
            'eurocomermex' => 'Eurocomermex SA',
            'la fuente segovia' => 'LAFUENTE SEGOVIA, S L',
            'global graphic machines' => 'GLOBAL GRAPHIC MACHINES SL',
            'suministros somac sl' => 'SUMINISTROS SOMAC S L',
            'dashr group sl' => 'DASH GROUP SL',
            'dash group sl' => 'DASH GROUP SL',
        ],
        'paises' => [
            'republica dom' => 'Dominicana',
            'rep dominicana' => 'Dominicana',
            'republica dominic' => 'Dominicana',
        ],
        'productos' => [],
    ];

    /** Devuelve el nombre canónico conocido para una variante, si existe. */
    public static function aliasFor(string $catalog, ?string $name): ?string
    {
        $key = self::norm($name);
        return $key === '' ? null : (self::ALIASES[$catalog][$key] ?? null);
    }

    /** Normaliza un nombre para comparar sin acentos, mayusculas ni puntuacion. */
    public static function norm(?string $value): string
    {
        $value = mb_strtolower(trim((string) $value), 'UTF-8');
        $value = strtr($value, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ñ' => 'n', 'ü' => 'u', 'â' => 'a', 'ê' => 'e', 'ô' => 'o',
        ]);
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
        return trim(preg_replace('/\s+/', ' ', $value));
    }

    public static function clientes(): array
    {
        return Cliente::orderBy('Cliente')->pluck('Cliente')->all();
    }

    public static function proveedores(): array
    {
        return Provider::where('Activo', 1)->orderBy('Proveedor')->pluck('Proveedor')->all();
    }

    public static function paises(): array
    {
        return Pais::orderBy('País')->pluck('País')->all();
    }

    public static function productos(): array
    {
        return TipoProducto::orderBy('Tipo Producto')->pluck('Tipo Producto')->all();
    }

    /** Devuelve el nombre exacto del nomenclador, o null si no existe. */
    public static function match(string $catalog, ?string $name): ?string
    {
        $needle = self::norm($name);
        if ($needle === '') {
            return null;
        }
        $needle = self::norm(self::ALIASES[$catalog][$needle] ?? $name);
        [, $column] = self::columns($catalog);
        foreach (self::rows($catalog) as $row) {
            if (self::norm($row->{$column}) === $needle) {
                return $row->{$column};
            }
        }
        return null;
    }

    /** Devuelve el nombre canonico (o el recibido si aún no esta en el catalogo). */
    public static function canonical(string $catalog, ?string $name): ?string
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }
        return self::match($catalog, $name) ?? $name;
    }

    /** Resuelve el ID del nomenclador para un nombre; lo crea si no existe. */
    public static function idFor(string $catalog, ?string $name): ?int
    {
        $name = trim((string) $name);
        if ($name === '') {
            return null;
        }
        [$table, $column, $pk] = self::columns($catalog);
        $name = self::ALIASES[$catalog][self::norm($name)] ?? $name;
        $needle = self::norm($name);

        foreach (self::rows($catalog) as $row) {
            if (self::norm($row->{$column}) === $needle) {
                return (int) $row->{$pk};
            }
        }

        $max = DB::table($table)->max($pk) ?? 0;
        $id = (int) $max + 1;
        $insert = [$pk => $id, $column => $name];
        if ($catalog === 'clientes') {
            $insert['Bases Presentadas'] = 0;
        } elseif ($catalog === 'proveedores') {
            $insert['Activo'] = 1;
            $insert['Oficina Cuba'] = 0;
        }
        DB::table($table)->insert($insert);
        return $id;
    }

    /** Devuelve el nombre asociado a un ID del nomenclador. */
    public static function nameFor(string $catalog, $id): ?string
    {
        if ($id === null || $id === '' || $id === 0 || $id === '0') {
            return null;
        }
        [$table, $column, $pk] = self::columns($catalog);
        return DB::table($table)->where($pk, $id)->value($column);
    }

    private static function rows(string $catalog): array
    {
        [$table, $column, $pk] = self::columns($catalog);
        return DB::table($table)->orderBy($pk)->get()->all();
    }

    private static function columns(string $catalog): array
    {
        return match ($catalog) {
            'clientes'     => ['Nomenclador Clientes', 'Cliente', 'Id Cliente'],
            'proveedores'  => ['Nomenclador Proveedores', 'Proveedor', 'Id Proveedor'],
            'paises'       => ['Nomenclador Paises', 'País', 'Id País'],
            'productos'    => ['Nomenclador Tipos Productos', 'Tipo Producto', 'Id Tipo Producto'],
            default        => throw new \InvalidArgumentException("Catalogo desconocido: {$catalog}"),
        };
    }
}
