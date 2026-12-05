<?php
// Generates stand-in illustrations (SVG) used until real photography is uploaded.
// Usage: php tools/make-placeholders.php
declare(strict_types=1);
$out = dirname(__DIR__) . '/assets/images/placeholders';
@mkdir($out, 0775, true);
const W = 1600; const H = 1000;

function rnd(float $a, float $b): float { return $a + mt_rand() / mt_getrandmax() * ($b - $a); }

function ridge(float $base, float $amp, string $fill, int $steps = 14, float $sharp = 1.0, float $opacity = 1): string {
    $pts = []; $x = -50; $step = (W + 100) / $steps;
    for ($i = 0; $i <= $steps; $i++) {
        $peak = ($i % 2 === 0) ? rnd(0.5, 1) : rnd(0, 0.45 * $sharp);
        $pts[] = round($x, 1) . ',' . round($base - $peak * $amp, 1);
        $x += $step;
    }
    return '<polygon points="-50,' . (H + 10) . ' ' . implode(' ', $pts) . ' ' . (W + 50) . ',' . (H + 10) . '" fill="' . $fill . '" opacity="' . $opacity . '"/>';
}
function snowcaps(float $base, float $amp, int $steps): string { return ''; }
function sky(string $a, string $b, ?string $c = null): string {
    $stops = '<stop offset="0" stop-color="' . $a . '"/>' . ($c ? '<stop offset=".55" stop-color="' . $c . '"/>' : '') . '<stop offset="1" stop-color="' . $b . '"/>';
    return '<defs><linearGradient id="sk" x1="0" y1="0" x2="0" y2="1">' . $stops . '</linearGradient>'
        . '<radialGradient id="glow"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient></defs>'
        . '<rect width="' . W . '" height="' . H . '" fill="url(#sk)"/>';
}
function sun(float $x, float $y, float $r, string $color): string {
    return '<circle cx="' . $x . '" cy="' . $y . '" r="' . ($r * 3) . '" fill="url(#glow)" opacity=".5"/><circle cx="' . $x . '" cy="' . $y . '" r="' . $r . '" fill="' . $color . '"/>';
}
function pines(float $y, string $fill, int $n, float $size): string {
    $s = '';
    for ($i = 0; $i < $n; $i++) {
        $x = rnd(0, W); $h = $size * rnd(0.7, 1.3); $w = $h * 0.35;
        $s .= '<polygon points="' . round($x, 1) . ',' . round($y - $h, 1) . ' ' . round($x - $w, 1) . ',' . round($y, 1) . ' ' . round($x + $w, 1) . ',' . round($y, 1) . '" fill="' . $fill . '"/>';
    }
    return $s;
}
function water(float $y, string $a, string $b): string {
    $s = '<defs><linearGradient id="wt" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="' . $a . '"/><stop offset="1" stop-color="' . $b . '"/></linearGradient></defs>';
    $s .= '<rect y="' . $y . '" width="' . W . '" height="' . (H - $y) . '" fill="url(#wt)"/>';
    for ($i = 0; $i < 22; $i++) {
        $x = rnd(0, W); $yy = rnd($y + 15, H - 10); $l = rnd(60, 220);
        $s .= '<rect x="' . round($x) . '" y="' . round($yy) . '" width="' . round($l) . '" height="3" rx="1.5" fill="#fff" opacity="' . round(rnd(.08, .25), 2) . '"/>';
    }
    return $s;
}
function palm(float $x, float $y, float $h, string $c): string {
    $s = '<path d="M' . $x . ',' . $y . ' Q' . ($x + $h * .15) . ',' . ($y - $h * .5) . ' ' . ($x + $h * .05) . ',' . ($y - $h) . '" stroke="' . $c . '" stroke-width="' . ($h * .035) . '" fill="none" stroke-linecap="round"/>';
    $tx = $x + $h * .05; $ty = $y - $h;
    for ($a = -80; $a <= 80; $a += 32) {
        $r = deg2rad($a - 90); $ex = $tx + cos($r) * $h * .45; $ey = $ty + sin($r) * $h * .25 + $h * .12;
        $s .= '<path d="M' . $tx . ',' . $ty . ' Q' . ($tx + cos($r) * $h * .25) . ',' . ($ty - $h * .12) . ' ' . $ex . ',' . $ey . '" stroke="' . $c . '" stroke-width="' . ($h * .05) . '" fill="none" stroke-linecap="round"/>';
    }
    return $s;
}
function skyline(float $base, string $fill, int $n, float $maxh, bool $lights = false): string {
    $s = ''; $x = -20;
    while ($x < W) {
        $w = rnd(40, 110); $h = rnd($maxh * .2, $maxh) * (mt_rand(0, 9) === 0 ? 1.6 : 1);
        $s .= '<rect x="' . round($x) . '" y="' . round($base - $h) . '" width="' . round($w) . '" height="' . round($h + 20) . '" fill="' . $fill . '"/>';
        if ($lights) for ($k = 0; $k < $h / 28; $k++) if (mt_rand(0, 2)) $s .= '<rect x="' . round($x + rnd(6, $w - 14)) . '" y="' . round($base - $h + 10 + $k * 26) . '" width="6" height="8" fill="#ffd27a" opacity=".8"/>';
        $x += $w + rnd(2, 14);
    }
    return $s;
}
function tower(float $x, float $base, float $h, string $fill): string {
    return '<polygon points="' . ($x - 26) . ',' . $base . ' ' . $x . ',' . ($base - $h) . ' ' . ($x + 26) . ',' . $base . '" fill="' . $fill . '"/>';
}
function fort(float $base, string $fill): string {
    $s = '<rect x="200" y="' . ($base - 220) . '" width="1200" height="260" fill="' . $fill . '"/>';
    for ($i = 0; $i < 30; $i++) $s .= '<rect x="' . (200 + $i * 40 + 6) . '" y="' . ($base - 244) . '" width="26" height="26" fill="' . $fill . '"/>';
    foreach ([300, 800, 1300] as $tx) {
        $s .= '<rect x="' . ($tx - 50) . '" y="' . ($base - 380) . '" width="100" height="400" fill="' . $fill . '"/><polygon points="' . ($tx - 60) . ',' . ($base - 380) . ' ' . $tx . ',' . ($base - 450) . ' ' . ($tx + 60) . ',' . ($base - 380) . '" fill="' . $fill . '"/>';
    }
    for ($i = 0; $i < 7; $i++) { $ax = 360 + $i * 140; $s .= '<path d="M' . $ax . ',' . ($base + 40) . ' v-90 a30,30 0 0 1 60,0 v90z" fill="#0000" stroke="none"/>'; }
    return $s;
}
function villas(float $y, string $roof, string $wall): string {
    $s = '';
    for ($i = 0; $i < 6; $i++) {
        $x = 150 + $i * 240 + rnd(-20, 20);
        $s .= '<rect x="' . $x . '" y="' . ($y - 8) . '" width="170" height="10" fill="' . $wall . '"/>';
        $s .= '<polygon points="' . ($x + 10) . ',' . ($y - 8) . ' ' . ($x + 85) . ',' . ($y - 70) . ' ' . ($x + 160) . ',' . ($y - 8) . '" fill="' . $roof . '"/>';
        $s .= '<rect x="' . $x . '" y="' . ($y + 2) . '" width="170" height="6" fill="#000" opacity=".12"/>';
    }
    $s .= '<rect x="80" y="' . ($y) . '" width="1440" height="5" fill="' . $wall . '" opacity=".7"/>';
    return $s;
}
function karst(float $base, string $fill, int $n): string {
    $s = '';
    for ($i = 0; $i < $n; $i++) {
        $x = rnd(60, W - 60); $w = rnd(90, 190); $h = rnd(140, 330);
        $s .= '<path d="M' . round($x - $w / 2) . ',' . $base . ' C' . round($x - $w / 2) . ',' . round($base - $h * .6) . ' ' . round($x - $w * .25) . ',' . round($base - $h) . ' ' . round($x) . ',' . round($base - $h) . ' C' . round($x + $w * .3) . ',' . round($base - $h) . ' ' . round($x + $w / 2) . ',' . round($base - $h * .5) . ' ' . round($x + $w / 2) . ',' . $base . 'z" fill="' . $fill . '"/>';
    }
    return $s;
}
function svg(string $body): string {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . W . ' ' . H . '" preserveAspectRatio="xMidYMid slice">' . $body . '</svg>';
}
function shift(string $hex, int $d): string {
    $hex = ltrim($hex, '#'); $o = '#';
    foreach (str_split($hex, 2) as $c) $o .= str_pad(dechex(max(0, min(255, hexdec($c) + $d))), 2, '0', STR_PAD_LEFT);
    return $o;
}

function scene(string $type, int $v): string {
    $d = [0, 14, -14][$v - 1] ?? 0;
    switch ($type) {
        case 'snow':
            return sky(shift('#16385f', $d), shift('#f4c78f', $d), shift('#5a86b8', $d)) . sun(1180 - $v * 120, 360, 46, '#fff3d6')
                . ridge(560, 330, '#8fb0d4', 12, 1.2, .85) . ridge(640, 300, '#d8e6f4', 10, 1.4) . ridge(760, 250, '#2f5f8f', 11) . pines(900, '#12324f', 40, 130) . ridge(960, 120, '#0e2a44', 16);
        case 'hills':
            return sky(shift('#7fb8e6', $d), shift('#f6e7c4', $d)) . sun(300 + $v * 200, 230, 50, '#fff5d9')
                . ridge(620, 230, '#8dc5a1', 14, .7) . ridge(720, 200, '#4f9a6f', 12, .7) . pines(860, '#1f5e41', 70, 120) . ridge(930, 110, '#174a33', 18, .5);
        case 'valley':
            return sky(shift('#9cc9d6', $d), shift('#f3ecd2', $d)) . ridge(540, 340, '#6f9aa3', 12, 1.2, .8) . ridge(650, 260, '#3f7d6c', 12)
                . pines(790, '#1d5440', 80, 150) . '<path d="M520,1000 C640,860 820,820 760,760 C720,720 900,700 1100,640 C1000,700 960,740 1020,780 C1100,840 980,920 1010,1000z" fill="#7fd0e6" opacity=".9"/>' . pines(1000, '#12392b', 22, 190);
        case 'lake':
            return sky(shift('#2f5d9b', $d), shift('#f8d9b0', $d), shift('#8db2d8', $d)) . sun(800, 330, 42, '#fff0cf')
                . ridge(520, 300, '#b9cfe6', 12, 1.3) . ridge(600, 220, '#4a739f', 10) . water(640, '#5f93bf', '#1f4d78')
                . '<path d="M560,820 q240,-50 480,0 l-30,28 q-210,30 -420,0z" fill="#f2b45a"/><rect x="760" y="780" width="80" height="40" fill="#8a5a2b"/>';
        case 'heritage':
            return sky(shift('#6b3d7a', $d), shift('#ffd08a', $d), shift('#f08a5d', $d)) . sun(800, 520, 90, '#ffe9b8')
                . ridge(640, 140, '#c9694a', 10, .6) . fort(760, '#8f3e2d') . '<rect y="760" width="1600" height="260" fill="#6e2d22"/>' . pines(1000, '#4a1d17', 14, 90);
        case 'beach':
            return sky(shift('#f08a4b', $d), shift('#ffe3a3', $d), shift('#f6b26b', $d)) . sun(1000, 520, 70, '#fff0c9')
                . water(560, '#4fb7c9', '#1c7e9a') . '<path d="M0,820 C400,740 1000,860 1600,780 L1600,1000 L0,1000z" fill="#f2deb0"/>'
                . palm(260, 880, 460, '#1a4d3a') . palm(430, 900, 360, '#215e45') . palm(1380, 860, 400, '#1a4d3a');
        case 'skyline':
            return sky(shift('#2a2f6b', $d), shift('#f7a35e', $d), shift('#b86a8d', $d)) . sun(1250, 700, 60, '#ffe0a0')
                . skyline(800, '#1d2150', 20, 280, true) . tower(520, 800, 640, '#232866') . '<rect y="800" width="1600" height="200" fill="#d9a35d"/>'
                . ridge(930, 70, '#c88f4a', 16, .4);
        case 'island':
            return sky(shift('#3fa5d6', $d), shift('#fdf0c9', $d)) . sun(1250, 240, 52, '#fff6d9') . water(520, '#2fd0cf', '#0f8aa8')
                . villas(690 + $v * 12, '#b8864f', '#f0ead8') . '<path d="M0,880 C500,820 1100,900 1600,840 L1600,1000 L0,1000z" fill="#f6e8c1"/>' . palm(220, 900, 330, '#1d6a4c');
        case 'karst':
            return sky(shift('#f59f66', $d), shift('#fde7b8', $d), shift('#f5b57d', $d)) . sun(800, 400, 60, '#fff0c8')
                . karst(640, '#3b5a58', 6) . water(620, '#38b3b8', '#136c85') . karst(700, '#244744', 4) . '<path d="M0,900 C500,850 1100,930 1600,870 L1600,1000 L0,1000z" fill="#efdfb0"/>' . palm(1300, 920, 300, '#1d5a41');
        case 'city':
            return sky(shift('#0f1a46', $d), shift('#e9806a', $d), shift('#5a3d7a', $d)) . skyline(760, '#0c1230', 20, 300, true)
                . '<g fill="#12351f">' . pines(860, '#14472b', 24, 200) . '</g><path d="M300,860 q500,-140 1000,0" stroke="#7fe3b5" stroke-width="6" fill="none" opacity=".7"/>'
                . water(880, '#2c5aa0', '#0d1f4d');
        case 'family':
            return sky(shift('#8ec9ee', $d), shift('#fff0cc', $d)) . sun(1200, 230, 50, '#fff7da') . ridge(680, 220, '#7cc08a', 12, .6) . ridge(780, 150, '#56a56a', 14, .5)
                . '<circle cx="640" cy="760" r="34" fill="#f59a16"/><rect x="618" y="792" width="44" height="90" rx="20" fill="#123d75"/><circle cx="740" cy="790" r="26" fill="#1760a8"/><rect x="722" y="816" width="36" height="66" rx="16" fill="#f59a16"/><circle cx="830" cy="812" r="20" fill="#f59a16"/><rect x="815" y="832" width="30" height="50" rx="14" fill="#123d75"/><rect y="880" width="1600" height="120" fill="#3f8d58"/>';
    }
    return '';
}

$map = [
    'manali' => 'snow', 'shimla' => 'hills', 'kasol' => 'valley', 'kashmir' => 'lake', 'jaipur' => 'heritage',
    'bali' => 'beach', 'dubai' => 'skyline', 'maldives' => 'island', 'thailand' => 'karst', 'singapore' => 'city',
];
$n = 0;
foreach ($map as $slug => $type) {
    foreach ([1 => '', 2 => '-2', 3 => '-3'] as $v => $suffix) {
        mt_srand(crc32($slug) + $v * 97);
        file_put_contents("$out/$slug$suffix.svg", svg(scene($type, $v))); $n++;
    }
}
$extra = ['hero' => ['snow', 2], 'about' => ['hills', 1], 'exp-adventure' => ['valley', 2], 'exp-mountain' => ['snow', 3], 'exp-luxury' => ['island', 2],
    'exp-beach' => ['beach', 2], 'exp-family' => ['family', 1], 'exp-international' => ['skyline', 2], 'cta' => ['lake', 3], 'page-banner' => ['hills', 2], 'blog-default' => ['valley', 3]];
foreach ($extra as $name => [$type, $v]) {
    mt_srand(crc32($name));
    file_put_contents("$out/$name.svg", svg(scene($type, $v))); $n++;
}
echo "Generated $n files in $out\n";
