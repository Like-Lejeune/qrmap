<?php
// app/Services/Ai/Translator.php
//
// Traduit en anglais les textes affichés aux visiteurs (noms d'étages, de pièces,
// de destinations, emplacements des QR codes) pour le bouton « Traduire en
// anglais (IA) » de l'éditeur de plan. Les traductions sont proposées, jamais
// enregistrées d'office : l'admin les relit dans l'éditeur avant d'enregistrer.
//
//   $t = Translator::fromConfig();
//   $t->toEnglish(['t0' => 'Salle d\'attente', 't1' => 'Bâtiment B'], 'Hôpital Laquintinie');
//   // ['t0' => 'Waiting room', 't1' => 'Building B']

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
     * @param  array<string,string> $texts   clé => texte français
     * @param  string               $context nom du site / bâtiment, pour lever les ambiguïtés
     * @return array<string,string>          clé => texte anglais (clés inconnues ignorées)
     */
    public function toEnglish(array $texts, string $context = ''): array
    {
        $texts = array_filter(array_map(fn ($t) => trim((string) $t), $texts), fn ($t) => $t !== '');
        $out = [];
        foreach (array_chunk($texts, self::BATCH, true) as $chunk) {
            $out += $this->batch($chunk, $context);
        }
        return $out;
    }

    private function batch(array $texts, string $context): array
    {
        $items = [];
        foreach ($texts as $k => $t) {
            $items[] = ['key' => (string) $k, 'fr' => mb_substr($t, 0, 255)];
        }

        $prompt = <<<TXT
Tu traduis en anglais les textes d'une application de navigation intérieure (QRMap) : noms d'étages, de pièces, de services et d'emplacements, tels qu'un visiteur anglophone les verra sur son téléphone.

Règles :
- Anglais clair et court, comme sur une signalétique (« Salle d'attente » → « Waiting room », « Rez-de-chaussée » → « Ground floor », « 1er étage » → « 1st floor », « Urgences » → « Emergency »).
- Garde tels quels les noms propres, sigles, codes et numéros (« Bâtiment B » → « Building B », « Salle 101 » → « Room 101 », « HRW » reste « HRW »).
- Un texte qui n'est pas en français (déjà en anglais, en allemand, un nom propre) est recopié sans changement.
- Une traduction par clé, sans ajouter d'explication.
TXT;
        if ($context !== '') {
            $prompt .= "\n\nLieu : " . mb_substr($context, 0, 200);
        }
        $prompt .= "\n\nTextes (JSON) :\n" . json_encode($items, JSON_UNESCAPED_UNICODE);

        $format = [
            'type'        => 'json_schema',
            'json_schema' => [
                'name'   => 'qrmap_translations',
                'schema' => [
                    'type'       => 'object',
                    'properties' => [
                        'translations' => [
                            'type'  => 'array',
                            'items' => [
                                'type'       => 'object',
                                'properties' => ['key' => ['type' => 'string'], 'en' => ['type' => 'string']],
                                'required'   => ['key', 'en'],
                            ],
                        ],
                    ],
                    'required'   => ['translations'],
                ],
            ],
        ];

        $msg = ($this->llm)([['role' => 'user', 'content' => $prompt]], $format);
        $data = self::decode((string) ($msg['content'] ?? ''));
        if (!is_array($data)) {
            throw new RuntimeException('Réponse du modèle illisible');
        }

        // Formats acceptés : {"translations":[{key,en}]} ou directement {"clé":"texte"}
        $pairs = [];
        if (isset($data['translations']) && is_array($data['translations'])) {
            foreach ($data['translations'] as $row) {
                if (is_array($row) && isset($row['key'], $row['en'])) {
                    $pairs[(string) $row['key']] = $row['en'];
                }
            }
        } else {
            $pairs = $data;
        }

        $out = [];
        foreach ($pairs as $k => $en) {
            if (array_key_exists($k, $texts) && is_string($en) && trim($en) !== '') {
                $out[$k] = mb_substr(trim($en), 0, 255);
            }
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
