<?php

namespace App\Services;

use App\Models\AiAlerta;
use App\Models\AiSugerencia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Convierte alertas y sugerencias en notificaciones in-app por área. */
class NotificationService
{
    public function sync(): array
    {
        $creadas = 0;
        $users = DB::table('Nomenclador Usuarios')->select('Usuario','Id Area')->where('Activo',1)->get();

        foreach (AiAlerta::abiertas()->limit(200)->get() as $a) {
            foreach ($users as $u) {
                $modulos = AiScopeService::modulesFor((object)['Id Area'=>$u->{'Id Area'}]);
                if (!in_array('*',$modulos,true) && !in_array($a->modulo,$modulos,true)) continue;
                $creadas += (int)$this->put($u->Usuario, 'alerta_'.$a->id, 'Alerta: '.$a->titulo,
                    $a->mensaje, route('ai.alertas.index'));
            }
        }
        foreach (AiSugerencia::pendientes()->limit(200)->get() as $s) {
            foreach ($users as $u) {
                $tablas = AiScopeService::tablesFor((object)['Id Area'=>$u->{'Id Area'}]);
                if ($tablas && !in_array('*',$tablas,true) && !in_array($s->tabla,$tablas,true)) continue;
                $creadas += (int)$this->put($u->Usuario, 'sugerencia_'.$s->id, 'Corrección propuesta: '.$s->campo,
                    $s->valor_actual.' → '.$s->valor_propuesto, route('ai.sugerencias.index'));
            }
        }
        return ['creadas'=>$creadas];
    }

    private function put(string $usuario, string $clave, string $titulo, string $cuerpo, string $url): bool
    {
        $existe = DB::table('notifications')->where('notifiable_id',$usuario)
            ->where('type','ai')->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data,'$.clave')) = ?",[$clave])->exists();
        if ($existe) return false;
        DB::table('notifications')->insert([
            'id'=>(string)Str::uuid(),'type'=>'ai','notifiable_type'=>\App\Models\User::class,
            'notifiable_id'=>$usuario,
            'data'=>json_encode(['clave'=>$clave,'title'=>$titulo,'body'=>$cuerpo,'url'=>$url],JSON_UNESCAPED_UNICODE),
            'created_at'=>now(),'updated_at'=>now(),
        ]);
        return true;
    }
}
