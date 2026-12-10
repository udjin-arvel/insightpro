<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/Конструктор КП INSIGHTPRO × КВАНТ.html';
$html = (string) file_get_contents($src);

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
file_put_contents($root . '/public/assets/kp.css', $m[1]);

if (!preg_match('/<script>\s*(const \$=[\s\S]*?)<\/script>/', $html, $m)) {
    fwrite(STDERR, "script not found\n");
    exit(2);
}
file_put_contents($root . '/public/assets/kp.js', $m[1]);

$start = strpos($html, '<header>');
$end = strpos($html, '<script>');
if ($start === false || $end === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(3);
}
$chunk = substr($html, $start, $end - $start);
file_put_contents($root . '/templates/kp/body.partial.php', $chunk);
echo "ok\n";