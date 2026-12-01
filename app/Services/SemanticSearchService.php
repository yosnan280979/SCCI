<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/** Buscador global por significado usando embeddings locales. */
class SemanticSearchService
{
    private string $index;

    public function __construct()
    {
        $this->index = storage_path('app/ai/search_index.json');
    }

    public function available(): bool
    {
        try {
            return Http::timeout(3)->get(rtrim(env('EMBEDDING_URL','http://127.0.0.1:8082'),'/').'/health')->successful();
        } catch (\Throwable $e) { return false; }
    }

    public function build(): int
    {
        if (!$this->available()) return 0;
        $rows = [];
        foreach ([
            ['Solicitudes','Id Solicitud','No Solicitud', ['Decripción Solicitud','No correo']],
            ['Contratos','Id Ctto','No Ctto', []],
            ['Nomenclador Proveedores','Id Proveedor','Proveedor', ['Siglas']],
            ['Nomenclador Clientes','Id Cliente','Cliente', []],
            ['aduana_bills_of_lading','id','numero', ['pais_origen','producto','mes_reporte']],
            ['aduana_contenedores','id','numero', ['estado','canal_aduana','fecha_arribo']],
        ] as [$tabla,$pk,$labelCol,$extras]) {
            try {
                foreach (DB::table($tabla)->select(array_merge([$pk,$labelCol],$extras))->limit(400)->get() as $r) {
                    $etiquetas = [
                        'Solicitudes'=>'solicitud pedido contratacion',
                        'Contratos'=>'contrato suministro',
                        'Nomenclador Proveedores'=>'proveedor empresa',
                        'Nomenclador Clientes'=>'cliente empresa',
                        'aduana_bills_of_lading'=>'contenedor bill of lading aduana embarque arribo retraso',
                        'aduana_contenedores'=>'contenedor aduana arribo retrasado aforo retenido habilitado extraido',
                    ];
                    $principal = trim((string)($r->{$labelCol} ?? ''));
                    if ($principal === '') continue;
                    $texto = ($etiquetas[$tabla] ?? '').' '.$principal;
                    foreach ($extras as $e) if (!empty($r->{$e})) $texto .= ' ' . $r->{$e};
                    if ($texto === '') continue;
                    $rows[] = ['tipo'=>$tabla,'id'=>(string)$r->{$pk},'texto'=>mb_substr($texto,0,300)];
                }
            } catch (\Throwable $e) {}
        }
        $vectors = [];
        foreach (array_chunk($rows,32) as $group) {
            $emb = $this->embed(array_column($group,'texto'));
            if (!$emb) return 0;
            foreach ($emb as $i=>$v) { $group[$i]['vector']=$v; $vectors[]=$group[$i]; }
        }
        @file_put_contents($this->index, json_encode(['fecha'=>now()->toIso8601String(),'items'=>$vectors]));
        return count($vectors);
    }

    public function search(string $q, int $limit=12): array
    {
        if (!$this->available() || !is_file($this->index)) return [];
        $data = json_decode((string) file_get_contents($this->index), true);
        $items = $data['items'] ?? [];
        if (!$items) return [];
        $qv = $this->embed([$q])[0] ?? null;
        if (!$qv) return [];
        // Refuerzo por tipo según intención de la consulta (evita que "contenedor retrasado"
        // devuelva proveedores por similitud léxica genérica)
        $boost = [];
        $qq = mb_strtolower($q, 'UTF-8');
        if (preg_match('/contenedor|retrasad|atrasad|aduana|embarque|arribo|aforo|bill|b\/l|\bbl\b/u', $qq)) {
            $boost['aduana_contenedores'] = 0.30;
            $boost['aduana_bills_of_lading'] = 0.25;
            $boost['Nomenclador Proveedores'] = -0.08;
        }
        $tieneSolicitud = (bool) preg_match('/solicitud|pedido|expediente/u', $qq);
        $tieneContrato  = (bool) preg_match('/contrato|suministro/u', $qq);
        if ($tieneSolicitud) $boost['Solicitudes'] = 0.50;
        if ($tieneContrato)  $boost['Contratos'] = 0.50;
        if (!$tieneSolicitud && !$tieneContrato && preg_match('/proveedor|empresa proveedora/u', $qq)) $boost['Nomenclador Proveedores'] = 0.25;
        if (!$tieneSolicitud && !$tieneContrato && preg_match('/cliente/u', $qq)) $boost['Nomenclador Clientes'] = 0.25;

        $out=[];
        foreach ($items as $it) {
            $score = $this->cosine($qv, $it['vector'] ?? []);
            $score += $boost[$it['tipo']] ?? 0;
            if ($score > 0.28) $out[] = ['tipo'=>$it['tipo'],'id'=>$it['id'],'label'=>$it['texto'],'score'=>round($score,3)];
        }
        usort($out, fn($a,$b)=>$b['score']<=>$a['score']);
        return array_slice($out,0,$limit);
    }

    private function embed(array $texts): ?array
    {
        $url = rtrim(env('EMBEDDING_URL','http://127.0.0.1:8082'),'/').'/v1/embeddings';
        try {
            $r = Http::timeout(90)->post($url,['model'=>'nomic-embed-text','input'=>array_values($texts)]);
            if (!$r->successful()) return null;
            $rows=$r->json('data',[]);
            usort($rows,fn($a,$b)=>($a['index']??0)<=>($b['index']??0));
            return array_map(fn($x)=>$x['embedding']??[],$rows);
        } catch (\Throwable $e) { return null; }
    }

    private function cosine(array $a,array $b): float
    {
        $n=min(count($a),count($b)); $dot=$na=$nb=0.0;
        for($i=0;$i<$n;$i++){ $x=(float)$a[$i];$y=(float)$b[$i];$dot+=$x*$y;$na+=$x*$x;$nb+=$y*$y; }
        return ($na>0&&$nb>0)? $dot/(sqrt($na)*sqrt($nb)) : 0.0;
    }
}
