<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Detrás del proxy inverso HTTPS el navegador ve https, pero nginx
        // recibe http. Confiar en X-Forwarded-* evita URLs http (contenido mixto).
        $middleware->trustProxies(at: '*');

        // Registrar alias de middleware personalizados
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'permission' => \App\Http\Middleware\CheckPermissions::class,
            'informatica' => \App\Http\Middleware\IsInformatica::class,
            'menu.permission' => \App\Http\Middleware\CheckMenuPermission::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\NormalizeSpaceKeys::class,
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\CheckMenuPermission::class,
            \App\Http\Middleware\ValidateAiData::class,
            \App\Http\Middleware\CaptureHistory::class,
            \App\Http\Middleware\TranslateResponses::class,
            \App\Http\Middleware\RequestMetrics::class,
            \App\Http\Middleware\AuditAccessDenied::class,
        ]);

        // Webhook de IA: se autentica con token propio, no con CSRF de sesión
        $middleware->validateCsrfTokens(except: ['ai/webhook', 'webhook/slo']);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->report(function (\Throwable $e) {
            try {
                $admins = \Illuminate\Support\Facades\DB::table('Nomenclador Usuarios')
                    ->where('Activo', 1)->where('Id Tipo Usuario', 1)->pluck('Usuario');
                foreach ($admins as $u) {
                    \Illuminate\Support\Facades\DB::table('notifications')->insert([
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => 'App\\Notifications\\SystemError',
                        'notifiable_type' => \App\Models\User::class,
                        'notifiable_id' => $u,
                        'data' => json_encode([
                            'title' => 'Error del sistema',
                            'body' => mb_substr($e->getMessage(), 0, 250),
                            'url' => '/plataforma/observabilidad',
                        ], JSON_UNESCAPED_UNICODE),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            } catch (\Throwable $ignore) {}
        });
    })->create();
