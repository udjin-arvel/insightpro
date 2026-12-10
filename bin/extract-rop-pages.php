<?php

declare(strict_types=1);

$root = dirname(__DIR__);

$pages = [
    'readiness' => [
        'src' => '/home/arvel/.local/share/Trash/files/4_INSIGHTPRO_—_Оценка_готовности_МПП_к_работе.html',
        'bodyStart' => '<header>',
    ],
    'skills-map' => [
        'src' => '/home/arvel/Загрузки/Telegram Desktop/INSIGHTPRO_—_Карта_оценки_знаний_и_практических_навыков_МПП.html',
        'bodyStart' => '<header>',
    ],
    'presentation' => [
        'src' => '/home/arvel/Загрузки/Telegram Desktop/INSIGHTPRO_—_Оценка_навыков_продающей_презентации_МПП.html',
        'bodyStart' => '<header>',
    ],
    'practice' => [
        'src' => '/home/arvel/Загрузки/Telegram Desktop/INSIGHTPRO_—_Оценка_практических_навыков_МПП.html',
        'bodyStart' => '<header>',
    ],
];

$ropLayoutCss = <<<'CSS'

body.rop-page{
  margin:0;
}
body.rop-page>.account-bar-shell{
  position:relative;
  z-index:40;
}
CSS;

foreach ($pages as $slug => $cfg) {
    if (!is_readable($cfg['src'])) {
        fwrite(STDERR, "Source not found for {$slug}: {$cfg['src']}\n");
        exit(1);
    }
    $html = (string) file_get_contents($cfg['src']);
    if (!preg_match('/<style>(.*?)<\/style>/s', $html, $m)) {
        fwrite(STDERR, "style not found: {$slug}\n");
        exit(2);
    }
    $css = $m[1] . $ropLayoutCss;
    file_put_contents($root . "/public/assets/rop-{$slug}.css", $css);

    $bodyStart = strpos($html, $cfg['bodyStart']);
    $scriptStart = strpos($html, '<script>', $bodyStart !== false ? $bodyStart : 0);
    if ($bodyStart === false) {
        fwrite(STDERR, "body start not found: {$slug}\n");
        exit(3);
    }
    if ($scriptStart === false) {
        $bodyEnd = strpos($html, '</body>', $bodyStart);
        $chunk = $bodyEnd !== false
            ? substr($html, $bodyStart, $bodyEnd - $bodyStart)
            : substr($html, $bodyStart);
        file_put_contents($root . "/templates/rop/{$slug}/body.partial.php", $chunk);
        file_put_contents($root . "/public/assets/rop-{$slug}.js", "// no script\n");
        echo "ok {$slug} (no script)\n";
        continue;
    }
    $chunk = substr($html, $bodyStart, $scriptStart - $bodyStart);
    file_put_contents($root . "/templates/rop/{$slug}/body.partial.php", $chunk);

    if (preg_match('/<script>\s*([\s\S]*?)<\/script>\s*<\/body>/', $html, $sm)) {
        file_put_contents($root . "/public/assets/rop-{$slug}.js", trim($sm[1]) . "\n");
    } else {
        file_put_contents($root . "/public/assets/rop-{$slug}.js", "// no script\n");
    }
    echo "ok {$slug}\n";
}