<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;
use App\Models\User;
use App\Notifications\EstadoCambiado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class EstadoController extends Controller
{
    private const TRANSICIONES = [
        'borrador'   => ['en_revision'],
        'en_revision'=> ['aprobada', 'devuelta'],
        'devuelta'   => ['en_revision'],
        'aprobada'   => ['contratada', 'cancelada'],
        'contratada' => ['cerrada'],
        'cerrada'    => [],
        'cancelada'  => [],
    ];

    public function index()
    {
        $solicitudes = Solicitud::latest('Fecha Solicitud')->select('Id Solicitud', 'No Solicitud', 'Fecha Solicitud', 'estado')
            ->paginate(20);
        $transiciones = self::TRANSICIONES;
        return view('estados.index', compact('solicitudes', 'transiciones'));
    }

    public function update(Request $request, Solicitud $solicitud)
    {
        $data = $request->validate(['estado' => 'required|string']);
        $actual = $solicitud->estado ?? 'borrador';
        $nuevo  = $data['estado'];

        if (!in_array($nuevo, self::TRANSICIONES[$actual] ?? [], true)) {
            return back()->withErrors(['estado' => "Transicion no permitida: {$actual} -> {$nuevo}"]);
        }

        $solicitud->estado = $nuevo;
        $solicitud->save();

        try {
            $admins = User::where('Id Tipo Usuario', 1)->where('Activo', 1)->get();
            Notification::send($admins, new EstadoCambiado(
                $solicitud->{'No Solicitud'} ?? (string) $solicitud->getKey(),
                $actual,
                $nuevo,
                auth()->user()->Usuario ?? 'sistema'
            ));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', "Estado actualizado a {$nuevo}.");
    }
}
