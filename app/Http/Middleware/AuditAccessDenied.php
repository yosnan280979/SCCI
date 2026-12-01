<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use App\Services\AuditService;
class AuditAccessDenied {
    public function handle(Request $request, Closure $next) {
        $response = $next($request);
        if (in_array($response->getStatusCode(), [403, 401], true)) {
            try { AuditService::log('access_denied','route',$request->path(),null,['method'=>$request->method(),'status'=>$response->getStatusCode()]); } catch (\Throwable $e) {}
        }
        return $response;
    }
}
