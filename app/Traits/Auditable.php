<?php

namespace App\Traits;

use App\Models\Audit;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            static::writeAudit('created', $model, null, $model->getAttributes());
        });
        static::updated(function ($model) {
            static::writeAudit('updated', $model, $model->getOriginal(), $model->getDirty());
        });
        static::deleted(function ($model) {
            static::writeAudit('deleted', $model, $model->getAttributes(), null);
        });
    }

    protected static function writeAudit(string $action, $model, ?array $old, ?array $new): void
    {
        try {
            $ignore = ['updated_at', 'upsize_ts', 'remember_token'];
            $old = $old ? array_diff_key($old, array_flip($ignore)) : null;
            $new = $new ? array_diff_key($new, array_flip($ignore)) : null;

            Audit::create([
                'user_id'    => Auth::id(),
                'usuario'    => Auth::check() ? (Auth::user()->Usuario ?? null) : null,
                'action'     => $action,
                'model_type' => get_class($model),
                'model_id'   => (string) $model->getKey(),
                'old_values' => $old ?: null,
                'new_values' => $new ?: null,
                'ip'         => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Throwable $e) {
            // La auditoria nunca debe romper la operacion principal.
        }
    }
}
