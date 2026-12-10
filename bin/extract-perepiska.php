<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/КВАНТ_—_переписка,_подогрев_и_запись_на_презентацию.html';
$html = (string) file_get_contents($src);

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
file_put_contents($root . '/public/assets/perepiska.css', $m[1]);

if (!preg_match('/<script>\s*(const \$=[\s\S]*?)<\/script>\s*<\/body>/', $html, $m)) {
    fwrite(STDERR, "script not found\n");
    exit(2);
}
file_put_contents($root . '/public/assets/perepiska.js', $m[1]);

$start = strpos($html, '<div class="layout">');
$end = strpos($html, '<script>', $start);
if ($start === false || $end === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(3);
}
$chunk = substr($html, $start, $end - $start);
$chunk = preg_replace(
    '~href="file:///[^"]*?(#[^"]+)"~',
    'href="$1"',
    $chunk,
) ?? $chunk;
$chunk = str_replace(
    '<a href="#crm" class="active">',
    '<a href="#crm" class="">',
    $chunk,
);
$chunk = preg_replace(
    '~<button class="" onclick="showGroup\(\'first\'~',
    '<button class="active" onclick="showGroup(\'first\'',
    $chunk,
) ?? $chunk;
$chunk = preg_replace(
    '~onclick="showGroup\(\'book\',this\)" class="active"~',
    'onclick="showGroup(\'book\',this)" class=""',
    $chunk,
) ?? $chunk;
file_put_contents($root . '/templates/perepiska/body.partial.php', $chunk);
echo "ok\n";