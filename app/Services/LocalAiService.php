<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/** Cliente del servidor local llama.cpp (API compatible con OpenAI). */
class LocalAiService
{
    private string $base;

    public function __construct()
    {
        $this->base = rtrim(env('LOCAL_AI_URL', 'http://127.0.0.1:8080'), '/');
    }

    public function available(): bool
    {
        try {
            return Http::timeout(3)->get($this->base . '/health')->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function chat(array $messages, array $tools = [], int $maxTokens = 700): ?array
    {
        $payload = [
            'model' => 'local',
            'messages' => $messages,
            'temperature' => 0.25,
            'max_tokens' => $maxTokens,
            'stream' => false,
        ];
        if ($tools) {
            $payload['tools'] = $tools;
        }
        try {
            $r = Http::timeout(180)->post($this->base . '/v1/chat/completions', $payload);
            return $r->successful() ? $r->json() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function modelName(): string
    {
        try {
            $r = Http::timeout(3)->get($this->base . '/v1/models');
            $data = $r->json('data', []);
            return $data[0]['id'] ?? 'modelo-local';
        } catch (\Throwable $e) {
            return 'modelo-local';
        }
    }
}
