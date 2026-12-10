<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/2_Практическое_руководство_МПП_—_Блок_1_до_презентации_ИНСАЙТПРО_pdf.html';
$html = (string) file_get_contents($src);
$trainerUrl = 'https://insight-sales-ai-trainer.onrender.com/';

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
$css = $m[1];
$css .= <<<'CSS'

body.guide-page{
  display:grid;
  grid-template-columns:285px minmax(0,1fr);
  grid-template-rows:auto auto auto minmax(0,1fr);
  align-items:start;
}
body.guide-page>.account-bar-shell{
  grid-column:1/-1;
  grid-row:1;
  position:relative;
  z-index:40;
}
body.guide-page>nav{
  position:sticky;
  top:0;
  left:auto;
  bottom:auto;
  width:285px;
  height:100vh;
  max-height:100vh;
  grid-column:1;
  grid-row:2/5;
  align-self:start;
  z-index:4;
  overflow:auto;
}
body.guide-page>header{
  grid-column:2;
  grid-row:2;
  padding-left:30px!important;
}
body.guide-page>.scope-banner{
  grid-column:2;
  grid-row:3;
  margin-left:0!important;
}
body.guide-page>main{
  grid-column:2;
  grid-row:4;
  margin-left:0!important;
}
body.guide-page #training-report{
  margin-top:28px;
}
@media(max-width:850px){
  body.guide-page{display:block}
  body.guide-page>nav{
    position:relative;
    top:auto;
    width:auto;
    height:auto;
    max-height:260px;
    grid-column:auto;
    grid-row:auto;
  }
  body.guide-page>header{padding-left:24px!important}
  body.guide-page>main{margin-left:0!important}
}
CSS;
file_put_contents($root . '/public/assets/guide.css', $css);

$bodyStart = strpos($html, '<nav>');
$scriptStart = strpos($html, '<script>', $bodyStart);
if ($bodyStart === false || $scriptStart === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(2);
}
$chunk = substr($html, $bodyStart, $scriptStart - $bodyStart);
$chunk = preg_replace('~href="file:///[^"]*?(#[^"]+)"~', 'href="$1"', $chunk) ?? $chunk;
$chunk = preg_replace('~src="\\./[^"]*saved_resource\\.html"~', 'src="' . $trainerUrl . '"', $chunk) ?? $chunk;
$chunk = preg_replace('/^\s*\\\\n\s*\r?\n/m', '', $chunk) ?? $chunk;
$chunk = preg_replace("/\n{3,}/", "\n\n", $chunk) ?? $chunk;

if (!preg_match('/<script>\s*([\s\S]*?)<\/script>\s*<\/body>/', $html, $m)) {
    fwrite(STDERR, "script not found\n");
    exit(3);
}
file_put_contents($root . '/public/assets/guide.js', $m[1]);
mkdir($root . '/templates/guide', 0775, true);
file_put_contents($root . '/templates/guide/body.partial.php', $chunk);
echo "ok guide\n";