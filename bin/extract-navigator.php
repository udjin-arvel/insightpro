<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/КВАНТ_—_единый_навигатор_переговоров_МПП.html';
$html = (string) file_get_contents($src);

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
$css = str_replace('\\n', '', $m[1]);
file_put_contents($root . '/public/assets/navigator.css', $css);

if (!preg_match('/<script>\s*(const pains=[\s\S]*?)<\/script>/', $html, $m)) {
    fwrite(STDERR, "script not found\n");
    exit(2);
}
file_put_contents($root . '/public/assets/navigator.js', $m[1]);

$start = strpos($html, '<header class="brand-header">');
$end = strpos($html, '<script>');
if ($start === false || $end === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(3);
}
$chunk = substr($html, $start, $end - $start);
$chunk = preg_replace('/href="file:\/\/[^"]+#/', 'href="#', $chunk) ?? $chunk;

file_put_contents($root . '/templates/navigator/body.partial.php', $chunk);
echo "ok\n";