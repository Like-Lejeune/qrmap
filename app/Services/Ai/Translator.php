<?php
// app/Services/Ai/Translator.php
//
// Complète en français et en anglais les textes affichés aux visiteurs (noms
// d'étages, de pièces, de destinations, emplacements des QR codes) pour le bouton
// « Compléter FR ⇄ EN (IA) » de l'éditeur de plan. Chaque texte peut être saisi
// dans l'une ou l'autre langue (clients francophones et anglophones). Les
// traductions sont proposées, jamais enregistrées d'office : l'admin relit dans
// l'éditeur avant d'enregistrer.
//
//   Translator::fromConfig()->bilingual(['t0' => "Salle d'attente", 't1' => 'Main corridor']);
//   // ['t0' => ['lang'=>'fr','fr'=>"Salle d'attente",'en'=>'Waiting room'],
//   //  't1' => ['lang'=>'en','fr'=>'Couloir principal','en'=>'Main corridor']]

namespace App\Services\Ai;

use RuntimeException;

class Translator
{
    /** Textes envoyés au modèle par appel (au-delà, on découpe). */
    public const BATCH = 60;

    /** @param callable $llm fn(array $messages, array $responseFormat): array message assistant */
    public function __construct(private $llm)
    {
    }

    public static function fromConfig(): self
    {
        $client = ModelClient::fromConfig('low', 90);
        return new self(fn (array $messages, array $format) => $client->chat($messages, [], $format, 6000));
    }

    /**
     * Complète les deux langues : chaque texte peut être saisi en français OU en
     * anglais (clients francophones et anglophones) ; le modèle détecte sa langue
     * et renvoie la version française et la version anglaise.
     *
     * @param  array<string,string> $texts   clé => texte saisi (français ou anglais)
     * @param  string               $context nom du site / bâtiment, pour lever les ambiguïtés
     * @return array<string,array{lang:string,fr:string,en:string}>
     *         lang : 'fr' | 'en' | 'other' (nom propre, autre langue : recopié tel quel)
     */
    public function bilingual(array $texts, string $context = ''): array
    {
        $texts = array_filter(array_map(fn ($t) => trim((string) $t), $texts), fn ($t) => $t !== '');
        $out = [];
        foreach (array_chunk($texts, self::BATCH, true) as $chunk) {
            $out += $this->batch($chunk, $context);
        }
        return $out;
    }

    /**
     * Ancienne interface : traduction vers l'anglais seulement.
     * @return array<string,string> clé => texte anglais
     */
    public function toEnglish(array $texts, string $context = ''): array
    {
        return array_map(fn ($r) => $r['en'], $this->bilingual($texts, $context));
    }

    private function batch(array $texts, string $context): array
    {
        $items = [];
        foreach ($texts as $k => $t) {
            $items[] = ['key' => (string) $k, 'text' => mb_substr($t, 0, 255)];
        }

        $prompt = <<<TXT
Tu prépares les textes d'une application de navigation intérieure (QRMap) en français ET en anglais : noms d'étages, de pièces, de services et d'emplacements, tels qu'un visiteur les verra sur son téléphone. Chaque texte a été saisi soit en français, soit en anglais.

Pour chaque texte :
- "lang" : la langue du texte saisi, "fr" ou "en". "other" si c'est un nom propre, un sigle ou une autre langue (allemand…).
- "fr" : la version française ; "en" : la version anglaise. La version dans la langue saisie est le texte d'origine, sans changement.
- Style signalétique, clair et court (« Salle d'attente » ↔ « Waiting room », « Rez-de-chaussée » ↔ « Ground floor », « 1er étage » ↔ « 1st floor », « Urgences » ↔ « Emergency », « Ascenseur » ↔ « Elevator »).
- Garde tels quels les noms propres, sigles, codes et numéros (« Bâtiment B » ↔ « Building B », « Salle 101 » ↔ « Room 101 », « HRW » reste « HRW »). Pour "other", "fr" et "en" reprennent le texte d'origine.
- Une réponse par clé, sans explication.
TXT;
        if ($context !== '') {
            $prompt .= "\n\nLieu : " . mb_substr($context, 0, 200);
        }
        $prompt .= "\n\nTextes (JSON) :\n" . json_encode($items, JSON_UNESCAPED_UNICODE);

        $str = ['type' => 'string'];
        $format = [
            'type'        => 'json_schema',
            'json_schema' => [
                'name'   => 'qrmap_bilingual',
                'schema' => [
                    'type'       => 'object',
                    'properties' => [
                        'items' => [
                            'type'  => 'array',
                            'items' => [
                                'type'       => 'object',
                                'properties' => ['key' => $str, 'lang' => ['type' => 'string', 'enum' => ['fr', 'en', 'other']], 'fr' => $str, 'en' => $str],
                                'required'   => ['key', 'lang', 'fr', 'en'],
                            ],
                        ],
                    ],
                    'required'   => ['items'],
                ],
            ],
        ];

        $msg = ($this->llm)([['role' => 'user', 'content' => $prompt]], $format);
        $data = self::decode((string) ($msg['content'] ?? ''));
        if (!is_array($data)) {
            throw new RuntimeException('Réponse du modèle illisible');
        }
        $rows = $data['items'] ?? $data['translations'] ?? [];

        $out = [];
        foreach (is_array($rows) ? $rows : [] as $row) {
            if (!is_array($row) || !isset($row['key']) || !array_key_exists((string) $row['key'], $texts)) continue;
            $k = (string) $row['key'];
            $orig = $texts[$k];
            $lang = in_array($row['lang'] ?? null, ['fr', 'en', 'other'], true) ? $row['lang'] : 'fr';
            $fr = is_string($row['fr'] ?? null) && trim($row['fr']) !== '' ? trim($row['fr']) : $orig;
            $en = is_string($row['en'] ?? null) && trim($row['en']) !== '' ? trim($row['en']) : $orig;
            // La langue saisie garde toujours le texte d'origine
            if ($lang === 'fr') $fr = $orig;
            if ($lang === 'en') $en = $orig;
            if ($lang === 'other') { $fr = $orig; $en = $orig; }
            $out[$k] = ['lang' => $lang, 'fr' => mb_substr($fr, 0, 255), 'en' => mb_substr($en, 0, 255)];
        }
        return $out;
    }

    /** JSON du modèle, y compris s'il est entouré de texte ou de ```json. */
    public static function decode(string $content): ?array
    {
        $content = trim($content);
        $j = json_decode($content, true);
        if (is_array($j)) return $j;
        if (preg_match('/```(?:json)?\s*(\{.*\})\s*```/s', $content, $m)) {
            $j = json_decode($m[1], true);
            if (is_array($j)) return $j;
        }
        $a = strpos($content, '{');
        $b = strrpos($content, '}');
        if ($a !== false && $b > $a) {
            $j = json_decode(substr($content, $a, $b - $a + 1), true);
            if (is_array($j)) return $j;
        }
        return null;
    }
}
