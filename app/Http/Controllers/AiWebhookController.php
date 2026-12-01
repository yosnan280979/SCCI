<?php

namespace App\Http\Controllers;

use App\Services\AiReplyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $token = $request->header('X-AI-Token', $request->input('token', ''));
        $esperado = env('AI_WEBHOOK_TOKEN', '');
        if ($esperado === '' || !hash_equals($esperado, (string) $token)) {
            return response()->json(['error' => 'No autorizado'], 401);
        }
        $mensaje = trim((string) ($request->input('message') ?? $request->input('text', '')));
        if ($mensaje === '') return response()->json(['text' => 'Escribe una pregunta.'], 422);
        return response()->json(['text' => app(AiReplyService::class)->answer($mensaje)], 200,
            [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
}
