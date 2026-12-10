<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = '/home/arvel/Загрузки/Telegram Desktop/КВАНТ_—_единый_инструмент_работы_с_агентами.html';

if (!is_readable($src)) {
    fwrite(STDERR, "agents source not found\n");
    exit(1);
}

$html = (string) file_get_contents($src);

if (!preg_match('/<style>\s*([\s\S]*?)<\/style>/', $html, $m)) {
    fwrite(STDERR, "style not found\n");
    exit(2);
}

$css = $m[1];
$css .= <<<'CSS'

body.agents-page{
  display:grid;
  grid-template-columns:286px minmax(0,1fr);
  grid-template-rows:auto minmax(0,1fr);
  align-items:start;
  min-height:100vh;
}
body.agents-page>.account-bar-shell{
  grid-column:1/-1;
  grid-row:1;
  position:relative;
  z-index:40;
}
body.agents-page>.app{
  display:contents;
}
body.agents-page .sidebar{
  grid-column:1;
  grid-row:2;
  position:sticky;
  top:0;
  height:100vh;
  max-height:100vh;
  align-self:start;
  z-index:4;
}
body.agents-page .main{
  grid-column:2;
  grid-row:2;
  min-width:0;
}
@media(max-width:900px){
  body.agents-page{
    display:block;
  }
  body.agents-page>.app{
    display:block;
  }
  body.agents-page .sidebar{
    position:relative;
    height:auto;
    max-height:none;
  }
}
CSS;

file_put_contents($root . '/public/assets/agents.css', $css);

$bodyStart = strpos($html, '<div class="app">');
$scriptStart = strrpos($html, '<script>');
if ($bodyStart === false || $scriptStart === false) {
    fwrite(STDERR, "body bounds not found\n");
    exit(3);
}

$chunk = substr($html, $bodyStart, $scriptStart - $bodyStart);
$chunk = preg_replace(
    '/href="file:\/\/[^"]*#/u',
    'href="#',
    $chunk,
) ?? $chunk;
$chunk = preg_replace(
    '/href="file:\/\/[^"]*%D0%9F%D1%80%D0%B5%D0%B7%D0%B5%D0%BD%D1%82%D0%B0%D1%86%D0%B8%D1%8F[^"]*"/u',
    'href="/assets/agent-program-presentation.pdf" download="Презентация_Агентская_программа_КВАНТ.pdf"',
    $chunk,
) ?? $chunk;

file_put_contents($root . '/templates/agents/body.partial.php', $chunk);

if (preg_match('/<script>\s*([\s\S]*?)<\/script>\s*<\/body>/', $html, $sm)) {
    file_put_contents($root . '/public/assets/agents.js', trim($sm[1]) . "\n");
} else {
    file_put_contents($root . '/public/assets/agents.js', "// no script\n");
}

echo "ok agents\n";