<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
/**
 * PHP convierte espacios/puntos en _ en claves POST. Este sistema usa claves con espacios
 * (p.ej. "Id Tipo Producto"). Normalizamos para aceptar ambos formatos.
 */
class NormalizeSpaceKeys {
    public function handle(Request $request, Closure $next) {
        $all = $request->all();
        $merged = [];
        foreach ($all as $k => $v) {
            if (is_string($k) && str_contains($k, "_")) {
                $space = str_replace("_", " ", $k);
                if (!array_key_exists($space, $all)) $merged[$space] = $v;
            }
            if (is_string($k) && str_contains($k, " ")) {
                $under = str_replace(" ", "_", $k);
                if (!array_key_exists($under, $all)) $merged[$under] = $v;
            }
        }
        if ($merged) $request->merge($merged);
        return $next($request);
    }
}
