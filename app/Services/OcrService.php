<?php

namespace App\Services;

use App\Support\AduanaCatalog;

/** OCR local con Tesseract: extrae campos de B/L y facturas. */
class OcrService
{
    private const MESES = [
        'ENERO','FEBRERO','MARZO','ABRIL','MAYO','JUNIO','JULIO',
        'AGOSTO','SEPTIEMBRE','OCTUBRE','NOVIEMBRE','DICIEMBRE',
    ];

    public function available(): bool
    {
        return (bool) trim((string) shell_exec('command -v tesseract 2>/dev/null'));
    }

    public function extract(string $file): array
    {
        $mime = mime_content_type($file) ?: '';
        $image = $file;
        $tmp = null;

        if (str_contains($mime, 'pdf')) {
            $tmp = sys_get_temp_dir() . '/scci_ocr_' . uniqid();
            exec('pdftoppm -f 1 -l 1 -r 200 -png -singlefile ' . escapeshellarg($file) . ' ' . escapeshellarg($tmp) . ' 2>/dev/null');
            $image = $tmp . '.png';
        }

        $text = '';
        $cmd = 'tesseract ' . escapeshellarg($image) . ' stdout -l spa+eng --psm 6 2>/dev/null';
        $text = (string) shell_exec($cmd);
        if ($tmp) @unlink($tmp . '.png');

        return [
            'texto' => mb_convert_encoding($text, 'UTF-8', 'UTF-8'),
            'campos' => $this->parse($text),
        ];
    }

    private function parse(string $text): array
    {
        $t = preg_replace('/\r/', '', $text);
        $t = str_replace(["\t"], ' ', $t);
        $upper = mb_strtoupper($t, 'UTF-8');
        $f = [];

        $pick = function (array $patterns) use ($upper): ?string {
            foreach ($patterns as $p) {
                if (preg_match($p, $upper, $m)) {
                    $v = trim(preg_replace('/\s+/', ' ', $m[1]));
                    if ($v !== '' && strlen($v) < 160) return $v;
                }
            }
            return null;
        };

        // Número de B/L
        $f['numero'] = $pick([
            '/(?:B[\/ ]?L|BILL OF LADING|BL)[^A-Z0-9]{0,12}([A-Z0-9][A-Z0-9\-\/]{5,})/',
            '/N[UÚ]MERO\s+(?:DE\s+)?B[\/ ]?L[^A-Z0-9]{0,10}([A-Z0-9][A-Z0-9\-\/]{5,})/',
        ]);

        // Mes del reporte
        foreach (self::MESES as $mes) {
            if (preg_match('/\b' . $mes . '\b/u', $upper)) { $f['mes_reporte'] = $mes; break; }
        }

        $f['naviera'] = $pick(['/NAVIERA[:\s]+([A-Z0-9 .\/&\-]{3,60})/']);
        $f['puerto_carga'] = $pick(['/PUERTO\s+DE\s+CARGA[:\s]+([A-Z0-9 .,\-]{3,40})/']);
        $f['puerto_descarga'] = $pick(['/PUERTO\s+DE\s+DESCARGA[:\s]+([A-Z0-9 .,\-]{3,40})/']);
        $f['pais_origen'] = $pick(['/PA[IÍ]S\s+(?:DE\s+)?ORIGEN[:\s]+([A-Z0-9 .\-]{3,40})/']);
        $f['producto'] = $pick(['/PRODUCTO[:\s]+([A-Z0-9 .\/&\-]{3,80})/']);
        $f['cliente_nombre'] = $pick(['/CLIENTE[:\s]+([A-Z0-9 .\/&\-]{3,80})/']);
        $f['proveedor_nombre'] = $pick(['/PROVEEDOR[:\s]+([A-Z0-9 .\/&\-]{3,80})/']);
        $f['factura_numero'] = $pick(['/(?:FACTURA|INVOICE)[^A-Z0-9]{0,8}([A-Z0-9\-\/]{3,30})/']);
        $f['valor_factura'] = $pick(['/(?:VALOR\s+FACTURA|TOTAL\s+FACTURA|IMPORTE)[:\s\$]*([\d.,]+)/']);

        foreach (['fecha_embarque' => 'EMBARQUE', 'fecha_descarga' => 'DESCARGA'] as $key => $label) {
            $v = $pick(['/' . $label . '[^0-9]{0,12}(\d{1,4}[\-\/]\d{1,2}[\-\/]\d{1,4})/']);
            if ($v) $f[$key] = $this->fecha($v);
        }

        // Normalización contra los nomencladores (evita cargar nombres nuevos con errores de OCR)
        foreach (['pais_origen' => 'paises', 'producto' => 'productos', 'cliente_nombre' => 'clientes', 'proveedor_nombre' => 'proveedores'] as $campo => $catalogo) {
            if (!empty($f[$campo])) {
                $f[$campo] = AduanaCatalog::match($catalogo, $f[$campo]) ?? $f[$campo];
            }
        }
        if (isset($f['valor_factura'])) {
            $f['valor_factura'] = str_replace(',', '.', preg_replace('/[^\d.,]/', '', $f['valor_factura']));
        }

        return array_filter($f, fn($v) => $v !== null && $v !== '');
    }

    private function fecha(string $v): string
    {
        $p = preg_split('/[\-\/]/', $v);
        if (count($p) === 3) {
            if (strlen($p[0]) === 4) return sprintf('%s-%02d-%02d', $p[0], (int)$p[1], (int)$p[2]);
            if ((int)$p[2] > 31) return sprintf('%s-%02d-%02d', $p[2], (int)$p[1], (int)$p[0]);
            return sprintf('%s-%02d-%02d', $p[2], (int)$p[0], (int)$p[1]);
        }
        return $v;
    }
}
