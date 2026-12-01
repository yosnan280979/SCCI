<?php

namespace App\Http\Controllers;

use App\Services\AiToolsService;
use App\Services\LocalAiService;
use App\Services\ManualRagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('ai.assistant', [
            'modelo' => app(LocalAiService::class)->modelName(),
            'disponible' => app(LocalAiService::class)->available(),
            'rag' => app(ManualRagService::class)->available(),
        ]);
    }

    public function chat(Request $request): JsonResponse
    {
        $message = trim((string) $request->input('message', ''));
        if ($message === '') {
            return response()->json(['answer' => 'Escribe una pregunta.'], 422);
        }
        $lang = $this->detectLanguage($message);
        $suggestedActions = $this->suggestActions($message, $lang);

        $tools = AiToolsService::definitions();
        $executor = app(AiToolsService::class);
        $used = [];
        $ai = app(LocalAiService::class);

        // 1) Preguntas de datos: se resuelven al instante con herramientas locales.
        if ($this->isDataIntent($message)) {
            [$name, $args] = $this->detectTool($message);
            $data = $executor->execute($name, $args);
            return response()->json([
                'answer' => $this->compose($name, $data, $lang),
                'tools' => [$name],
                'mode' => 'herramientas-locales',
                'suggested_actions' => $suggestedActions,
            ]);
        }

        // 2) Preguntas abiertas: modelo local + contexto RAG del manual.
        if ($ai->available()) {
            $ragService = app(ManualRagService::class);
            if ($lang === 'en') $ragService->setLanguage('en');
            $rag = $ragService->search($message, 3);
            $contexto = '';
            $citations = [];
            foreach ($rag as $i => $chunk) {
                $cite = $chunk['cite'] ?? ('Manual SCCI #' . ($i + 1));
                $contexto .= "\n---\n[{$cite}] " . mb_substr($chunk['text'], 0, 700);
                $citations[] = ['cite' => $cite, 'excerpt' => mb_substr($chunk['text'], 0, 180), 'score' => $chunk['score'] ?? null];
            }
            $system = $lang === 'en'
                ? 'You are the SCCI assistant. Answer in English, briefly and precisely. Use only the manual context provided; when you use context, mention citations like [Manual SCCI #N]. If you do not know something, say so.'
                : 'Eres el asistente de SCCI. Responde en español, de forma breve y concreta. Usa solo el contexto del manual proporcionado; cuando uses contexto menciona citas como [Manual SCCI #N]. Si no sabes algo, indícalo.';
            $messages = [
                ['role' => 'system', 'content' => $system],
                ['role' => 'user', 'content' => $message . $contexto],
            ];
            $response = $ai->chat($messages, [], 300);
            $content = $response['choices'][0]['message']['content'] ?? '';
            if (trim((string) $content) !== '') {
                $answer = $this->clean((string) $content);
                if ($citations) {
                    $answer .= "\n\n" . ($lang === 'en' ? 'Sources:' : 'Fuentes:');
                    foreach ($citations as $c) { $answer .= "\n- [{$c['cite']}] {$c['excerpt']}"; }
                }
                return response()->json([
                    'answer' => $answer,
                    'tools' => $contexto ? ['search_manual'] : [],
                    'mode' => 'ia-local-rag',
                    'citations' => $citations,
                    'suggested_actions' => $suggestedActions,
                ]);
            }
        }

        if ($ai->available()) {
            $system2 = $lang === 'en'
                ? 'You are the SCCI assistant, the procurement and import control system. Answer in English, briefly and precisely, using only the data returned by the tools. If there is no data, say so. Never invent figures.'
                : 'Eres el asistente de SCCI, sistema de control de contratación e importaciones. Responde en español, de forma breve y concreta, usando solo los datos que te devuelvan las herramientas. Si no hay datos, indícalo. Nunca inventes cifras.';
            $messages = [
                ['role' => 'system', 'content' => $system2],
                ['role' => 'user', 'content' => $message],
            ];

            for ($round = 0; $round < 3; $round++) {
                $response = $ai->chat($messages, $tools);
                if (!$response) break;
                $choice = $response['choices'][0] ?? null;
                if (!$choice) break;
                $msg = $choice['message'] ?? [];
                $content = $msg['content'] ?? '';
                $calls = $msg['tool_calls'] ?? [];

                if (!$calls) {
                    return response()->json([
                        'answer' => $this->clean((string) $content),
                        'tools' => $used,
                        'mode' => 'local-llm',
                        'suggested_actions' => $suggestedActions,
                    ]);
                }

                $messages[] = ['role' => 'assistant', 'content' => $content, 'tool_calls' => $calls];
                foreach ($calls as $call) {
                    $name = $call['function']['name'] ?? '';
                    $args = json_decode($call['function']['arguments'] ?? '{}', true) ?: [];
                    $result = $executor->execute($name, $args);
                    $used[] = $name;
                    $messages[] = [
                        'role' => 'tool',
                        'tool_call_id' => $call['id'] ?? uniqid('call_'),
                        'content' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                    ];
                }
            }
        }

        // Modo determinista (sin modelo o si el modelo no devolvió respuesta)
        [$name, $args] = $this->detectTool($message);
        $data = $executor->execute($name, $args);
        $used[] = $name;
        return response()->json([
            'answer' => $this->compose($name, $data, $lang),
            'tools' => array_values(array_unique($used)),
            'mode' => $ai->available() ? 'local-llm-fallback' : 'determinista',
            'suggested_actions' => $suggestedActions,
        ]);
    }

    private function isDataIntent(string $m): bool
    {
        return (bool) preg_match('/solicitud|pedido|contrato|proveedor|cliente|bill|b\/l|aduana|contenedor|alerta|anomal|manual|ayuda|pantalla|cómo|como usar|resumen|indicador|kpi|cuánt|cuant|total|cuánto|cuanto|valor|vencimiento|dame|muestra|muéstrame|muestrame|busca|buscar|lista|cuantos|request|contract|supplier|provider|client|container|alert|anomaly|manual|help|screen|how to|summary|indicator|kpi|total|value|expiration|show|list|search|how many/i', $m);
    }

    /** Idioma de la sesión o del propio mensaje (permite preguntar en inglés sin cambiar la UI). */
    private function detectLanguage(string $m): string
    {
        $locale = session('scci_locale');
        if (in_array($locale, ['es', 'en'], true)) return $locale;
        return preg_match('/\b(how|what|which|where|when|who|show|list|search|give|tell|contract|supplier|provider|client|request|container|alert|manual|help|total|many|value|expiration|screen)\b/i', $m) ? 'en' : 'es';
    }

    private function detectTool(string $m): array
    {
        $s = mb_strtolower($m, 'UTF-8');
        $has = fn(array $words) => (bool) preg_match('/(' . implode('|', array_map(fn($w) => preg_quote($w, '/'), $words)) . ')/u', $s);
        $q = trim(preg_replace('/^(dame|muestrame|muéstrame|busca|consulta|cuantos|cuántos|que|qué|como|cómo|los|las|el|la|de|por|sobre)\s+/ui', '', $m));
        if ($has(['cuant', 'total', 'resumen', 'indicador', 'kpi', 'estadistic', 'summary', 'indicators', 'kpis', 'how many'])) return ['get_kpis', []];
        if ($has(['manual', 'ayuda', 'funcion', 'pantalla', 'como usar', 'help', 'screen', 'how to', 'function'])) return ['search_manual', ['query' => $q]];
        if ($has(['alerta', 'anomal', 'error', 'problema', 'alert', 'anomaly', 'problem'])) return ['get_alertas', []];
        if ($has(['solicitud', 'pedido', 'request'])) return ['search_solicitudes', ['query' => $q]];
        if ($has(['contrato', 'suministro', 'contract', 'supply'])) return ['search_contratos', ['query' => $q]];
        if ($has(['proveedor', 'provider', 'supplier'])) return ['search_proveedores', ['query' => $q]];
        if ($has(['cliente', 'client'])) return ['search_clientes', ['query' => $q]];
        if ($has(['bill', 'b/l', 'bl ', 'aduana', 'contenedor', 'embarque', 'container', 'shipment', 'customs'])) return ['search_bl', ['query' => $q]];
        return ['get_kpis', []];
    }

    private function suggestActions(string $m, string $lang): array
    {
        $s = mb_strtolower($m, 'UTF-8');
        $has = fn(array $words) => (bool) preg_match('/(' . implode('|', array_map(fn($w) => preg_quote($w, '/'), $words)) . ')/u', $s);
        $actions = [];
        $add = function($type,$label,$payload=[]) use (&$actions){ $actions[]=['type'=>$type,'label'=>$label,'payload'=>$payload]; };
        if ($has(['concili', 'reconcil'])) $add('run_reconciliation', $lang==='en'?'Run reconciliation (requires approval)':'Ejecutar conciliación (requiere aprobación)');
        if ($has(['calidad', 'quality'])) $add('run_quality', $lang==='en'?'Compute data quality (requires approval)':'Calcular calidad de datos (requiere aprobación)');
        if ($has(['benchmark'])) $add('run_benchmark', $lang==='en'?'Compute benchmarks (requires approval)':'Calcular benchmarks (requiere aprobación)');
        if ($has(['anomalia', 'anomal', 'anomaly'])) $add('run_anomalies', $lang==='en'?'Analyze anomalies (requires approval)':'Analizar anomalías (requiere aprobación)');
        if ($has(['alerta predict', 'predictive alert', 'predic'])) $add('run_predictive', $lang==='en'?'Generate predictive alerts (requires approval)':'Generar alertas predictivas (requiere aprobación)');
        if ($has(['tarea', 'workflow', 'flujo', 'task'])) $add('create_workflow_task', $lang==='en'?'Create workflow task draft (requires approval)':'Crear borrador de tarea de flujo (requiere aprobación)', ['title'=>mb_substr($m,0,120)]);
        return array_slice($actions, 0, 3);
    }

    public function proposeAction(Request $request): JsonResponse
    {
        $type = (string) $request->input('type','');
        $payload = $request->input('payload', []);
        if (!is_array($payload)) $payload = [];
        $allowed = ['run_reconciliation','run_quality','run_benchmark','run_anomalies','run_predictive','create_workflow_task'];
        if (!in_array($type, $allowed, true)) return response()->json(['error'=>'Acción no permitida'], 422);
        $lang = $this->detectLanguage((string)($payload['title'] ?? $type));
        $labels = [
            'run_reconciliation'=>$lang==='en'?'Run reconciliation':'Ejecutar conciliación',
            'run_quality'=>$lang==='en'?'Compute data quality':'Calcular calidad de datos',
            'run_benchmark'=>$lang==='en'?'Compute benchmarks':'Calcular benchmarks',
            'run_anomalies'=>$lang==='en'?'Analyze anomalies':'Analizar anomalías',
            'run_predictive'=>$lang==='en'?'Generate predictive alerts':'Generar alertas predictivas',
            'create_workflow_task'=>$lang==='en'?'Create workflow task':'Crear tarea de flujo',
        ];
        $title = $labels[$type] ?? $type;
        $content = json_encode(['action'=>$type,'payload'=>$payload,'requested_by'=>auth()->user()->Usuario ?? 'user','safe'=>true], JSON_UNESCAPED_UNICODE);
        $id = \Illuminate\Support\Facades\DB::table('scci_ai_drafts')->insertGetId([
            'tipo'=>'accion_segura','titulo'=>mb_substr($title,0,180),'contenido'=>$content,
            'entidad_tipo'=>'ai_assistant','entidad_id'=>auth()->id(),
            'estado'=>'pendiente','creado_por'=>auth()->user()->Usuario ?? 'sistema',
            'aprobado_por'=>null,'created_at'=>now(),'updated_at'=>now(),
        ]);
        try { app(\App\Services\CompetitiveAdvantageService::class)->recordLineage('ai_draft', $id, 'ai_assistant', 'Propuesta de acción segura', ['action'=>$type]); } catch (\Throwable $e) {}
        try { \App\Services\AuditService::log('ai_safe_action_proposed','ai_draft',$id,null,['action'=>$type]); } catch (\Throwable $e) {}
        return response()->json(['ok'=>true,'draft_id'=>$id,'message'=>$lang==='en'?'Action queued for human approval in AI drafts.':'Acción en cola para aprobación humana en Borradores IA.']);
    }

    private function compose(string $tool, array $data, string $lang = 'es'): string
    {
        if (isset($data['error'])) return $lang === 'en' ? 'I could not retrieve the data: ' . $data['error'] : 'No pude obtener el dato: ' . $data['error'];
        if ($tool === 'get_kpis') {
            $plantilla = $lang === 'en'
                ? "SCCI summary: %s requests, %s contracts worth %s USD, average ticket %s USD, %s clients, %s suppliers, %s B/L, %s containers. Approval rate: %s%%. Open alerts: %s."
                : "Resumen de SCCI: %s solicitudes, %s contratos por %s USD, ticket promedio %s USD, %s clientes, %s proveedores, %s B/L, %s contenedores. Tasa de aprobación: %s%%. Alertas abiertas: %s.";
            return sprintf(
                $plantilla,
                number_format($data['solicitudes'] ?? 0, 0, ',', '.'),
                number_format($data['contratos'] ?? 0, 0, ',', '.'),
                number_format($data['valor_contratos_usd'] ?? 0, 0, ',', '.'),
                number_format($data['ticket_promedio_usd'] ?? 0, 0, ',', '.'),
                number_format($data['clientes'] ?? 0, 0, ',', '.'),
                number_format($data['proveedores'] ?? 0, 0, ',', '.'),
                number_format($data['bl'] ?? 0, 0, ',', '.'),
                number_format($data['contenedores'] ?? 0, 0, ',', '.'),
                $data['tasa_aprobacion'] ?? 0,
                $data['alertas_abiertas'] ?? 0
            );
        }
        if (!$data) return $lang === 'en' ? 'No records matched those criteria.' : 'No encontré registros con esos criterios.';
        $lines = [];
        foreach (array_slice($data, 0, 8) as $row) {
            if (is_array($row)) {
                $parts = [];
                foreach ($row as $k => $v) $parts[] = $k . ': ' . (is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE));
                $lines[] = '• ' . implode(' · ', $parts);
            } else {
                $lines[] = '• ' . $row;
            }
        }
        return implode("\n", $lines);
    }

    private function clean(string $s): string
    {
        return mb_check_encoding($s, 'UTF-8') ? $s : mb_convert_encoding($s, 'UTF-8', 'UTF-8');
    }
}
