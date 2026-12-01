<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AuditService
{
    private static function conn()
    {
        try { return DB::connection('mysql_audit'); } catch (\Throwable $e) { return DB::connection(); }
    }

    public static function ensureTable(): void
    {
        try {
            $db = self::conn();
            $schema = Schema::connection($db->getName());
            if ($schema->hasTable('scci_audit_log')) return;
            $schema->create('scci_audit_log', function ($t) {
                $t->id();
                $t->string('actor', 120)->nullable();
                $t->unsignedBigInteger('actor_id')->nullable();
                $t->string('accion', 80);
                $t->string('entidad_tipo', 80)->nullable();
                $t->string('entidad_id', 120)->nullable();
                $t->string('ip', 64)->nullable();
                $t->string('user_agent', 255)->nullable();
                $t->json('antes')->nullable();
                $t->json('despues')->nullable();
                $t->json('meta')->nullable();
                $t->string('hash', 64)->nullable();
                $t->timestamp('created_at')->useCurrent();
                $t->index(['entidad_tipo','entidad_id']);
                $t->index(['actor_id','created_at']);
            });
        } catch (\Throwable $e) {
            // fallback to default connection
            if (Schema::hasTable('scci_audit_log')) return;
            Schema::create('scci_audit_log', function ($t) {
                $t->id();
                $t->string('actor', 120)->nullable();
                $t->unsignedBigInteger('actor_id')->nullable();
                $t->string('accion', 80);
                $t->string('entidad_tipo', 80)->nullable();
                $t->string('entidad_id', 120)->nullable();
                $t->string('ip', 64)->nullable();
                $t->string('user_agent', 255)->nullable();
                $t->json('antes')->nullable();
                $t->json('despues')->nullable();
                $t->json('meta')->nullable();
                $t->string('hash', 64)->nullable();
                $t->timestamp('created_at')->useCurrent();
                $t->index(['entidad_tipo','entidad_id']);
                $t->index(['actor_id','created_at']);
            });
        }
    }

    public static function log(string $accion, ?string $entidadTipo = null, $entidadId = null, $antes = null, $despues = null, array $meta = []): void
    {
        try {
            self::ensureTable();
            $req = app()->bound('request') ? request() : null;
            $user = auth()->user();
            $payload = [
                'actor' => $user->Usuario ?? $user->name ?? 'sistema',
                'actor_id' => $user->id ?? null,
                'accion' => mb_substr($accion,0,80),
                'entidad_tipo' => $entidadTipo ? mb_substr($entidadTipo,0,80) : null,
                'entidad_id' => $entidadId !== null ? mb_substr((string)$entidadId,0,120) : null,
                'ip' => $req?->ip(),
                'user_agent' => mb_substr((string)($req?->userAgent()),0,255),
                'antes' => $antes !== null ? json_encode($antes, JSON_UNESCAPED_UNICODE) : null,
                'despues' => $despues !== null ? json_encode($despues, JSON_UNESCAPED_UNICODE) : null,
                'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
                'created_at' => now(),
            ];
            $payload['hash'] = hash('sha256', json_encode($payload, JSON_UNESCAPED_UNICODE));
            self::conn()->table('scci_audit_log')->insert($payload);
        } catch (\Throwable $e) {
        }
    }
}
