<?php

declare(strict_types=1);

$path = dirname(__DIR__) . '/public/assets/course.js';
$js = file_get_contents($path);
if ($js === false) {
    fwrite(STDERR, "Cannot read course.js\n");
    exit(1);
}

$updated = preg_replace(
    '/const BRAND_LOGO_DATA = "data:image[^"]+";/',
    'const BRAND_LOGO_DATA = "/assets/logo.webp";',
    $js,
    1,
    $count
);

if ($count < 1) {
    echo "BRAND_LOGO_DATA already shrunk or pattern not found.\n";
    exit(0);
}

file_put_contents($path, $updated);
$before = strlen($js);
$after = strlen((string) $updated);
echo 'course.js: ' . number_format($before) . ' → ' . number_format($after) . " bytes\n";