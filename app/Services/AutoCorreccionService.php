<?php

namespace App\Services;

use App\Models\AiSugerencia;
use App\Support\AduanaCatalog;
use Illuminate\Support\Facades\DB;

/** Genera propuestas de corrección de datos y las aplica solo bajo revisión. */
class AutoCorreccionService
{
    private const PK = [
        'Nomenclador Clientes'      => 'Id Cliente',
        'Nomenclador Proveedores'   => 'Id Proveedor',
        'Nomenclador Paises'        => 'Id País',
        'Nomenclador Tipos Productos' => 'Id Tipo Producto',
        'aduana_bills_of_lading'    => 'id',
    ];

    private const CATALOGOS = [
        ['Nomenclador Clientes', 'Cliente', 'clientes'],
        ['Nomenclador Proveedores', 'Proveedor', 'proveedores'],
        ['Nomenclador Paises', 'País', 'paises'],
        ['Nomenclador Tipos Productos', 'Tipo Producto', 'productos'],
    ];

    /** Solo estas correcciones se pueden aplicar sin revisión humana. */
    private const AUTO_TIPOS = ['alias', 'normalizar_bl', 'completar_bl', 'fechas_bl'];
    private const AUTO_CONFIANZA = 90;

    public function analyze(): array
    {
        $n = 0;
        $n += $this->duplicadosPorAlias();
        $n += $this->normalizarBLCampos();
        $n += $this->completarBLCampos();
        $n += $this->fechasBLCoherentes();
        return [
            'nuevas' => $n,
            'pendientes' => AiSugerencia::conteoPendientes(),
        ];
    }

    private function proponer(string $tipo, string $tabla, $id, string $campo, $actual, $propuesto, int $confianza, string $motivo): bool
    {
        if ((string) $actual === (string) $propuesto) return false;
        $existe = AiSugerencia::where('tipo', $tipo)
            ->where('tabla', $tabla)
            ->where('registro_id', $id)
            ->where('campo', $campo)
            ->first();
        if ($existe) {
            if ($existe->estado === 'pendiente') return false;
            // El problema reapareció: reactivamos la propuesta con la nueva regla.
            if ((string) $existe->valor_actual === (string) $actual) {
                $existe->update([
                    'valor_propuesto' => $propuesto,
                    'confianza' => $confianza,
                    'motivo' => $motivo,
                    'estado' => 'pendiente',
                    'aplicada_at' => null,
                    'aplicada_por' => null,
                ]);
                return true;
            }
            return false;
        }
        AiSugerencia::create([
            'tipo' => $tipo, 'tabla' => $tabla, 'registro_id' => $id,
            'campo' => $campo, 'valor_actual' => $actual,
            'valor_propuesto' => $propuesto, 'confianza' => $confianza,
            'motivo' => $motivo, 'estado' => 'pendiente',
        ]);
        return true;
    }

    private function duplicadosPorAlias(): int
    {
        $n = 0;
        foreach (self::CATALOGOS as [$tabla, $col, $catalogo]) {
            $pk = self::PK[$tabla];
            $rows = DB::table($tabla)->orderBy($pk)->get([$pk, $col]);

            // Agrupar por nombre normalizado para detectar duplicados exactos
            $grupos = [];
            foreach ($rows as $r) {
                $k = AduanaCatalog::norm($r->{$col});
                if ($k === '') continue;
                $grupos[$k][] = $r;
            }
            foreach ($grupos as $grupo) {
                if (count($grupo) < 2) continue;
                $canonico = $grupo[0]->{$col};
                foreach (array_slice($grupo, 1) as $r) {
                    $n += (int) $this->proponer(
                        'duplicado', $tabla, $r->{$pk}, $col,
                        $r->{$col}, $canonico, 95,
                        'Nombre duplicado: coincide con "' . $canonico . '"'
                    );
                }
            }

            // Alias conocidos (REPUBLICA DOM. -> Dominicana, OSBARMA SRL -> OSBARMA SL, ...)
            foreach ($rows as $r) {
                $alias = AduanaCatalog::aliasFor($catalogo, $r->{$col});
                if ($alias) {
                    $n += (int) $this->proponer(
                        'alias', $tabla, $r->{$pk}, $col,
                        $r->{$col}, $alias, 90,
                        'Variante conocida unificada al nombre canónico'
                    );
                }
            }
        }
        return $n;
    }

    private function normalizarBLCampos(): int
    {
        $n = 0;
        $rows = DB::table('aduana_bills_of_lading')
            ->select('id', 'numero', 'pais_origen', 'producto')->get();
        foreach ($rows as $r) {
            foreach (['pais_origen' => 'paises', 'producto' => 'productos'] as $campo => $catalogo) {
                $valor = trim((string) ($r->{$campo} ?? ''));
                if ($valor === '') continue;
                $canonico = AduanaCatalog::match($catalogo, $valor);
                if ($canonico && $canonico !== $valor) {
                    $n += (int) $this->proponer(
                        'normalizar_bl', 'aduana_bills_of_lading', $r->id, $campo,
                        $valor, $canonico, 85,
                        'Normalización al nombre del nomenclador (' . ($r->numero ?: 'B/L #' . $r->id) . ')'
                    );
                }
            }
        }
        return $n;
    }

    /** Completa campos obligatorios vacíos usando fuentes confiables del sistema. */
    private function completarBLCampos(): int
    {
        $n = 0;
        $rows = DB::table('aduana_bills_of_lading')
            ->select('id', 'numero', 'proveedor_id', 'pais_origen')
            ->where(function ($q) {
                $q->whereNull('pais_origen')->orWhere('pais_origen', '');
            })->get();

        foreach ($rows as $r) {
            $origen = null;
            if ($r->proveedor_id) {
                $origen = DB::table('aduana_proveedores')->where('id', $r->proveedor_id)->value('pais');
            }
            if (!$origen) {
                $origen = DB::table('aduana_bills_of_lading')
                    ->where('proveedor_id', $r->proveedor_id)
                    ->whereNotNull('pais_origen')->where('pais_origen', '<>', '')
                    ->value('pais_origen');
            }
            $canonico = $origen ? AduanaCatalog::match('paises', $origen) : null;
            if (!$canonico) continue;
            $n += (int) $this->proponer(
                'completar_bl', 'aduana_bills_of_lading', $r->id, 'pais_origen',
                $r->pais_origen, $canonico, 95,
                'País de origen inferido del proveedor / otros B/L (' . ($r->numero ?: '#' . $r->id) . ')'
            );
        }
        return $n;
    }

    private function fechasBLCoherentes(): int
    {
        $n = 0;
        $rows = DB::table('aduana_bills_of_lading')
            ->select('id', 'numero', 'fecha_embarque', 'fecha_descarga')
            ->whereNotNull('fecha_embarque')->whereNotNull('fecha_descarga')
            ->whereColumn('fecha_descarga', '<', 'fecha_embarque')->get();
        foreach ($rows as $r) {
            $embarque = \Carbon\Carbon::parse($r->fecha_embarque)->startOfDay();
            $descarga = \Carbon\Carbon::parse($r->fecha_descarga)->startOfDay();
            $ajustada = (clone $descarga)->addYear();
            $dias = $ajustada->diffInDays($embarque);

            // Error de año es el caso más frecuente (ej. 2025-01-02 → 2026-01-02).
            if ($ajustada->greaterThanOrEqualTo($embarque) && $dias <= 180) {
                $n += (int) $this->proponer(
                    'fechas_bl', 'aduana_bills_of_lading', $r->id, 'fecha_descarga',
                    $r->fecha_descarga, $ajustada->toDateString(), 92,
                    'La descarga era anterior al embarque; se corrige el año (' . ($r->numero ?: '#' . $r->id) . ')'
                );
            } else {
                $n += (int) $this->proponer(
                    'fechas_bl', 'aduana_bills_of_lading', $r->id, 'fecha_descarga',
                    $r->fecha_descarga, $embarque->toDateString(), 70,
                    'La descarga es anterior al embarque; se propone igualarla al embarque (' . ($r->numero ?: '#' . $r->id) . ')'
                );
            }
        }
        return $n;
    }

    /** Aplica sin revisión solo las propuestas seguras y de alta confianza. */
    public function applyAutomaticas(string $usuario): array
    {
        $ids = AiSugerencia::pendientes()
            ->whereIn('tipo', self::AUTO_TIPOS)
            ->where('confianza', '>=', self::AUTO_CONFIANZA)
            ->pluck('id')->all();
        $r = $this->apply($ids, $usuario);
        $r['evaluadas'] = count($ids);
        return $r;
    }

    public function apply(array $ids, string $usuario): array
    {
        $ok = 0; $omitidas = 0;
        foreach ($ids as $id) {
            $s = AiSugerencia::find($id);
            if (!$s || $s->estado !== 'pendiente') { $omitidas++; continue; }
            $pk = self::PK[$s->tabla] ?? null;
            if (!$pk) { $omitidas++; continue; }

            $actual = DB::table($s->tabla)->where($pk, $s->registro_id)->value($s->campo);
            if ((string) $actual !== (string) $s->valor_actual) { $omitidas++; continue; }

            DB::table($s->tabla)->where($pk, $s->registro_id)->update([
                $s->campo => $s->valor_propuesto,
            ]);
            $s->update([
                'estado' => 'aplicada',
                'aplicada_at' => now(),
                'aplicada_por' => $usuario,
            ]);
            $ok++;
        }
        return ['aplicadas' => $ok, 'omitidas' => $omitidas];
    }

    public function reject(array $ids, string $usuario): int
    {
        $n = 0;
        foreach ($ids as $id) {
            $s = AiSugerencia::find($id);
            if ($s && $s->estado === 'pendiente') {
                $s->update(['estado' => 'rechazada', 'aplicada_por' => $usuario, 'aplicada_at' => now()]);
                $n++;
            }
        }
        return $n;
    }
}
