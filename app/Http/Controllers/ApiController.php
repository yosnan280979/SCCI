<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AiScopeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    public function token(Request $request): JsonResponse
    {
        $data = $request->validate([
            'Usuario'  => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('Usuario', $data['Usuario'])->first();
        if (!$user || !$user->Activo || !Hash::check($data['password'], $user->PWD)) {
            return response()->json(['message' => 'Credenciales invalidas'], 401);
        }
        $token = $user->createToken('scci-api', ['*'])->plainTextToken;
        return response()->json(['token' => $token, 'token_type' => 'Bearer']);
    }

    /** Verifica que el usuario pueda consultar la tabla según su área. */
    private function permitido(string $tabla): bool
    {
        $user = auth('sanctum')->user();
        if (!$user) return false;
        if (AiScopeService::isAdmin($user)) return true;
        $tablas = AiScopeService::tablesFor($user);
        return !$tablas || in_array('*', $tablas, true) || in_array($tabla, $tablas, true);
    }

    private function deny(): JsonResponse
    {
        return response()->json(['message' => 'Sin acceso a este recurso según tu área.'], 403);
    }

    public function me(): JsonResponse
    {
        $u = auth('sanctum')->user();
        return response()->json([
            'usuario' => $u->Usuario,
            'area' => $u->area->Area ?? null,
            'modulos' => AiScopeService::modulesFor($u),
            'tablas' => AiScopeService::tablesFor($u),
        ]);
    }

    public function solicitudes(Request $request): JsonResponse
    {
        $q = DB::table('Solicitudes');
        if ($request->filled('numero')) $q->where('No Solicitud', 'like', '%' . $request->numero . '%');
        return response()->json($q->select('Id Solicitud', 'No Solicitud', 'Fecha Solicitud', 'estado')
            ->orderBy('Id Solicitud', 'desc')->paginate(50));
    }

    public function contratos(): JsonResponse
    {
        return response()->json(DB::table('Contratos')
            ->select('Id Ctto', 'No Ctto', 'Valor Ctto CUC', 'Concluido')
            ->orderBy('Id Ctto', 'desc')->paginate(50));
    }

    public function proveedores(Request $request): JsonResponse
    {
        $q = DB::table('Nomenclador Proveedores');
        if ($request->filled('nombre')) $q->where('Proveedor', 'like', '%' . $request->nombre . '%');
        return response()->json($q->select('Id Proveedor', 'Proveedor', 'Siglas', 'Activo')
            ->orderBy('Id Proveedor')->paginate(50));
    }

    public function clientes(Request $request): JsonResponse
    {
        if (!$this->permitido('Nomenclador Clientes')) return $this->deny();
        $q = DB::table('Nomenclador Clientes');
        if ($request->filled('nombre')) $q->where('Cliente', 'like', '%' . $request->nombre . '%');
        return response()->json($q->select('Id Cliente', 'Cliente')->orderBy('Cliente')->paginate(50));
    }

    public function cliente($id): JsonResponse
    {
        if (!$this->permitido('Nomenclador Clientes')) return $this->deny();
        $row = DB::table('Nomenclador Clientes')->where('Id Cliente', $id)->first();
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    public function billsOfLading(Request $request): JsonResponse
    {
        if (!$this->permitido('aduana_bills_of_lading')) return $this->deny();
        $q = DB::table('aduana_bills_of_lading')->whereNull('deleted_at');
        if ($request->filled('numero')) $q->where('numero', 'like', '%' . $request->numero . '%');
        return response()->json($q->select('id', 'numero', 'fecha_embarque', 'fecha_descarga', 'cliente_id', 'proveedor_id')
            ->orderBy('id', 'desc')->paginate(50));
    }

    public function billOfLading($id): JsonResponse
    {
        if (!$this->permitido('aduana_bills_of_lading')) return $this->deny();
        $row = DB::table('aduana_bills_of_lading')->whereNull('deleted_at')->where('id', $id)->first();
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    public function contenedores(): JsonResponse
    {
        if (!$this->permitido('aduana_contenedores')) return $this->deny();
        return response()->json(DB::table('aduana_contenedores')->whereNull('deleted_at')
            ->select('id', 'numero', 'estado', 'fecha_arribo', 'bill_of_lading_id')
            ->orderBy('id', 'desc')->paginate(50));
    }

    public function contenedor($id): JsonResponse
    {
        if (!$this->permitido('aduana_contenedores')) return $this->deny();
        $row = DB::table('aduana_contenedores')->whereNull('deleted_at')->where('id', $id)->first();
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    public function alertas(): JsonResponse
    {
        $q = \App\Models\AiAlerta::abiertas();
        $modulos = AiScopeService::modulesFor(auth('sanctum')->user());
        if (!AiScopeService::isAdmin(auth('sanctum')->user()) && !in_array('*', $modulos, true)) {
            $q->whereIn('modulo', $modulos);
        }
        return response()->json($q->orderByDesc('id')->paginate(50));
    }

    public function sugerencias(): JsonResponse
    {
        return response()->json(\App\Models\AiSugerencia::pendientes()->orderByDesc('confianza')->paginate(50));
    }

    public function duplicados(): JsonResponse
    {
        return response()->json(\App\Models\AiDuplicado::pendientes()->paginate(50));
    }

    public function solicitud($id): JsonResponse
    {
        $row = \App\Models\Solicitud::find($id);
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    public function contrato($id): JsonResponse
    {
        $row = \App\Models\Contrato::find($id);
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    public function proveedor($id): JsonResponse
    {
        $row = DB::table('Nomenclador Proveedores')->where('Id Proveedor', $id)->first();
        return $row ? response()->json($row) : response()->json(['message' => 'No encontrado'], 404);
    }

    /** Documentación interactiva (HTML). */
    public function docs()
    {
        $endpoints = $this->endpointList();
        return view('api.docs', compact('endpoints'));
    }

    /** Especificación OpenAPI 3.0 para importar en Postman/Swagger. */
    public function openapi(): JsonResponse
    {
        $paths = [];
        foreach ($this->endpointList() as $e) {
            $path = '/' . ltrim($e['path'], '/');
            $paths[$path] = [
                'get' => [
                    'summary' => $e['descripcion'],
                    'tags' => [$e['grupo']],
                    'security' => [['bearerAuth' => []]],
                    'responses' => [200 => ['description' => 'OK']],
                ],
            ];
        }
        $paths['/token'] = [
            'post' => [
                'summary' => 'Obtener token Bearer',
                'tags' => ['Autenticación'],
                'security' => [],
                'requestBody' => ['required' => true, 'content' => ['application/json' => ['schema' => [
                    'type' => 'object', 'required' => ['Usuario', 'password'],
                    'properties' => ['Usuario' => ['type' => 'string'], 'password' => ['type' => 'string']],
                ]]]],
                'responses' => [200 => ['description' => 'Token generado']],
            ],
        ];
        return response()->json([
            'openapi' => '3.0.3',
            'info' => ['title' => 'SCCI API', 'version' => '1.0', 'description' => 'API de solo lectura del Sistema de Control de Contratación e Importaciones.'],
            'servers' => [['url' => url('/api')]],
            'components' => ['securitySchemes' => ['bearerAuth' => ['type' => 'http', 'scheme' => 'bearer', 'bearerFormat' => 'Sanctum']]],
            'paths' => $paths,
        ]);
    }

    private function endpointList(): array
    {
        return [
            ['path' => '/me', 'grupo' => 'Sistema', 'descripcion' => 'Usuario actual, área y alcance de datos'],
            ['path' => '/solicitudes', 'grupo' => 'Solicitudes', 'descripcion' => 'Listado de solicitudes'],
            ['path' => '/solicitudes/{id}', 'grupo' => 'Solicitudes', 'descripcion' => 'Detalle de una solicitud'],
            ['path' => '/contratos', 'grupo' => 'Contratos', 'descripcion' => 'Listado de contratos'],
            ['path' => '/contratos/{id}', 'grupo' => 'Contratos', 'descripcion' => 'Detalle de un contrato'],
            ['path' => '/proveedores', 'grupo' => 'Maestros', 'descripcion' => 'Listado de proveedores'],
            ['path' => '/proveedores/{id}', 'grupo' => 'Maestros', 'descripcion' => 'Detalle de un proveedor'],
            ['path' => '/clientes', 'grupo' => 'Maestros', 'descripcion' => 'Listado de clientes'],
            ['path' => '/clientes/{id}', 'grupo' => 'Maestros', 'descripcion' => 'Detalle de un cliente'],
            ['path' => '/bills-of-lading', 'grupo' => 'Logística', 'descripcion' => 'Listado de B/L'],
            ['path' => '/bills-of-lading/{id}', 'grupo' => 'Logística', 'descripcion' => 'Detalle de un B/L'],
            ['path' => '/contenedores', 'grupo' => 'Logística', 'descripcion' => 'Listado de contenedores'],
            ['path' => '/contenedores/{id}', 'grupo' => 'Logística', 'descripcion' => 'Detalle de un contenedor'],
            ['path' => '/alertas', 'grupo' => 'IA', 'descripcion' => 'Alertas abiertas según el área del usuario'],
            ['path' => '/sugerencias', 'grupo' => 'IA', 'descripcion' => 'Sugerencias de autocorrección pendientes'],
            ['path' => '/duplicados', 'grupo' => 'IA', 'descripcion' => 'Duplicados pendientes de revisión'],
        ];
    }
}
