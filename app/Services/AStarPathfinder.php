<?php
// app/Services/AStarPathfinder.php
//
// Algorithme A* sur grille.
//
// MODÈLE DE NAVIGATION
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
     * @return array             Waypoints [['x'=>float,'y'=>float]]
     */
    public function find(array $rooms, array $from, array $to, bool $solidEnd = false): ?array
    {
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
            if (self::isOpenZone($room['name'] ?? '') || !$this->doorsOf($room)) continue;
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
