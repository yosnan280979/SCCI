<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PopulatePolymorphicClientsInSolicitudes extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('clientes_estatales') || !Schema::hasTable('Solicitudes')) return;
        // Obtener todas las solicitudes que tienen Id Cliente pero tipo_cliente null
        $solicitudes = DB::table('Solicitudes')
            ->whereNotNull('Id Cliente')
            ->whereNull('tipo_cliente')
            ->get();

        foreach ($solicitudes as $solicitud) {
            $idCliente = $solicitud->{'Id Cliente'};
            $tipo = null;
            $idReferencia = null;

            // Buscar en Nomenclador Clientes
            $cliente = DB::table('Nomenclador Clientes')->where('Id Cliente', $idCliente)->first();
            if ($cliente) {
                $tipo = 'cliente';
                $idReferencia = $idCliente;
            } else {
                // Buscar en clientes_estatales (por id)
                $estatal = DB::table('clientes_estatales')->where('id', $idCliente)->first();
                if ($estatal) {
                    $tipo = 'estatal';
                    $idReferencia = $idCliente;
                } else {
                    // Buscar en clientes_fgne (por id)
                    $fgne = DB::table('clientes_fgne')->where('id', $idCliente)->first();
                    if ($fgne) {
                        $tipo = 'fgne';
                        $idReferencia = $idCliente;
                    }
                }
            }

            // Si se encontró un tipo, actualizar la solicitud
            if ($tipo) {
                DB::table('Solicitudes')
                    ->where('Id Solicitud', $solicitud->{'Id Solicitud'})
                    ->update([
                        'tipo_cliente' => $tipo,
                        'id_cliente_referencia' => $idReferencia,
                    ]);
            }
        }
    }

    public function down()
    {
        // No es necesario revertir
    }
}