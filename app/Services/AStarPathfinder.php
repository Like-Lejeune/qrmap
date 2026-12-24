<?php
// app/Services/AStarPathfinder.php
//
// Algorithme A* sur grille.
//
// Le calcul courant est search3() (v3, en mètres : contour, types de zones, portes).
// Le modèle décrit ci-dessous (v2) ne sert plus que de secours, quand v3 ne trouve
// aucun passage (porte ou contour mal placé).
//
// MODÈLE DE NAVIGATION v2
// - Tout l'espace du plan est navigable par défaut.
// - Les ZONES DE CIRCULATION (couloir, hall, allée, ascenseur, escalier...)
//   ne bloquent jamais.
// - Les autres pièces sont des obstacles pleins, sauf la pièce de DÉPART et
//   la pièce d'ARRIVÉE, traitées comme suit.
//
// ── PORTES (v2) ───────────────────────────────────────────────────────────
// Une pièce peut déclarer une ou plusieurs portes :
//   'doors' => [ ['x'=>%, 'y'=>%, 'main'=>true], ['x'=>%, 'y'=>%] ]
// L'ancien format 'door' => ['x'=>%, 'y'=>%] reste accepté.
//
// Une pièce de départ ou d'arrivée qui a des portes devient une « pièce à
// murs » : l'intérieur est libre, le contour est un mur, et seules les portes
// sont ouvertes.
//
// - DÉPART dans une pièce (QR code posé dans la pièce) :
//     • une porte est marquée 'main' => le tracé SORT par cette porte ;
//     • sinon => il sort par la porte la plus favorable au trajet ;
//     • si la porte principale est bloquée sur le plan, il essaie les autres.
// - ARRIVÉE dans une pièce :
//     • cible « la pièce » (targetPoint) => le tracé s'arrête à la porte la
//       plus proche du trajet, parmi toutes les portes ;
//     • cible un point précis (end_point enregistré, guichet, lit...) => le
//       tracé entre par une porte puis rejoint ce point.
// - Sans porte déclarée : comportement historique inchangé.
// - Si les portes sont mal placées et qu'aucun chemin n'existe, on relance
//   avec l'ancien modèle (sans murs), puis ligne droite en dernier recours.
//
// Aucun contrôleur n'a besoin de changer : find($rooms, $from, $to, $solidEnd)
// garde sa signature, et targetPoint() renvoie une cible « n'importe quelle
// porte de la pièce » quand la pièce en a.
//
// MULTI-ÉTAGES : findConnectorRoom() localise ascenseur / escalier.

namespace App\Services;

class AStarPathfinder
{
    // Résolution de la grille (identique au portage JS qrmap-pathfinder.js)
    public const GRID = 100;

    // Demi-largeur d'ouverture d'une porte, en cases (1 => 3 cases de large)
    private const DOOR_HALF = 1;

    // Tolérance (en %) pour rattacher un point d'arrivée posé sur un mur
    private const EDGE_TOL = 0.75;

    // Mots-clés reconnus dans les noms de pièces, en français ET en anglais
    // (un client anglophone nomme ses zones « Corridor », « Elevator »…).
    // À garder identiques dans partials/qrmap-pathfinder.blade.php (calcul sur le téléphone)
    // et dans la fonction typeOf() de admin/plan-editor.blade.php.
    public const OPEN_KEYWORDS = [
        'couloir', 'hall', 'accueil', 'sortie', 'entrée', 'entree',
        'escalier', 'ascenseur', 'attente', 'circulation', 'palier',
        'allée', 'allee', 'galerie', 'lobby', 'lounge', 'foyer',
        'terrasse', 'passage', 'rampe', 'esplanade', 'parvis',
        // anglais
        'corridor', 'reception', 'entrance', 'exit', 'stair', 'elevator', 'lift',
        'landing', 'waiting', 'walkway', 'aisle', 'gallery', 'terrace', 'ramp',
        'concourse', 'atrium',
    ];

    public const CONNECTOR_KEYWORDS = [
        'ascenseur', 'escalier', 'palier', 'élévateur', 'elevateur',
        'stair', 'elevator', 'lift', 'landing',
    ];

    /**
     * Calcule le chemin entre deux points d'un étage.
     *
     * @param  array  $rooms     Pièces [{id, x, y, w, h, name, doors?, door?}] (en %)
     * @param  array  $from      Départ ['x','y'] (en %)
     * @param  array  $to        Arrivée ['x','y'] (en %). Si 'any_door' => true
     *                           (renvoyé par targetPoint), le tracé vise la porte
     *                           la plus proche de la pièce concernée.
     * @param  bool   $solidEnd  true quand $to est sur une porte / un mur : la
     *                           pièce d'arrivée n'est pas traversée.
     * @param  array|null $plan  Contour et dimensions de l'étage (planOf). Sans plan :
     *                           ancien calcul seulement.
     * @return array             Waypoints [['x'=>float,'y'=>float]]
     */
    public function find(array $rooms, array $from, array $to, bool $solidEnd = false, ?array $plan = null): ?array
    {
        if ($plan && $plan['w'] > 0 && $plan['d'] > 0) {
            $path = $this->search3($rooms, $from, $to, $solidEnd, $plan, false)
                 ?? $this->search3($rooms, $from, $to, $solidEnd, $plan, true);
            if ($path !== null) {
                return $path;
            }
        }

        // 1) règles complètes  2) porte principale bloquée : toutes les portes
        // 3) ancien modèle sans murs
        $path = $this->search($rooms, $from, $to, $solidEnd, false)
             ?? $this->search($rooms, $from, $to, $solidEnd, false, true)
             ?? $this->search($rooms, $from, $to, $solidEnd, true);

        if ($path !== null) {
            return $path;
        }

        // Dernier recours : ligne droite (mieux que rien côté UI)
        return [
            ['x' => round((float) $from['x'], 1), 'y' => round((float) $from['y'], 1)],
            ['x' => round((float) $to['x'], 1),   'y' => round((float) $to['y'], 1)],
        ];
    }

    // ═══════════════════════════════════════════════════════════════════════
    // MOTEUR v3 — en mètres, d'après les vraies formes
    //
    // Réplique EXACTE de search3() dans partials/qrmap-pathfinder.blade.php (calcul sur
    // le téléphone) : toute modification doit être faite des deux côtés. Le test
    // PathfinderV3Test compare les deux résultats.
    //
    // - Hors du contour : interdit. Dans le contour, le vide est une circulation.
    // - Une fente de moins de 0,9 m entre deux murs n'est pas un passage.
    // - Chaque zone a un type (zoneOf) : circ, pass, conn, room, block.
    // - Le trajet s'écarte des murs et évite les virages inutiles.
    // ═══════════════════════════════════════════════════════════════════════
    private const MIN_CELL  = 0.25;
    private const MAX_CELLS = 160;
    private const GAP_M     = 0.9;
    private const CLEAR_M   = 2.0;
    private const TURN_M    = 3.0;
    private const COST      = ['circ' => 10, 'conn' => 30, 'pass' => 30, 'inside' => 10, 'voidIn' => 11, 'voidOut' => 40, 'wait' => 18];
    public const ZONES      = ['circ', 'pass', 'conn', 'room', 'block'];
    private const WAIT_RE   = '/attente|waiting|lounge/';
    private const PASS_RE   = '/\b(espace vert|espaces verts|jardin|pelouse|gazon|parking|stationnement|cour|parc|patio|garden|lawn|green area|courtyard|car park)\b/';
    private const BLOCK_RE  = '/\b(bassin|fontaine|chantier|pond|fountain|construction site)\b/';

    /** Type d'une zone : celui choisi dans l'éditeur, sinon déduit du nom. */
    public static function zoneOf(array $room): string
    {
        if (in_array($room['zone'] ?? null, self::ZONES, true)) {
            return $room['zone'];
        }
        $n = mb_strtolower((string) ($room['name'] ?? ''));
        foreach (self::CONNECTOR_KEYWORDS as $kw) {
            if ($kw !== 'palier' && $kw !== 'landing' && str_contains($n, $kw)) return 'conn';
        }
        if (self::isOpenZone($n)) return 'circ';
        if (preg_match(self::BLOCK_RE, $n)) return 'block';
        if (preg_match(self::PASS_RE, $n)) return 'pass';
        return 'room';
    }

    private static function isSolid(string $zone): bool
    {
        return $zone === 'room' || $zone === 'block';
    }

    /** Contour et dimensions d'un étage, à passer à find(). */
    public static function planOf($floor): ?array
    {
        if (!$floor || config('qrmap.pathfinder') === 'v2') {
            return null;
        }
        $m = $floor->building?->model_3d ?? [];

        return [
            'outline' => $floor->outline,
            'w' => (float) (($m['width_m'] ?? 0) ?: 40),
            'd' => (float) (($m['depth_m'] ?? 0) ?: 25),
        ];
    }

    private function outlineMeters($outline, float $W, float $D): ?array
    {
        if (!is_array($outline) || count($outline) < 3) return null;
        $outline = array_values($outline);
        $out = [];
        $n = count($outline);
        for ($i = 0; $i < $n; $i++) {
            $p = $outline[$i];
            $q = $outline[($i + 1) % $n];
            $x = (float) $p['x']; $y = (float) $p['y']; $x2 = (float) $q['x']; $y2 = (float) $q['y'];
            $out[] = [$x / 100 * $W, $y / 100 * $D];
            if (!isset($p['cx'], $p['cy'])) continue;
            $cx = (float) $p['cx']; $cy = (float) $p['cy'];
            for ($s = 1; $s < 12; $s++) {
                $t = $s / 12; $u = 1 - $t;
                $out[] = [($u * $u * $x + 2 * $u * $t * $cx + $t * $t * $x2) / 100 * $W, ($u * $u * $y + 2 * $u * $t * $cy + $t * $t * $y2) / 100 * $D];
            }
        }
        return $out;
    }

    private function inPoly(array $poly, float $x, float $y): bool
    {
        $inside = false;
        $n = count($poly);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $a = $poly[$i]; $b = $poly[$j];
            if (($a[1] > $y) !== ($b[1] > $y) && $x < ($b[0] - $a[0]) * ($y - $a[1]) / ($b[1] - $a[1]) + $a[0]) $inside = !$inside;
        }
        return $inside;
    }

    private function shapeOf(array $room, float $W, float $D, float $c): array
    {
        $x = (float) $room['x'] / 100 * $W; $y = (float) $room['y'] / 100 * $D;
        $w = (float) $room['w'] / 100 * $W; $h = (float) $room['h'] / 100 * $D;
        $s = ['kind' => 'rect', 'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h, 'bx' => $x, 'by' => $y, 'bw' => $w, 'bh' => $h];
        $shape = $room['shape'] ?? null;
        if ($shape === 'circle') {
            $s['kind'] = 'circle';
        } elseif ($shape === 'poly' && is_array($room['points'] ?? null) && count($room['points']) >= 3) {
            $s['kind'] = 'poly';
            $s['pts'] = array_map(fn ($p) => [(float) $p[0] / 100 * $W, (float) $p[1] / 100 * $D], array_values($room['points']));
        }
        if ($s['kind'] === 'rect') {
            if ($w < $c) { $s['x'] = $x + $w / 2 - $c / 2; $s['w'] = $c; }
            if ($h < $c) { $s['y'] = $y + $h / 2 - $c / 2; $s['h'] = $c; }
        }
        return $s;
    }

    private function inShape(array $s, float $x, float $y): bool
    {
        if ($x < $s['x'] || $x >= $s['x'] + $s['w'] || $y < $s['y'] || $y >= $s['y'] + $s['h']) return false;
        if ($s['kind'] === 'rect') return true;
        if ($s['kind'] === 'poly') return $this->inPoly($s['pts'], $x, $y);
        $dx = ($x - $s['x'] - $s['w'] / 2) / ($s['w'] / 2);
        $dy = ($y - $s['y'] - $s['h'] / 2) / ($s['h'] / 2);
        return $dx * $dx + $dy * $dy <= 1;
    }

    /** Recherche v3 (voir l'en-tête). Points en %, ou null si aucun trajet. */
    private function search3(array $rooms, array $from, array $to, bool $solidEnd, array $plan, bool $anyExit): ?array
    {
        $rooms = array_values($rooms);
        $W = $plan['w']; $D = $plan['d'];
        $c  = max(self::MIN_CELL, max($W, $D) / self::MAX_CELLS);
        $nx = max(1, (int) ceil($W / $c - 1e-9));
        $ny = max(1, (int) ceil($D / $c - 1e-9));
        $N  = $nx * $ny;
        $cellX = fn ($m) => max(0, min($nx - 1, (int) floor($m / $c)));
        $cellY = fn ($m) => max(0, min($ny - 1, (int) floor($m / $c)));
        $sx = (float) $from['x'] / 100 * $W; $sy = (float) $from['y'] / 100 * $D;
        $tx = (float) $to['x'] / 100 * $W;   $ty = (float) $to['y'] / 100 * $D;
        $start = $cellY($sy) * $nx + $cellX($sx);

        $shapes  = array_map(fn ($r) => $this->shapeOf($r, $W, $D, $c), $rooms);
        $zones   = array_map(fn ($r) => self::zoneOf($r), $rooms);
        $outline = $this->outlineMeters($plan['outline'] ?? null, $W, $D);

        // ── 1. Coût de chaque case ; owner : -1 libre, -2 dehors, i = pièce pleine
        $cost   = array_fill(0, $N, $outline ? self::COST['voidIn'] : self::COST['voidOut']);
        $owner  = array_fill(0, $N, -1);
        $isVoid = array_fill(0, $N, true);
        if ($outline) {
            for ($j = 0; $j < $ny; $j++)
                for ($i = 0; $i < $nx; $i++)
                    if (!$this->inPoly($outline, ($i + .5) * $c, ($j + .5) * $c)) $owner[$j * $nx + $i] = -2;
        }
        // Cases couvertes par une forme : [indice, colonne, ligne]
        $cover = function (array $s) use ($cellX, $cellY, $nx, $c) {
            $i0 = $cellX($s['x']); $i1 = $cellX($s['x'] + $s['w']); $j0 = $cellY($s['y']); $j1 = $cellY($s['y'] + $s['h']);
            for ($j = $j0; $j <= $j1; $j++)
                for ($i = $i0; $i <= $i1; $i++)
                    if ($this->inShape($s, ($i + .5) * $c, ($j + .5) * $c)) yield [$j * $nx + $i, $i, $j];
        };
        foreach (['pass', 'circ', 'conn'] as $z) {
            foreach ($shapes as $i => $s) {
                if ($zones[$i] !== $z) continue;
                $v = $z === 'circ' && preg_match(self::WAIT_RE, mb_strtolower((string) ($rooms[$i]['name'] ?? ''))) ? self::COST['wait'] : self::COST[$z];
                foreach ($cover($s) as [$k]) {
                    if ($z !== 'circ' || $isVoid[$k] || $cost[$k] > $v) $cost[$k] = $v;
                    $isVoid[$k] = false;
                }
            }
        }

        // ── 2. Pièces pleines ; départ et arrivée « à murs »
        $destIdx = $this->destRoomIndex($rooms, $to, $solidEnd);
        $inner = fn ($a, $b) => $a['bx'] >= $b['bx'] - .01 && $a['by'] >= $b['by'] - .01
            && $a['bx'] + $a['bw'] <= $b['bx'] + $b['bw'] + .01 && $a['by'] + $a['bh'] <= $b['by'] + $b['bh'] + .01;
        $doorR = max(.6, 1.5 * $c);
        $openings = [];
        $addDoors = function (array $list) use (&$openings, $W, $D, $doorR) {
            foreach ($list as $d) $openings[] = [$d['x'] / 100 * $W, $d['y'] / 100 * $D, $d['w'] !== null ? max($doorR, $d['w'] / 100 * $W / 2) : $doorR];
        };
        foreach ($rooms as $i => $room) {
            if (!self::isSolid($zones[$i])) continue;
            $s = $shapes[$i];
            $doors = $zones[$i] === 'block' ? [] : $this->doorsOf($room);
            $hasStart = $this->inShape($s, $sx, $sy);
            $hasEnd   = !$solidEnd && $this->inShape($s, $tx, $ty);
            if ($hasStart && $doors) {
                $main = array_values(array_filter($doors, fn ($d) => $d['main']));
                $addDoors($main && !$anyExit ? $main : $doors);
            } elseif ($i === $destIdx) {
                $addDoors($doors);
            } elseif ($hasStart || $hasEnd) {
                foreach ($cover($s) as [$k]) if ($owner[$k] === -1) { $cost[$k] = self::COST['inside']; $isVoid[$k] = false; }
                continue;
            } else {
                // Obstacle plein, sauf les circulations dessinées à l'intérieur (hall d'un bâtiment…)
                $holes = [];
                foreach ($shapes as $j => $t) if ($j !== $i && !self::isSolid($zones[$j]) && $inner($t, $s)) $holes[] = $t;
                foreach ($cover($s) as [$k, $cx, $cy]) {
                    if ($owner[$k] === -2) continue;
                    if ($zones[$i] !== 'block') {
                        foreach ($holes as $t) if ($this->inShape($t, ($cx + .5) * $c, ($cy + .5) * $c)) continue 2;
                    }
                    $owner[$k] = $i;
                }
                continue;
            }
            // Murs : cases de la pièce qui touchent l'extérieur de la pièce
            foreach ($cover($s) as [$k, $cx, $cy]) {
                $x = ($cx + .5) * $c; $y = ($cy + .5) * $c;
                if ($this->inShape($s, $x - $c, $y) && $this->inShape($s, $x + $c, $y) && $this->inShape($s, $x, $y - $c) && $this->inShape($s, $x, $y + $c)) {
                    if ($owner[$k] === -1) { $cost[$k] = self::COST['inside']; $isVoid[$k] = false; }
                } elseif ($owner[$k] === -1) {
                    $owner[$k] = $i;
                }
            }
        }

        // ── 3. Fentes : vide coincé entre deux murs à moins de GAP_M
        $slit = [];
        $scan = function (int $len, callable $at, bool $horiz) use (&$slit, &$owner, &$isVoid, $shapes, $c) {
            $from0 = -1;
            for ($i = 0; $i < $len; $i++) {
                $k = $at($i);
                if ($owner[$k] === -1 && $isVoid[$k]) { if ($from0 < 0) $from0 = $i; continue; }
                if ($from0 > 0 && $owner[$k] !== -1 && $owner[$at($from0 - 1)] !== -1) {
                    $a = $owner[$at($from0 - 1)]; $b = $owner[$k];
                    if ($a >= 0 && $b >= 0 && $shapes[$a]['kind'] === 'rect' && $shapes[$b]['kind'] === 'rect') {
                        $width = $horiz ? $shapes[$b]['bx'] - $shapes[$a]['bx'] - $shapes[$a]['bw'] : $shapes[$b]['by'] - $shapes[$a]['by'] - $shapes[$a]['bh'];
                    } else {
                        $width = ($i - $from0) * $c;
                    }
                    if ($width < self::GAP_M) for ($m = $from0; $m < $i; $m++) $slit[] = $at($m);
                }
                $from0 = -1;
            }
        };
        for ($j = 0; $j < $ny; $j++) $scan($nx, fn ($i) => $j * $nx + $i, true);
        for ($i = 0; $i < $nx; $i++) $scan($ny, fn ($j) => $j * $nx + $i, false);
        foreach ($slit as $k) $owner[$k] = -2;

        // ── 4. Portes : ouverture ronde autour de la porte
        foreach ($openings as [$x, $y, $r]) {
            $i0 = $cellX($x - $r); $i1 = $cellX($x + $r); $j0 = $cellY($y - $r); $j1 = $cellY($y + $r);
            for ($j = $j0; $j <= $j1; $j++)
                for ($i = $i0; $i <= $i1; $i++) {
                    $dx = ($i + .5) * $c - $x; $dy = ($j + .5) * $c - $y; $k = $j * $nx + $i;
                    if ($dx * $dx + $dy * $dy <= $r * $r && !($outline && $owner[$k] === -2 && !$this->inPoly($outline, ($i + .5) * $c, ($j + .5) * $c))) {
                        if ($owner[$k] !== -1) $cost[$k] = self::COST['inside'];
                        $owner[$k] = -1;
                    }
                }
        }

        // Cibles : les portes de la pièce, ou le point demandé
        $targets = [['x' => (float) $to['x'], 'y' => (float) $to['y']]];
        if ($destIdx !== null && !empty($to['any_door'])) {
            $list = array_values(array_filter($this->doorsOf($rooms[$destIdx]),
                fn ($d) => empty($to['only_door']) || (abs($d['x'] - $to['x']) < 0.05 && abs($d['y'] - $to['y']) < 0.05)));
            if ($list) $targets = $list;
        }
        $goalAt = []; $goals = [];
        foreach ($targets as $i => $t) {
            $gx = $cellX($t['x'] / 100 * $W); $gy = $cellY($t['y'] / 100 * $D); $k = $gy * $nx + $gx;
            $goalAt[$k] ??= $i;
            $owner[$k] = -1;
            $goals[] = [$gx, $gy];
        }
        $owner[$start] = -1;

        // ── 5. Distance aux murs (cinquièmes de case), puis coût d'éloignement
        $dist = [];
        for ($k = 0; $k < $N; $k++) $dist[$k] = $owner[$k] === -1 ? 1000000 : 0;
        for ($j = 0; $j < $ny; $j++) for ($i = 0; $i < $nx; $i++) {
            $k = $j * $nx + $i; $d = $dist[$k];
            if ($d === 0) continue;
            if ($i > 0 && $dist[$k - 1] + 5 < $d) $d = $dist[$k - 1] + 5;
            if ($j > 0) {
                if ($dist[$k - $nx] + 5 < $d) $d = $dist[$k - $nx] + 5;
                if ($i > 0 && $dist[$k - $nx - 1] + 7 < $d) $d = $dist[$k - $nx - 1] + 7;
                if ($i < $nx - 1 && $dist[$k - $nx + 1] + 7 < $d) $d = $dist[$k - $nx + 1] + 7;
            }
            $dist[$k] = $d;
        }
        $reach = max(5, (int) floor(self::CLEAR_M / $c * 5));
        for ($j = $ny - 1; $j >= 0; $j--) for ($i = $nx - 1; $i >= 0; $i--) {
            $k = $j * $nx + $i; $d = $dist[$k];
            if ($d === 0) continue;
            if ($i < $nx - 1 && $dist[$k + 1] + 5 < $d) $d = $dist[$k + 1] + 5;
            if ($j < $ny - 1) {
                if ($dist[$k + $nx] + 5 < $d) $d = $dist[$k + $nx] + 5;
                if ($i < $nx - 1 && $dist[$k + $nx + 1] + 7 < $d) $d = $dist[$k + $nx + 1] + 7;
                if ($i > 0 && $dist[$k + $nx - 1] + 7 < $d) $d = $dist[$k + $nx - 1] + 7;
            }
            $dist[$k] = $d;
        }
        for ($k = 0; $k < $N; $k++) if ($owner[$k] === -1 && $dist[$k] < $reach) $cost[$k] += intdiv(14 * ($reach - $dist[$k]), $reach);

        // ── 6. A* sur (case, direction) : les virages ont un coût
        $DX = [1, 1, 0, -1, -1, -1, 0, 1]; $DY = [0, 1, 1, 1, 0, -1, -1, -1];
        $turn = (int) floor(self::TURN_M / $c * 100);
        $TURN = [0, $turn, $turn, $turn * 3, $turn * 4];
        $h = function (int $x, int $y) use ($goals) {
            $best = PHP_INT_MAX;
            foreach ($goals as [$gx, $gy]) {
                $a = abs($x - $gx); $b = abs($y - $gy);
                $d = $a > $b ? 10 * $a + 4 * $b : 10 * $b + 4 * $a;
                if ($d < $best) $best = $d;
            }
            return $best * 10;
        };
        $shift = 1048576;
        $g = []; $prev = []; $done = [];
        $heap = new \SplMinHeap();
        $s0 = $start * 9 + 8;
        $g[$s0] = 0;
        $heap->insert($h($start % $nx, intdiv($start, $nx)) * $shift + $s0);
        $end = -1;
        while (!$heap->isEmpty()) {
            $st = $heap->extract() % $shift;
            if (isset($done[$st])) continue;
            $done[$st] = true;
            $dir = $st % 9; $k = intdiv($st, 9); $x = $k % $nx; $y = intdiv($k, $nx);
            if (isset($goalAt[$k])) { $end = $st; break; }
            for ($d = 0; $d < 8; $d++) {
                $x2 = $x + $DX[$d]; $y2 = $y + $DY[$d];
                if ($x2 < 0 || $y2 < 0 || $x2 >= $nx || $y2 >= $ny) continue;
                $k2 = $y2 * $nx + $x2;
                if ($owner[$k2] !== -1) continue;
                if (($d & 1) && ($owner[$y * $nx + $x2] !== -1 || $owner[$y2 * $nx + $x] !== -1)) continue;
                $st2 = $k2 * 9 + $d;
                if (isset($done[$st2])) continue;
                $a = $dir === 8 ? 0 : abs($d - $dir);
                if ($a > 4) $a = 8 - $a;
                $t = $g[$st] + (($d & 1) ? 14 : 10) * $cost[$k2] + $TURN[$a];
                if (!isset($g[$st2]) || $t < $g[$st2]) {
                    $g[$st2] = $t; $prev[$st2] = $st;
                    $heap->insert(($t + $h($x2, $y2)) * $shift + $st2);
                }
            }
        }
        if ($end < 0) return null;

        // ── 7. Points de virage, en mètres
        $cells = [];
        for ($st = $end; $st !== null; $st = $prev[$st] ?? null) { $k = intdiv($st, 9); $cells[] = [$k % $nx, intdiv($k, $nx)]; }
        $cells = array_reverse($cells);
        $pts = [];
        foreach ($cells as $i => $p) {
            $a = $cells[$i - 1] ?? null; $b = $cells[$i + 1] ?? null;
            if ($a && $b && $b[0] - $p[0] === $p[0] - $a[0] && $b[1] - $p[1] === $p[1] - $a[1]) continue;
            $pts[] = [($p[0] + .5) * $c, ($p[1] + .5) * $c];
        }
        $goal = $targets[$goalAt[intdiv($end, 9)]];
        $ex = $goal['x'] / 100 * $W; $ey = $goal['y'] / 100 * $D;
        $n = count($pts);
        if ($n < 2) {
            $pts = [[$sx, $sy], [$ex, $ey]];
        } else {
            // Départ et arrivée exacts : le premier et le dernier tronçon restent d'équerre
            $square = function (int $p, int $q, float $x, float $y) use (&$pts) {
                if ($pts[$p][0] === $pts[$q][0]) $pts[$q][0] = $x; elseif ($pts[$p][1] === $pts[$q][1]) $pts[$q][1] = $y;
            };
            if ($n > 2) { $square(0, 1, $sx, $sy); if ($n > 3) $square($n - 1, $n - 2, $ex, $ey); }
            $pts[0] = [$sx, $sy]; $pts[$n - 1] = [$ex, $ey];
        }

        // ── 8. Lissage : on remplace un détour par une ligne droite si elle ne coûte pas plus
        $line = function (array $a, array $b) use ($c, $nx, $cellX, $cellY, $owner, $cost) {
            $L = sqrt(($b[0] - $a[0]) * ($b[0] - $a[0]) + ($b[1] - $a[1]) * ($b[1] - $a[1]));
            $n = max(1, (int) ceil($L / ($c / 2)));
            $sum = 0;
            for ($i = 0; $i <= $n; $i++) {
                $k = $cellY($a[1] + ($b[1] - $a[1]) * $i / $n) * $nx + $cellX($a[0] + ($b[0] - $a[0]) * $i / $n);
                if ($owner[$k] !== -1) return INF;
                $sum += $cost[$k];
            }
            return $sum / ($n + 1) * $L * 100 / 10;
        };
        $n = count($pts);
        $best = array_fill(0, $n, INF); $back = array_fill(0, $n, -1); $bend = self::TURN_M * 100;
        $best[0] = 0;
        for ($j = 1; $j < $n; $j++)
            for ($i = 0; $i < $j; $i++) {
                $l = $line($pts[$i], $pts[$j]);
                if ($l === INF && $j === $i + 1) $l = 1e9;
                $v = $best[$i] + $l + ($i > 0 ? $bend : 0);
                if ($v < $best[$j] - 1e-6) { $best[$j] = $v; $back[$j] = $i; }
            }
        $out = [];
        for ($i = $n - 1; $i >= 0; $i = $back[$i]) $out[] = ['x' => round($pts[$i][0] / $W * 100, 2), 'y' => round($pts[$i][1] / $D * 100, 2)];

        return array_reverse($out);
    }

    /**
     * Une recherche A*. $legacy = true : ancien modèle (aucune pièce à murs).
     * $anyExit = true : la porte principale n'est plus imposée à la sortie.
     * Renvoie null si aucun chemin.
     */
    private function search(array $rooms, array $from, array $to, bool $solidEnd, bool $legacy, bool $anyExit = false): ?array
    {
        $G = self::GRID;

        $startX = $this->cell((float) $from['x']);
        $startY = $this->cell((float) $from['y']);
        $endX   = $this->cell((float) $to['x']);
        $endY   = $this->cell((float) $to['y']);

        // ── 1. Pièce d'arrivée « à murs » et cellules cibles ───────────────
        $destIdx = $legacy ? null : $this->destRoomIndex($rooms, $to, $solidEnd);
        $goals   = [[$endX, $endY]];

        if ($destIdx !== null && !empty($to['any_door'])) {
            $goals = [];
            foreach ($this->doorsOf($rooms[$destIdx]) as $d) {
                // 'only_door' : porte imposée par l'admin, on ne vise qu'elle
                if (!empty($to['only_door'])
                    && (abs($d['x'] - $to['x']) >= 0.05 || abs($d['y'] - $to['y']) >= 0.05)) {
                    continue;
                }
                $o = $this->doorOpening($rooms[$destIdx], $d);
                $goals[] = $o['goal'];
            }
            if (!$goals) {
                $goals = [[$endX, $endY]];
            }
        }

        // ── 2. Grille : 0 = libre, 1 = mur ────────────────────────────────
        $grid     = array_fill(0, $G, array_fill(0, $G, 0));
        $walled   = [];   // [roomIndex, doors à ouvrir]
        $openings = [];   // cellules à libérer à la fin

        foreach ($rooms as $i => $room) {
            if (self::isOpenZone($room['name'] ?? '')) {
                continue;
            }

            [$rx, $ry, $rw, $rh] = $this->rect($room);
            $doors   = $legacy ? [] : $this->doorsOf($room);
            $inStart = $this->pointInRect($startX, $startY, $rx, $ry, $rw, $rh);

            // Pièce de départ avec portes : on sort par la porte principale,
            // sinon par n'importe quelle porte.
            if ($inStart && $doors) {
                $main = array_values(array_filter($doors, fn($d) => $d['main']));
                $walled[] = [$i, ($main && !$anyExit) ? $main : $doors];
                continue;
            }
            // Pièce d'arrivée avec portes : on entre par n'importe quelle porte.
            if ($i === $destIdx) {
                $walled[] = [$i, $doors];
                continue;
            }
            // Comportement historique
            if ($inStart) {
                continue;
            }
            if (!$solidEnd && $this->pointInRect($endX, $endY, $rx, $ry, $rw, $rh)) {
                continue;
            }

            for ($cy = max(0, $ry); $cy < min($ry + $rh, $G); $cy++) {
                for ($cx = max(0, $rx); $cx < min($rx + $rw, $G); $cx++) {
                    $grid[$cy][$cx] = 1;
                }
            }
        }

        // Murs des pièces de départ / d'arrivée (contour seulement)
        foreach ($walled as [$i, $doors]) {
            [$rx, $ry, $rw, $rh] = $this->rect($rooms[$i]);
            $x2 = $rx + $rw - 1;
            $y2 = $ry + $rh - 1;
            for ($cy = $ry; $cy <= $y2; $cy++) {
                for ($cx = $rx; $cx <= $x2; $cx++) {
                    if (($cx === $rx || $cx === $x2 || $cy === $ry || $cy === $y2)
                        && $cx >= 0 && $cy >= 0 && $cx < $G && $cy < $G) {
                        $grid[$cy][$cx] = 1;
                    }
                }
            }
            foreach ($doors as $d) {
                array_push($openings, ...$this->doorOpening($rooms[$i], $d)['cells']);
            }
        }

        // Percer les portes (y compris devant et derrière, même si une autre
        // pièce touche le mur), puis libérer départ et cibles.
        foreach ($openings as [$cx, $cy]) {
            $grid[$cy][$cx] = 0;
        }
        $grid[$startY][$startX] = 0;
        foreach ($goals as [$gx, $gy]) {
            $grid[$gy][$gx] = 0;
        }

        // ── 3. A* (plusieurs cibles possibles) ─────────────────────────────
        $isGoal = [];
        foreach ($goals as [$gx, $gy]) {
            $isGoal[$gy * $G + $gx] = true;
        }
        $h = function ($x, $y) use ($goals) {
            $best = INF;
            foreach ($goals as [$gx, $gy]) {
                $d = abs($x - $gx) + abs($y - $gy);   // Manhattan
                if ($d < $best) $best = $d;
            }
            return $best;
        };

        $open     = new \SplMinHeap();
        $closed   = [];
        $cameFrom = [];
        $gScore   = [];

        $startKey = $startY * $G + $startX;
        $gScore[$startKey] = 0;
        $open->insert([$h($startX, $startY), $startX, $startY]);

        $directions = [[0,1],[0,-1],[1,0],[-1,0],[1,1],[1,-1],[-1,1],[-1,-1]];
        $found = null;
        $iterations = 0;
        $maxIterations = $G * $G * 2;

        while (!$open->isEmpty() && $iterations++ < $maxIterations) {
            [, $cx, $cy] = $open->extract();
            $ck = $cy * $G + $cx;

            if (isset($isGoal[$ck])) {
                $found = [$cx, $cy];
                break;
            }
            if (isset($closed[$ck])) continue;
            $closed[$ck] = true;

            foreach ($directions as [$dx, $dy]) {
                $nx = $cx + $dx;
                $ny = $cy + $dy;
                if ($nx < 0 || $nx >= $G || $ny < 0 || $ny >= $G) continue;
                if ($grid[$ny][$nx] === 1) continue;
                // Pas de coupe en diagonale à travers un coin de mur
                if ($dx !== 0 && $dy !== 0 && $grid[$cy][$nx] === 1 && $grid[$ny][$cx] === 1) continue;

                $nk = $ny * $G + $nx;
                if (isset($closed[$nk])) continue;

                $tentativeG = $gScore[$ck] + (($dx !== 0 && $dy !== 0) ? 1.414 : 1.0);
                if ($tentativeG < ($gScore[$nk] ?? INF)) {
                    $cameFrom[$nk] = $ck;
                    $gScore[$nk]   = $tentativeG;
                    $open->insert([$tentativeG + $h($nx, $ny), $nx, $ny]);
                }
            }
        }

        if ($found === null) {
            return null;
        }

        // ── 4. Reconstruire + simplifier ───────────────────────────────────
        $path = [];
        [$cx, $cy] = $found;
        while (!($cx === $startX && $cy === $startY)) {
            $path[] = ['x' => round($cx / $G * 100, 1), 'y' => round($cy / $G * 100, 1)];
            $prev = $cameFrom[$cy * $G + $cx] ?? null;
            if ($prev === null) break;
            $cx = $prev % $G;
            $cy = intdiv($prev, $G);
        }
        $path[] = ['x' => round($startX / $G * 100, 1), 'y' => round($startY / $G * 100, 1)];

        return $this->simplify(array_reverse($path), 1.5);
    }

    // ───────────────────────────────────────────────────────────────────────
    // PORTES
    // ───────────────────────────────────────────────────────────────────────

    /**
     * Toutes les portes valides d'une pièce, normalisées :
     * [['x','y','main'=>bool,'w'=>float|null], ...]
     * Lit 'doors' (liste) et l'ancien 'door' (objet unique).
     */
    public function doorsOf(array $room): array
    {
        $raw = [];
        if (isset($room['doors']) && is_array($room['doors'])) {
            foreach ($room['doors'] as $d) $raw[] = $d;
        }
        if (isset($room['door']) && is_array($room['door'])) {
            $raw[] = $room['door'];
        }

        $out = [];
        foreach ($raw as $d) {
            if (!is_array($d) || !isset($d['x'], $d['y']) || !is_numeric($d['x']) || !is_numeric($d['y'])) {
                continue;
            }
            $x = (float) $d['x'];
            $y = (float) $d['y'];
            // Doublon (ancien 'door' recopié dans 'doors')
            $dup = false;
            foreach ($out as $k => $o) {
                if (abs($o['x'] - $x) < 0.05 && abs($o['y'] - $y) < 0.05) {
                    $out[$k]['main'] = $o['main'] || !empty($d['main']);
                    $dup = true;
                    break;
                }
            }
            if ($dup) continue;
            $out[] = [
                'x'    => $x,
                'y'    => $y,
                'main' => !empty($d['main']),
                'w'    => isset($d['w']) && is_numeric($d['w']) ? (float) $d['w'] : null,
            ];
        }
        return $out;
    }

    /** Porte principale (marquée 'main'), sinon la première, sinon null. */
    public function doorOf(array $room): ?array
    {
        $doors = $this->doorsOf($room);
        if (!$doors) return null;
        foreach ($doors as $d) {
            if ($d['main']) return ['x' => $d['x'], 'y' => $d['y']];
        }
        return ['x' => $doors[0]['x'], 'y' => $doors[0]['y']];
    }

    public function hasDoor(array $room): bool
    {
        return $this->doorOf($room) !== null;
    }

    /**
     * Cible d'arrivée pour une pièce.
     * - Avec portes : la porte principale (ou la 1re) + 'any_door' => true, ce
     *   qui laisse l'A* finir à la porte la plus proche parmi toutes.
     * - Sans porte : le centre.
     */
    public function targetPoint(array $room): array
    {
        $door = $this->doorOf($room);
        if ($door === null) {
            return $this->roomCenter($room);
        }
        return $door + ['any_door' => true];
    }

    /** Distance max (en %) pour considérer qu'un point est « sur » une porte. */
    public const DOOR_TOL = 3.0;

    /** Porte de la pièce la plus proche du point (à DOOR_TOL près), ou null. */
    public function doorNear(array $room, $p, float $tol = self::DOOR_TOL): ?array
    {
        $pt = $this->point($p);
        if ($pt === null) {
            return null;
        }
        $best = null;
        foreach ($this->doorsOf($room) as $d) {
            $dist = hypot($d['x'] - $pt['x'], $d['y'] - $pt['y']);
            if ($dist <= $tol) {
                $tol  = $dist;
                $best = $d;
            }
        }
        return $best;
    }

    /**
     * Point d'arrivée d'un trajet vers une pièce. Règles :
     * - pièce avec portes : toujours une porte. Une porte choisie par l'admin
     *   (end_point posé sur une porte) est respectée ; sinon l'A* vise toutes
     *   les portes et garde celle qui donne le chemin le plus court.
     * - pièce sans porte : end_point enregistré, sinon le centre.
     *
     * @return array{0: array, 1: bool}  [$to, $solidEnd]
     */
    public function arrival(?array $room, $savedEndPoint = null): array
    {
        $ep = $this->point($savedEndPoint);

        if ($room && $this->hasDoor($room)) {
            $d = $ep ? $this->doorNear($room, $ep) : null;
            if ($d) {
                return [['x' => $d['x'], 'y' => $d['y'], 'any_door' => true, 'only_door' => true], true];
            }
            return [$this->targetPoint($room), true];
        }
        if ($ep) {
            return [$ep, true];
        }
        if ($room) {
            return [$this->roomCenter($room), false];
        }
        return [['x' => 50, 'y' => 50], false];
    }

    /**
     * Un tracé enregistré reste valable s'il a au moins 2 points et, quand la
     * pièce d'arrivée a des portes, s'il se termine sur l'une d'elles (sinon
     * c'est un ancien tracé vers le centre : on le recalcule).
     */
    public function savedPathUsable(?array $room, $waypoints): bool
    {
        if (!is_array($waypoints) || count($waypoints) < 2) {
            return false;
        }
        if (!$room || !$this->hasDoor($room)) {
            return true;
        }
        return $this->doorNear($room, end($waypoints)) !== null;
    }

    /** Normalise un point {x,y} ou [x,y] ; null si invalide. */
    private function point($p): ?array
    {
        if (is_array($p) && isset($p['x'], $p['y']) && is_numeric($p['x']) && is_numeric($p['y'])) {
            return ['x' => (float) $p['x'], 'y' => (float) $p['y']];
        }
        if (is_array($p) && isset($p[0], $p[1]) && is_numeric($p[0]) && is_numeric($p[1])) {
            return ['x' => (float) $p[0], 'y' => (float) $p[1]];
        }
        return null;
    }

    /**
     * Cellules d'ouverture d'une porte et cellule « cible » (sur le seuil).
     * @return array ['goal' => [x,y], 'cells' => [[x,y], ...]]
     */
    private function doorOpening(array $room, array $door): array
    {
        $G = self::GRID;
        [$rx, $ry, $rw, $rh] = $this->rect($room);
        $s  = $this->snapToEdge($room, $door['x'], $door['y']);
        $x2 = $rx + $rw - 1;
        $y2 = $ry + $rh - 1;

        switch ($s['side']) {
            case 'left':   $wx = $rx; $wy = max($ry, min($y2, $this->cell($s['y']))); $n = [-1, 0]; $t = [0, 1]; break;
            case 'right':  $wx = $x2; $wy = max($ry, min($y2, $this->cell($s['y']))); $n = [1, 0];  $t = [0, 1]; break;
            case 'top':    $wy = $ry; $wx = max($rx, min($x2, $this->cell($s['x']))); $n = [0, -1]; $t = [1, 0]; break;
            default:       $wy = $y2; $wx = max($rx, min($x2, $this->cell($s['x']))); $n = [0, 1];  $t = [1, 0]; break;
        }

        $half = $door['w'] !== null
            ? max(1, (int) round($door['w'] / 100 * $G / 2))
            : self::DOOR_HALF;

        $cells = [];
        for ($k = -$half; $k <= $half; $k++) {
            for ($depth = -1; $depth <= 2; $depth++) {          // intérieur, seuil, 2 cases dehors
                $cx = $wx + $k * $t[0] + $depth * $n[0];
                $cy = $wy + $k * $t[1] + $depth * $n[1];
                if ($cx >= 0 && $cy >= 0 && $cx < $G && $cy < $G) {
                    $cells[] = [$cx, $cy];
                }
            }
        }
        return ['goal' => [max(0, min($G - 1, $wx)), max(0, min($G - 1, $wy))], 'cells' => $cells];
    }

    /**
     * Pièce d'arrivée à traiter « à murs » (index), ou null.
     * - 'any_door' : la pièce à laquelle appartient cette porte.
     * - sinon : la plus petite pièce avec portes qui contient le point
     *   (mur compris si $solidEnd), hors zones de circulation.
     */
    private function destRoomIndex(array $rooms, array $to, bool $solidEnd): ?int
    {
        $tx = (float) $to['x'];
        $ty = (float) $to['y'];

        if (!empty($to['any_door'])) {
            foreach ($rooms as $i => $room) {
                foreach ($this->doorsOf($room) as $d) {
                    if (abs($d['x'] - $tx) < 0.05 && abs($d['y'] - $ty) < 0.05) {
                        return $i;
                    }
                }
            }
            return null;
        }

        $tol = $solidEnd ? self::EDGE_TOL : 0.0;
        $best = null;
        $bestArea = INF;
        foreach ($rooms as $i => $room) {
            if (!self::isSolid(self::zoneOf($room)) || !$this->doorsOf($room)) continue;
            $x = (float) $room['x']; $y = (float) $room['y'];
            $w = (float) $room['w']; $h = (float) $room['h'];
            $inside = $solidEnd
                ? ($tx >= $x - $tol && $tx <= $x + $w + $tol && $ty >= $y - $tol && $ty <= $y + $h + $tol)
                : ($tx > $x && $tx < $x + $w && $ty > $y && $ty < $y + $h);
            if ($inside && $w * $h < $bestArea) {
                $best = $i;
                $bestArea = $w * $h;
            }
        }
        return $best;
    }

    /**
     * Projette un point sur le bord le plus proche d'une pièce.
     * @return array ['x','y','side' => 'left'|'right'|'top'|'bottom']
     */
    public function snapToEdge(array $room, float $x, float $y): array
    {
        $rx = (float) $room['x'];
        $ry = (float) $room['y'];
        $rw = (float) $room['w'];
        $rh = (float) $room['h'];

        $cx = max($rx, min($rx + $rw, $x));
        $cy = max($ry, min($ry + $rh, $y));

        $dLeft   = $cx - $rx;
        $dRight  = ($rx + $rw) - $cx;
        $dTop    = $cy - $ry;
        $dBottom = ($ry + $rh) - $cy;

        $min = min($dLeft, $dRight, $dTop, $dBottom);

        if ($min === $dLeft)   return ['x' => $rx,       'y' => $cy, 'side' => 'left'];
        if ($min === $dRight)  return ['x' => $rx + $rw, 'y' => $cy, 'side' => 'right'];
        if ($min === $dTop)    return ['x' => $cx, 'y' => $ry,       'side' => 'top'];

        return ['x' => $cx, 'y' => $ry + $rh, 'side' => 'bottom'];
    }

    // ───────────────────────────────────────────────────────────────────────
    // CONNECTEURS, OUTILS
    // ───────────────────────────────────────────────────────────────────────

    public function findConnectorRoom(array $rooms, ?array $near = null): ?array
    {
        $candidates = [];
        foreach ($rooms as $room) {
            if (!empty($room['zone'])) {
                if ($room['zone'] === 'conn') $candidates[] = $room;
                continue;
            }
            $name = mb_strtolower($room['name'] ?? '');
            foreach (self::CONNECTOR_KEYWORDS as $kw) {
                if (str_contains($name, $kw)) {
                    $candidates[] = $room;
                    break;
                }
            }
        }
        if (empty($candidates)) return null;
        if ($near === null) return $candidates[0];

        usort($candidates, function ($a, $b) use ($near) {
            $ca = $this->roomCenter($a);
            $cb = $this->roomCenter($b);
            $da = ($ca['x'] - $near['x']) ** 2 + ($ca['y'] - $near['y']) ** 2;
            $db = ($cb['x'] - $near['x']) ** 2 + ($cb['y'] - $near['y']) ** 2;
            return $da <=> $db;
        });
        return $candidates[0];
    }

    public function roomCenter(array $room): array
    {
        return [
            'x' => (float) $room['x'] + (float) $room['w'] / 2,
            'y' => (float) $room['y'] + (float) $room['h'] / 2,
        ];
    }

    public static function isOpenZone(string $name): bool
    {
        $name = mb_strtolower($name);
        foreach (self::OPEN_KEYWORDS as $kw) {
            if (str_contains($name, $kw)) return true;
        }
        return false;
    }

    /** % → index de case, borné à la grille. */
    private function cell(float $pct): int
    {
        return max(0, min(self::GRID - 1, (int) round($pct / 100 * self::GRID)));
    }

    /** Emprise d'une pièce en cases [x, y, w, h]. */
    private function rect(array $room): array
    {
        $G = self::GRID;
        return [
            (int) round((float) $room['x'] / 100 * $G),
            (int) round((float) $room['y'] / 100 * $G),
            (int) round((float) $room['w'] / 100 * $G),
            (int) round((float) $room['h'] / 100 * $G),
        ];
    }

    private function pointInRect(int $px, int $py, int $rx, int $ry, int $rw, int $rh): bool
    {
        return $px >= $rx && $px < $rx + $rw && $py >= $ry && $py < $ry + $rh;
    }

    /** Ramer-Douglas-Peucker */
    private function simplify(array $points, float $epsilon): array
    {
        if (count($points) <= 2) return $points;

        $dmax = 0;
        $index = 0;
        $end = count($points) - 1;
        for ($i = 1; $i < $end; $i++) {
            $d = $this->perpendicularDistance($points[$i], $points[0], $points[$end]);
            if ($d > $dmax) { $dmax = $d; $index = $i; }
        }
        if ($dmax > $epsilon) {
            $left  = $this->simplify(array_slice($points, 0, $index + 1), $epsilon);
            $right = $this->simplify(array_slice($points, $index), $epsilon);
            return array_merge(array_slice($left, 0, -1), $right);
        }
        return [$points[0], $points[$end]];
    }

    private function perpendicularDistance(array $p, array $a, array $b): float
    {
        $dx = $b['x'] - $a['x'];
        $dy = $b['y'] - $a['y'];
        if ($dx == 0.0 && $dy == 0.0) {
            return sqrt(($p['x'] - $a['x']) ** 2 + ($p['y'] - $a['y']) ** 2);
        }
        $t = (($p['x'] - $a['x']) * $dx + ($p['y'] - $a['y']) * $dy) / ($dx ** 2 + $dy ** 2);
        $t = max(0, min(1, $t));
        return sqrt(($p['x'] - ($a['x'] + $t * $dx)) ** 2 + ($p['y'] - ($a['y'] + $t * $dy)) ** 2);
    }
}
