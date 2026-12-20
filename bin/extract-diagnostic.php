<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/11_ИНСАЙТПРО_—_Диагностический_опросник.html';

if (!is_readable($src)) {
    fwrite(STDERR, "diagnostic source not found\n");
    exit(1);
}

$html = (string) file_get_contents($src);

if (!preg_match('/<style>\s*([\s\S]*?)<\/style>/', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(2);
}

$css = $m[1];
$css .= <<<'CSS'

body.diagnostic-tool-page{
  margin:0;
  min-height:100vh;
}
body.diagnostic-tool-page>.account-bar-shell{
  position:relative;
  z-index:40;
}
CSS;

file_put_contents($root . '/public/assets/diagnostic.css', $css);

$bodyStart = strpos($html, '<body>');
$scriptStart = strrpos($html, '<script>');
if ($bodyStart === false || $scriptStart === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(3);
}

$chunk = substr($html, $bodyStart + 6, $scriptStart - $bodyStart - 6);
$chunk = preg_replace(
    '/src="data:image\/[^"]+"/',
    'src="/assets/logo.webp"',
    $chunk,
) ?? $chunk;

file_put_contents($root . '/templates/diagnostic/body.partial.php', trim($chunk));

if (preg_match('/<script>\s*([\s\S]*?)<\/script>\s*<\/body>/', $html, $sm)) {
    file_put_contents($root . '/public/assets/diagnostic.js', trim($sm[1]) . "\n");
} else {
    file_put_contents($root . '/public/assets/diagnostic.js', "// no script\n");
}

echo "ok diagnostic\n";