<?php

namespace App\Services;

class AduanaCsvReportParser
{
    /**
     * Parsea el archivo "Contenedores en la Terminal [Diario]"
     * Devuelve un array de contenedores con campos: numero, dias, organismo, importador, ubicacion, etc.
     */
    public function parseTerminal(array $lines)
    {
        $contenedores = [];
        $currentOrganismo = '';
        $currentImportador = '';
        $inContenedorSection = false;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Detectar Organismo: "Organismo: BIOCUBAFARMA;..."
            if (strpos($line, 'Organismo:') === 0) {
                $parts = explode(';', $line);
                $currentOrganismo = trim(str_replace('Organismo:', '', $parts[0]));
                continue;
            }

            // Detectar Importador: "Importador: ...;Total..."
            if (strpos($line, 'Importador:') === 0) {
                $parts = explode(';', $line);
                $importadorPart = trim(str_replace('Importador:', '', $parts[0]));
                // A veces el nombre del importador tiene una flecha "->"
                $currentImportador = $this->extractImportador($importadorPart);
                continue;
            }

            // Detectar encabezado de contenedor
            if (strpos($line, 'Contenedor;Días;Origen;Días sin DM;') === 0) {
                $inContenedorSection = true;
                continue;
            }

            // Si estamos en sección de contenedores y la línea comienza con un número de contenedor (formato: XXXX...)
            if ($inContenedorSection && preg_match('/^[A-Z]{4}\d{7}/', $line)) {
                $fields = explode(';', $line);
                // Campos esperados: Contenedor;Días;Origen;Días sin DM;Cabotaje;Patio;No. BL;No. Manifiesto;Tipo;Longitud;Naviera;Habilitado;Ubicación;Liberado BL House;Fecha transferencia;Bloqueado;Peso;Liberado BL Master
                if (count($fields) >= 12) {
                    $contenedores[] = [
                        'numero' => trim($fields[0]),
                        'dias' => (int) trim($fields[1]),
                        'origen' => trim($fields[2] ?? ''),
                        'dias_sin_dm' => (int) trim($fields[3] ?? 0),
                        'patio' => trim($fields[5] ?? ''),
                        'bl' => trim($fields[6] ?? ''),
                        'manifiesto' => trim($fields[7] ?? ''),
                        'tipo' => trim($fields[8] ?? ''),
                        'longitud' => (int) trim($fields[9] ?? 0),
                        'naviera' => trim($fields[10] ?? ''),
                        'habilitado' => trim($fields[11] ?? ''),
                        'ubicacion' => trim($fields[12] ?? ''),
                        'peso' => (float) trim(str_replace(',', '', $fields[16] ?? 0)),
                        'organismo' => $currentOrganismo,
                        'importador' => $currentImportador,
                    ];
                }
                continue;
            }

            // Reiniciar sección cuando aparece otro encabezado
            if (strpos($line, 'Organismo:') === 0 || strpos($line, 'Importador:') === 0) {
                $inContenedorSection = false;
            }
        }

        return $contenedores;
    }

    /**
     * Parsea el archivo "Contenedores no Devueltos día calendario"
     */
    public function parseNoDevueltos(array $lines)
    {
        $contenedores = [];
        $headers = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            // Saltar líneas con comillas o encabezados no relevantes
            if (strpos($line, 'Contenedor;Días en Puerto;Días Extraido;Total Días;') === 0) {
                $headers = explode(';', $line);
                continue;
            }

            if ($headers && preg_match('/^[A-Z]{4}\d{7}/', $line)) {
                $fields = explode(';', $line);
                if (count($fields) >= 5) {
                    $contenedores[] = [
                        'numero' => trim($fields[0]),
                        'dias_puerto' => (int) trim($fields[1]),
                        'dias_extraido' => (int) trim($fields[2]),
                        'total_dias' => (int) trim($fields[3]),
                        'fecha_entrada' => trim($fields[4] ?? ''),
                        'fecha_salida' => trim($fields[5] ?? ''),
                        'provincia' => trim($fields[6] ?? ''),
                        'importador' => trim($fields[7] ?? ''),
                        'organismo' => trim($fields[8] ?? ''),
                        'manifiesto' => trim($fields[9] ?? ''),
                        'bl' => trim($fields[10] ?? ''),
                        'transportista' => trim($fields[11] ?? ''),
                        'camion' => trim($fields[12] ?? ''),
                        'longitud' => (int) trim($fields[13] ?? 0),
                        'tipo' => trim($fields[14] ?? ''),
                        'conductor' => trim($fields[15] ?? ''),
                        'naviera' => trim($fields[16] ?? ''),
                    ];
                }
            }
        }

        return $contenedores;
    }

    /**
     * Parsea el archivo "Extracción día calendario"
     */
    public function parseExtraidos(array $lines)
    {
        $contenedores = [];
        $currentOrganismo = '';
        $currentImportador = '';
        $headers = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (strpos($line, 'Organismo:') === 0) {
                $parts = explode(';', $line);
                $currentOrganismo = trim(str_replace('Organismo:', '', $parts[0]));
                continue;
            }

            if (strpos($line, 'Exportador:') === 0) {
                $parts = explode(';', $line);
                $exportadorPart = trim(str_replace('Exportador:', '', $parts[0]));
                $currentImportador = $this->extractImportador($exportadorPart);
                continue;
            }

            if (strpos($line, 'Contenedor;BL;Tipo;Longitud;Entrada;Salida;Días;') === 0) {
                $headers = explode(';', $line);
                continue;
            }

            if ($headers && preg_match('/^[A-Z]{4}\d{7}/', $line)) {
                $fields = explode(';', $line);
                if (count($fields) >= 7) {
                    $contenedores[] = [
                        'numero' => trim($fields[0]),
                        'bl' => trim($fields[1] ?? ''),
                        'tipo' => trim($fields[2] ?? ''),
                        'longitud' => (int) trim($fields[3] ?? 0),
                        'fecha_entrada' => trim($fields[4] ?? ''),
                        'fecha_salida' => trim($fields[5] ?? ''),
                        'dias' => (int) trim($fields[6] ?? 0),
                        'transportista' => trim($fields[7] ?? ''),
                        'camion' => trim($fields[8] ?? ''),
                        'provincia' => trim($fields[9] ?? ''),
                        'organismo' => $currentOrganismo,
                        'importador' => $currentImportador,
                    ];
                }
            }
        }

        return $contenedores;
    }

    /**
     * Parsea el archivo "Extracción día calendario vacíos"
     */
    public function parseExtraidosVacios(array $lines)
    {
        $contenedores = [];
        $currentOrganismo = '';
        $currentImportador = '';
        $headers = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (strpos($line, 'Organismo:') === 0) {
                $parts = explode(';', $line);
                $currentOrganismo = trim(str_replace('Organismo:', '', $parts[0]));
                continue;
            }

            if (strpos($line, 'Exportador:') === 0) {
                $parts = explode(';', $line);
                $exportadorPart = trim(str_replace('Exportador:', '', $parts[0]));
                $currentImportador = $this->extractImportador($exportadorPart);
                continue;
            }

            if (strpos($line, 'Contenedor;Tipo;Longitud;Entrada;Salida;Días;') === 0) {
                $headers = explode(';', $line);
                continue;
            }

            if ($headers && preg_match('/^[A-Z]{4}\d{7}/', $line)) {
                $fields = explode(';', $line);
                if (count($fields) >= 6) {
                    $contenedores[] = [
                        'numero' => trim($fields[0]),
                        'tipo' => trim($fields[1] ?? ''),
                        'longitud' => (int) trim($fields[2] ?? 0),
                        'fecha_entrada' => trim($fields[3] ?? ''),
                        'fecha_salida' => trim($fields[4] ?? ''),
                        'dias' => (int) trim($fields[5] ?? 0),
                        'transportista' => trim($fields[6] ?? ''),
                        'camion' => trim($fields[7] ?? ''),
                        'provincia' => trim($fields[8] ?? ''),
                        'organismo' => $currentOrganismo,
                        'importador' => $currentImportador,
                    ];
                }
            }
        }

        return $contenedores;
    }

    /**
     * Parsea el archivo "Recepcion por Puerta y Totales"
     */
    public function parseRecepciones(array $lines)
    {
        $contenedores = [];
        $headers = null;

        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line)) continue;

            if (strpos($line, 'Contenedor;Tipo;Longitud;Lleno/Vacio;Fecha Entrada;') === 0) {
                $headers = explode(';', $line);
                continue;
            }

            if ($headers && preg_match('/^[A-Z]{4}\d{7}/', $line)) {
                $fields = explode(';', $line);
                if (count($fields) >= 5) {
                    $contenedores[] = [
                        'numero' => trim($fields[0]),
                        'tipo' => trim($fields[1] ?? ''),
                        'longitud' => (int) trim($fields[2] ?? 0),
                        'lleno_vacio' => trim($fields[3] ?? ''),
                        'fecha_entrada' => trim($fields[4] ?? ''),
                        'transportista' => trim($fields[5] ?? ''),
                        'importador' => trim($fields[6] ?? ''),
                        'organismo' => trim($fields[7] ?? ''),
                        'propietario' => trim($fields[8] ?? ''),
                    ];
                }
            }
        }

        return $contenedores;
    }

    /**
     * Extrae el nombre del importador de una cadena como "Importador: X -> Y" o "Exportador: X -> Y"
     */
    private function extractImportador($text)
    {
        // Si contiene "->", tomar la parte izquierda (a veces es el importador real)
        if (strpos($text, '->') !== false) {
            $parts = explode('->', $text);
            return trim($parts[0]);
        }
        return trim($text);
    }
}