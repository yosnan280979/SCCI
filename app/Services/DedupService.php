<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DedupService
{
    public static function norm(?string $v): string
    {
        $v = mb_strtolower(trim((string) $v));
        $v = preg_replace('/\s+/u', ' ', $v) ?? $v;
        $v = str_replace(['á','é','í','ó','ú','ñ','ü'], ['a','e','i','o','u','n','u'], $v);
        return trim($v);
    }

    public static function key(array $parts): string
    {
        return implode('|', array_map(fn($p) => self::norm(is_scalar($p) ? (string) $p : ''), $parts));
    }

    public static function blExists(string $numero, ?string $factura = null): bool
    {
        if (!Schema::hasTable('aduana_bills_of_lading')) return false;
        $q = DB::table('aduana_bills_of_lading')->where('numero', $numero);
        if ($factura !== null && $factura !== '') $q->where('factura_numero', $factura);
        return $q->exists();
    }
}
