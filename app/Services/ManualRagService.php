<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * RAG del manual. Usa embeddings locales (nomic-embed-text vía llama.cpp) y,
 * si no están disponibles, cae automáticamente a búsqueda léxica en español.
 */
class ManualRagService
{
    private const STOP = [
        'de','la','el','los','las','un','una','unos','unas','y','o','en','a','al','del','se','su','sus',
        'por','para','con','sin','sobre','como','más','mas','que','qué','cuando','donde','cual','cuales',
        'es','son','sido','ser','esta','este','estos','estas','no','si','sí','me','mi','mis','lo','le',
        'les','nos','ya','hay','todos','todas','cada','entre','hasta','desde',
    ];

    private array $chunks = [];
    private string $source;
    private string $cache;
    private string $lang = 'es';

    public function __construct()
    {
        $this->source = storage_path('app/ai/manual.txt');
        $this->cache = storage_path('app/ai/embeddings.json');
        $this->loadChunks();
    }

    private function loadChunks(): void
    {
        if (!is_file($this->source)) return;
        $text = (string) file_get_contents($this->source);
        $blocks = preg_split('/(?=<h[45]>)/i', $text) ?: [];
        foreach ($blocks as $b) {
            $plain = trim(preg_replace('/\s+/', ' ', strip_tags($b)));
            if (mb_strlen($plain) < 60) continue;
            foreach (mb_str_split($plain, 900) as $i => $part) {
                $this->chunks[] = ['text' => $part, 'id' => count($this->chunks) . '-' . $i];
            }
        }
    }

    /** Cambia el idioma del corpus del manual (requiere manual_en.txt generado). */
    public function setLanguage(string $lang): self
    {
        $lang = $lang === 'en' ? 'en' : 'es';
        if ($lang === $this->lang) return $this;
        $this->lang = $lang;
        $this->source = storage_path('app/ai/' . ($lang === 'en' ? 'manual_en.txt' : 'manual.txt'));
        $this->cache = storage_path('app/ai/' . ($lang === 'en' ? 'embeddings_en.json' : 'embeddings.json'));
        $this->chunks = [];
        $this->loadChunks();
        return $this;
    }

    public function available(): bool
    {
        return !empty($this->chunks);
    }

    public function mode(): string
    {
        return $this->embeddingsAvailable() ? 'semántico (nomic-embed-text)' : 'léxico (sin servicio de embeddings)';
    }

    public function search(string $query, int $limit = 3): array
    {
        $semantic = $this->semanticSearch($query, $limit);
        return $semantic ?? $this->lexicalSearch($query, $limit);
    }

    // -----------------------------------------------------------------
    // EMBEDDINGS
    // -----------------------------------------------------------------

    private function embeddingsAvailable(): bool
    {
        try {
            return Http::timeout(3)->get(rtrim(env('EMBEDDING_URL', 'http://127.0.0.1:8082'), '/') . '/health')->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function semanticSearch(string $query, int $limit): ?array
    {
        if (!$this->chunks || !$this->embeddingsAvailable()) return null;
        try {
            $vectors = $this->vectors();
            if (!$vectors) return null;
            $q = $this->embed([$query])[0] ?? null;
            if (!$q) return null;

            $scored = [];
            foreach ($this->chunks as $i => $chunk) {
                $v = $vectors[$i] ?? null;
                if (!$v) continue;
                $scored[] = [
                    'score' => round($this->cosine($q, $v), 4),
                    'text' => $chunk['text'],
                    'id' => $chunk['id'] ?? (string)$i,
                    'cite' => 'Manual SCCI #' . ($i + 1),
                ];
            }
            usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
            return array_values(array_filter(array_slice($scored, 0, $limit), fn($r) => $r['score'] > 0.15));
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function vectors(): array
    {
        $mtime = is_file($this->source) ? filemtime($this->source) : 0;
        if (is_file($this->cache)) {
            $data = json_decode((string) file_get_contents($this->cache), true);
            if (is_array($data) && ($data['mtime'] ?? 0) === $mtime
                && count($data['vectors'] ?? []) === count($this->chunks)) {
                return $data['vectors'];
            }
        }

        $vectors = [];
        foreach (array_chunk($this->chunks, 12) as $group) {
            $emb = $this->embed(array_column($group, 'text'));
            if (!$emb) return [];
            foreach ($emb as $v) $vectors[] = $v;
        }
        if (count($vectors) !== count($this->chunks)) return [];

        @file_put_contents($this->cache, json_encode(['mtime' => $mtime, 'vectors' => $vectors]));
        return $vectors;
    }

    private function embed(array $texts): ?array
    {
        $url = rtrim(env('EMBEDDING_URL', 'http://127.0.0.1:8082'), '/') . '/v1/embeddings';
        $r = Http::timeout(90)->post($url, [
            'model' => 'nomic-embed-text',
            'input' => array_values($texts),
        ]);
        if (!$r->successful()) return null;
        $rows = $r->json('data', []);
        if (!is_array($rows)) return null;
        usort($rows, fn($a, $b) => ($a['index'] ?? 0) <=> ($b['index'] ?? 0));
        $out = [];
        foreach ($rows as $row) {
            $v = $row['embedding'] ?? [];
            if (is_array($v) && $v) $out[] = $v;
        }
        return $out ?: null;
    }

    private function cosine(array $a, array $b): float
    {
        $n = min(count($a), count($b));
        $dot = $na = $nb = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $x = (float) $a[$i]; $y = (float) $b[$i];
            $dot += $x * $y; $na += $x * $x; $nb += $y * $y;
        }
        if ($na <= 0 || $nb <= 0) return 0.0;
        return $dot / (sqrt($na) * sqrt($nb));
    }

    // -----------------------------------------------------------------
    // RESPALDO LÉXICO
    // -----------------------------------------------------------------

    private function lexicalSearch(string $query, int $limit): array
    {
        if (!$this->chunks) return [];
        $q = $this->tokens($query);
        $scored = [];
        foreach ($this->chunks as $c) {
            $t = $this->tokens($c['text']);
            $score = 0;
            foreach ($q as $word) {
                if (in_array($word, $t, true)) $score += 2;
                elseif ($d = $this->closest($word, $t)) $score += 1;
            }
            if ($score > 0) $scored[] = ['score' => $score, 'text' => $c['text'], 'id' => $c['id'] ?? '', 'cite' => 'Manual SCCI'];
        }
        usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
        $out = array_slice($scored, 0, $limit);
        foreach ($out as $k => $r) $out[$k]['cite'] = 'Manual SCCI #' . ($k + 1);
        return $out;
    }

    private function tokens(string $s): array
    {
        $s = mb_strtolower($s, 'UTF-8');
        $s = strtr($s, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n']);
        $stop = self::STOP;
        if ($this->lang === 'en') {
            $stop = array_merge($stop, ['the','and','for','with','from','that','this','into','your','you','are','was','were','how','what','when','where','which','who','can','does','did','have','has','had','not','but','all','any','use','using','about','there','their','its']);
        }
        return array_values(array_filter(preg_split('/[^a-z0-9]+/', $s) ?: [],
            fn($w) => strlen($w) > 2 && !in_array($w, $stop, true)));
    }

    private function closest(string $word, array $tokens): ?string
    {
        $best = null; $dist = 3;
        foreach ($tokens as $t) {
            if (abs(strlen($t) - strlen($word)) > 2) continue;
            $d = levenshtein($word, $t);
            if ($d < $dist) { $dist = $d; $best = $t; }
        }
        return $best;
    }
}
