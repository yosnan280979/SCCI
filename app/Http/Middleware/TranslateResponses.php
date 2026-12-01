<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

/** Traduce al inglés TODAS las vistas (texto y atributos) cuando el usuario eligió ese idioma. */
class TranslateResponses
{
    private const ATRIBUTOS = 'placeholder|title|aria-label|alt|data-bs-original-title';

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if (session('scci_locale') !== 'en') return $response;
        if (!($response instanceof \Illuminate\Http\Response)) return $response;
        if (strpos((string) $response->headers->get('Content-Type'), 'text/html') === false) return $response;

        $html = $response->getContent();
        if (!is_string($html) || strlen($html) > 3000000 || $html === '') return $response;

        // Proteger bloques script/style: no se traducen ni se tocan.
        $partes = preg_split('~(<script\b[^>]*>.*?</script>|<style\b[^>]*>.*?</style>)~is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (!$partes) return $response;

        $textos = [];
        foreach ($partes as $i => $parte) {
            if ($i % 2 === 1) continue;
            if (preg_match_all('~>([^<>]+)<~u', $parte, $m)) {
                foreach ($m[1] as $t) {
                    $limpio = str_replace(["\r", "\n", "\t"], ' ', trim($t));
                    if ($limpio !== '') $textos[] = $limpio;
                }
            }
            if (preg_match_all('~\s(' . self::ATRIBUTOS . ')="([^"]+)"~iu', $parte, $m2)) {
                foreach ($m2[2] as $t) {
                    $limpio = trim($t);
                    if ($limpio !== '') $textos[] = $limpio;
                }
            }
        }
        if (!$textos) return $response;
        // Solo traducciones ya cacheadas: nunca se llama a un servicio externo durante la petición.
        $hashes = array_values(array_unique(array_map('md5', $textos)));
        $mapa = DB::table('traducciones')->whereIn('hash', $hashes)->pluck('texto_en', 'hash')->all();
        // Los OVERRIDES tienen prioridad sobre traducciones cacheadas/stale.
        try {
            $overrides = \App\Services\TranslationService::OVERRIDES;
        } catch (\Throwable $e) {
            $overrides = [];
        }
        foreach ($textos as $t) {
            $limpio = str_replace(["\r", "\n", "\t"], ' ', trim($t));
            if ($limpio !== '' && isset($overrides[$limpio])) {
                $mapa[md5($limpio)] = $overrides[$limpio];
            }
        }
        if (!$mapa) return $response;

        foreach ($partes as $i => $parte) {
            if ($i % 2 === 1) continue;
            $parte = preg_replace_callback('~>([^<>]+)<~u', function ($m) use ($mapa) {
                $original = $m[1];
                $limpio = str_replace(["\r", "\n", "\t"], ' ', trim($original));
                if ($limpio === '') return $m[0];
                preg_match('/^(\s*)/u', $original, $ini);
                preg_match('/(\s*)$/u', $original, $fin);
                $antes = $ini[1] ?? ''; $despues = $fin[1] ?? '';

                // Textos dinámicos con números (paginadores heredados).
                if (preg_match('~^Mostrando\s+([\d\s\-\–]+)\s+de\s+([\d.,]+)\s+registros$~u', $limpio, $x)) {
                    return '>' . $antes . 'Showing ' . trim($x[1]) . ' of ' . $x[2] . ' records' . $despues . '<';
                }
                if (preg_match('~^Página\s+(\d+)\s+de\s+(\d+)$~u', $limpio, $x)) {
                    return '>' . $antes . 'Page ' . $x[1] . ' of ' . $x[2] . $despues . '<';
                }
                if (preg_match('~^(.+?)\s+([\d.,]+)\s+registros$~u', $limpio, $x)) {
                    return '>' . $antes . $x[1] . ' ' . $x[2] . ' records' . $despues . '<';
                }
                if (preg_match('~^([\d.,]+)\s+registros$~u', $limpio, $x)) {
                    return '>' . $antes . $x[1] . ' records' . $despues . '<';
                }
                if (preg_match('~^([\d.,]+)\s+seleccionados$~u', $limpio, $x)) {
                    return '>' . $antes . $x[1] . ' selected' . $despues . '<';
                }
                if (!isset($mapa[md5($limpio)])) return $m[0];
                return '>' . $antes . $mapa[md5($limpio)] . $despues . '<';
            }, $parte);
            $parte = preg_replace_callback('~(\s(' . self::ATRIBUTOS . ')=")([^"]+)(")~iu', function ($m) use ($mapa) {
                $limpio = trim($m[3]);
                if ($limpio === '' || !isset($mapa[md5($limpio)])) return $m[0];
                return $m[1] . $mapa[md5($limpio)] . $m[4];
            }, $parte);
            $partes[$i] = $parte;
        }

        $response->setContent(implode('', $partes));
        return $response;
    }
}
