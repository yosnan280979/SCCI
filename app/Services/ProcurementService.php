<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Órdenes de compra, recepciones, matching de facturas y evaluación de ofertas. */
class ProcurementService
{
    public function crearOrden(array $d, string $usuario): int
    {
        $items = $d['items'] ?? [];
        $total = 0;
        foreach ($items as $i) $total += (float) ($i['cantidad'] ?? 0) * (float) ($i['precio'] ?? 0);
        $numero = 'OC-' . date('Y') . '-' . str_pad((string) ((int) DB::table('scci_purchase_orders')->max('id') + 1), 5, '0', STR_PAD_LEFT);
        $id = DB::table('scci_purchase_orders')->insertGetId([
            'numero' => $numero, 'solicitud_id' => $d['solicitud_id'] ?? null,
            'contrato_id' => $d['contrato_id'] ?? null, 'proveedor_id' => $d['proveedor_id'] ?? null,
            'fecha' => $d['fecha'] ?? now()->toDateString(), 'moneda' => $d['moneda'] ?? 'CUC',
            'total' => round($total, 2), 'notas' => $d['notas'] ?? ($usuario . ' · creada desde SCCI'),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ($items as $i) {
            DB::table('scci_po_items')->insert([
                'po_id' => $id, 'producto' => mb_substr((string) ($i['producto'] ?? ''), 0, 200),
                'cantidad' => (float) ($i['cantidad'] ?? 0), 'precio' => (float) ($i['precio'] ?? 0),
                'unidad' => $i['unidad'] ?? null, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        return $id;
    }

    public function recibir(array $d): int
    {
        $id = DB::table('scci_goods_receipts')->insertGetId([
            'po_id' => $d['po_id'], 'fecha' => $d['fecha'] ?? now()->toDateString(),
            'recibido_por' => $d['recibido_por'] ?? null, 'notas' => $d['notas'] ?? null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ($d['items'] ?? [] as $poItem => $cantidad) {
            DB::table('scci_gr_items')->insert([
                'receipt_id' => $id, 'po_item_id' => (int) $poItem, 'cantidad' => (float) $cantidad,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        DB::table('scci_purchase_orders')->where('id', $d['po_id'])->update([
            'estado' => 'recibida', 'updated_at' => now(),
        ]);
        return $id;
    }

    /** Matching 2/3 vías. Tolerancia por defecto: 1% del valor de la OC. */
    public function matching(int $invoiceId, float $toleranciaPct = 1.0): array
    {
        $inv = DB::table('scci_invoices')->find($invoiceId);
        if (!$inv) return ['estado' => 'error', 'mensaje' => 'Factura no encontrada'];
        $po = $inv->po_id ? DB::table('scci_purchase_orders')->find($inv->po_id) : null;
        $recibido = (float) ($po
            ? DB::table('scci_gr_items')->join('scci_goods_receipts', 'scci_gr_items.receipt_id', '=', 'scci_goods_receipts.id')
                ->where('scci_goods_receipts.po_id', $po->id)
                ->join('scci_po_items', 'scci_gr_items.po_item_id', '=', 'scci_po_items.id')
                ->selectRaw('SUM(scci_gr_items.cantidad * scci_po_items.precio) as total')->value('total')
            : 0);
        $ordenado = (float) ($po->total ?? 0);
        $facturado = (float) $inv->valor;
        $base = $recibido > 0 ? $recibido : $ordenado;
        $tolerancia = max(1.0, $base * $toleranciaPct / 100);
        $diferencia = round($facturado - $base, 2);
        $ok = abs($diferencia) <= $tolerancia;
        DB::table('scci_invoices')->where('id', $invoiceId)->update([
            'estado' => $ok ? 'conciliada' : 'excepcion', 'updated_at' => now(),
        ]);
        DB::table('scci_invoice_exceptions')->where('invoice_id', $invoiceId)
            ->where('estado', 'pendiente')->update(['estado' => 'cerrada', 'updated_at' => now()]);
        if (!$ok) {
            DB::table('scci_invoice_exceptions')->insert([
                'invoice_id' => $invoiceId,
                'tipo' => $recibido > 0 ? 'Diferencia 3 vías' : 'Diferencia 2 vías',
                'diferencia' => $diferencia, 'estado' => 'pendiente',
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        return ['estado' => $ok ? 'conciliada' : 'excepcion', 'ordenado' => $ordenado,
            'recibido' => round($recibido, 2), 'facturado' => $facturado, 'diferencia' => $diferencia];
    }

    /** Puntaje: precio 40, plazo 20, calidad 20, riesgo 20. */
    public function evaluarOfertas(int $eventId): array
    {
        $bids = DB::table('scci_rfq_bids')->where('event_id', $eventId)->get();
        if ($bids->isEmpty()) return [];
        $min = (float) $bids->min('precio');
        $ganador = null; $mejor = -1;
        foreach ($bids as $b) {
            $precio = (float) $b->precio;
            $puntaje = $precio > 0 ? round(($min / $precio) * 40 +
                min(20, ((int) $b->plazo_dias > 0 ? 20 / max(1, (int) $b->plazo_dias) * 10 : 10)) +
                ((int) $b->calidad / 100) * 20 + (1 - (int) $b->riesgo / 100) * 20, 2) : 0;
            DB::table('scci_rfq_bids')->where('id', $b->id)->update([
                'puntaje' => $puntaje, 'ganador' => false, 'updated_at' => now(),
            ]);
            if ($puntaje > $mejor) { $mejor = $puntaje; $ganador = $b->id; }
        }
        DB::table('scci_rfq_bids')->where('id', $ganador)->update(['ganador' => true]);
        DB::table('scci_rfq_events')->where('id', $eventId)->update(['estado' => 'adjudicado', 'updated_at' => now()]);
        return ['ganador_id' => $ganador, 'puntaje' => $mejor];
    }
}
