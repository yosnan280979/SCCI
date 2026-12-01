<?php

namespace App\Console\Commands;

use App\Models\AduanaContenedor;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificarContenedoresRetrasados extends Command
{
    protected $signature = 'logistica:notificar-retrasados';
    protected $description = 'Notifica contenedores con más de 15 días en aduana';

    public function handle(): void
    {
        $limite = now()->subDays(15);
        $contenedores = AduanaContenedor::with('billOfLading')
            ->whereIn('estado', ['EN_AFORO', 'HABILITADO', 'DESCARGADO'])
            ->whereNotNull('fecha_arribo')->where('fecha_arribo', '<=', $limite)->get();

        if ($contenedores->isEmpty()) {
            $this->info('No hay contenedores retrasados.');
            return;
        }

        foreach ($contenedores->groupBy(fn($c) => $c->billOfLading?->especialista ?? 'sin_asignar') as $nombre => $grupo) {
            $email = \App\Models\Specialist::whereRaw('LOWER(`Especialista`) = ?', [strtolower(trim($nombre))])->value('Correo');
            if (!$email) {
                $email = DB::table('aduana_especialistas')->whereRaw('LOWER(nombre) = ?', [strtolower(trim($nombre))])->value('email');
            }
            if (!$email) $email = config('mail.from.address');
            if (!$email) continue;
            $html = view('logistica.extras.emails.retrasados', ['contenedores' => $grupo])->render();
            try {
                Mail::send([], [], function ($m) use ($email, $html) {
                    $m->to($email)->subject('Contenedores con más de 15 días en aduana')
                      ->from(config('mail.from.address'), config('mail.from.name'))->html($html);
                });
            } catch (\Throwable $e) {
                Log::error('Error notificando retrasados: ' . $e->getMessage());
            }
        }
        $this->info('Notificaciones enviadas para ' . $contenedores->count() . ' contenedores.');
    }
}
