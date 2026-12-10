<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/3_INSIGHTPRO — Первый день МПП новый.html';
$html = (string) file_get_contents($src);

if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(1);
}
$css = $m[1];
$css .= <<<'CSS'

body.first-day-page{
  display:grid;
  grid-template-columns:270px minmax(0,1fr);
  grid-template-rows:auto auto minmax(0,1fr);
  align-items:start;
}
body.first-day-page>.account-bar-shell{
  grid-column:1/-1;
  grid-row:1;
  position:relative;
  z-index:40;
}
body.first-day-page>.progress{
  grid-column:2;
  grid-row:2;
  position:sticky;
  top:0;
  z-index:25;
  left:auto;
  right:auto;
  width:auto;
  margin:0;
  height:5px;
}
body.first-day-page>.shell{
  display:contents;
}
body.first-day-page .side{
  grid-column:1;
  grid-row:2/4;
  position:sticky;
  top:0;
  height:100vh;
  max-height:100vh;
  align-self:start;
  overflow:auto;
  z-index:1;
}
body.first-day-page .main{
  grid-column:2;
  grid-row:3;
  padding-top:28px;
}
@media(max-width:760px){
  body.first-day-page{
    display:block;
  }
  body.first-day-page>.shell{
    display:block;
  }
  body.first-day-page>.progress{
    position:sticky;
    top:0;
    width:100%;
  }
  body.first-day-page .side{
    position:relative;
    height:auto;
    max-height:230px;
  }
}
CSS;
file_put_contents($root . '/public/assets/first-day.css', $css);

$bodyStart = strpos($html, '<div class="progress">');
$scriptStart = strpos($html, '<script>', $bodyStart);
if ($bodyStart === false || $scriptStart === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(2);
}
$chunk = substr($html, $bodyStart, $scriptStart - $bodyStart);
$chunk = preg_replace('~href="file:///[^"]*?(#[^"]+)"~', 'href="$1"', $chunk) ?? $chunk;

if (!preg_match('/<script>\s*([\s\S]*?)<\/script>\s*<\/body>/', $html, $m)) {
    fwrite(STDERR, "script not found\n");
    exit(3);
}
file_put_contents($root . '/public/assets/first-day.js', $m[1]);
mkdir($root . '/templates/first-day', 0775, true);
file_put_contents($root . '/templates/first-day/body.partial.php', $chunk);
echo "ok first-day\n";