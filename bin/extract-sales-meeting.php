<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/1_КВАНТ_Навигатор_продающей_встречи_—_INSIGHTPRO.html';
$html = (string) file_get_contents($src);
$trainerUrl = 'https://insight-sales-ai-trainer.onrender.com/';

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
$css = str_replace('\\n', '', $m[1]);
$css .= <<<'CSS'

body.sales-meeting-page .layout>aside{
  position:sticky;
  top:0;
  height:100vh;
  max-height:100vh;
  align-self:start;
  overflow:auto;
}
CSS;
file_put_contents($root . '/public/assets/sales-meeting.css', $css);

$bodyStart = strpos($html, '<header class="brand-header">');
$scriptStart = strpos($html, '<script>', $bodyStart);
if ($bodyStart === false || $scriptStart === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(2);
}
$chunk = substr($html, $bodyStart, $scriptStart - $bodyStart);
$chunk = preg_replace('~href="file:///[^"]*?(#[^"]+)"~', 'href="$1"', $chunk) ?? $chunk;
$chunk = preg_replace('~href="file://[^"]+#~', 'href="#', $chunk) ?? $chunk;
$chunk = preg_replace('~src="\\./[^"]*saved_resource\\.html"~', 'src="' . $trainerUrl . '"', $chunk) ?? $chunk;

$endBody = strpos($html, '</body>');
$scriptsBlock = substr($html, $scriptStart, $endBody - $scriptStart);
preg_match_all('/<script>\s*([\s\S]*?)<\/script>/', $scriptsBlock, $scriptMatches);
if ($scriptMatches[1] === []) {
    fwrite(STDERR, "script not found\n");
    exit(3);
}
file_put_contents($root . '/public/assets/sales-meeting.js', implode("\n\n", $scriptMatches[1]));
mkdir($root . '/templates/sales-meeting', 0775, true);
file_put_contents($root . '/templates/sales-meeting/body.partial.php', $chunk);
echo "ok sales-meeting\n";