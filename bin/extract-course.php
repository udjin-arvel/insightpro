<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$source = $root . '/.project/INSIGHTPRO_×_КВАНТ_—_Курс_подготовки_менеджера_по_продажам.html';
if (!is_readable($source)) {
    fwrite(STDERR, "Source HTML not found: {$source}\n");
    exit(1);
}

$inStyle = false;
$inScript = false;
$css = [];
$js = [];
$lineNum = 0;

$handle = fopen($source, 'rb');
if ($handle === false) {
    fwrite(STDERR, "Cannot open source HTML.\n");
    exit(1);
}

while (($line = fgets($handle)) !== false) {
    $lineNum++;
    $trim = trim($line);

    if ($lineNum === 7 && str_starts_with($trim, '<style>')) {
        $inStyle = true;
        $chunk = preg_replace('/^<style>\s*/', '', $line);
        if ($chunk !== null && $chunk !== '') {
            $css[] = $chunk;
        }
        if (str_contains($line, '</style>')) {
            $inStyle = false;
            $css[count($css) - 1] = preg_replace('/<\/style>\s*$/', '', (string) $css[count($css) - 1]);
        }
        continue;
    }

    if ($inStyle) {
        if (str_contains($line, '</style>')) {
            $css[] = preg_replace('/<\/style>\s*$/', '', $line);
            $inStyle = false;
        } else {
            $css[] = $line;
        }
        continue;
    }

    if ($trim === '<script>') {
        $inScript = true;
        continue;
    }

    if ($inScript) {
        if ($trim === '</script>') {
            $inScript = false;
            break;
        }
        $js[] = $line;
    }
}

fclose($handle);

if ($css === [] || $js === []) {
    fwrite(STDERR, "Failed to extract CSS or JS blocks.\n");
    exit(1);
}

$jsText = implode('', $js);
$jsText = preg_replace(
    '/const BRAND_LOGO_DATA = "data:image[^"]+";/',
    'const BRAND_LOGO_DATA = "/assets/logo.webp";',
    $jsText,
    1
);
$jsText = preg_replace(
    '/let saved=JSON\.parse\(localStorage\.getItem\(key\)\|\|"\{\}"\);/',
    'let saved={};',
    $jsText,
    1
);
$jsText = preg_replace(
    '/function persist\(\)\{localStorage\.setItem\(key,JSON\.stringify\(saved\)\);renderNav\(\);renderProgress\(\)\}/',
    'function persist(){if(window.InsightCourseSync){window.InsightCourseSync.scheduleSave();}renderNav();renderProgress();}',
    $jsText,
    1
);
$jsText = str_replace('try{localStorage.setItem(key,JSON.stringify(saved));', 'try{if(window.InsightCourseSync){window.InsightCourseSync.scheduleSave();}', $jsText);
$jsText = str_replace('localStorage.setItem(key,JSON.stringify(saved));', 'if(window.InsightCourseSync){window.InsightCourseSync.scheduleSave();}', $jsText);

$replacements = [
    'Ответ сохранится в этом браузере.' => 'Ответ сохраняется на сервере.',
    'Автосохранение включено для этого браузера и устройства.' => 'Автосохранение на сервере включено.',
    'Сохранено в этом браузере.' => 'Сохранено на сервере.',
    'сохраняются в этом браузере' => 'сохраняются на сервере',
    'сохраняются только в текущем браузере' => 'сохраняются в вашем учётном кабинете',
    'хранится в этом браузере' => 'сохранено на сервере',
    'сохранены в этом браузере' => 'сохранены на сервере',
    'Отметки и заметки сохраняются в этом браузере на этом устройстве.' => 'Прогресс и ответы сохраняются в вашем учётном кабинете.',
    'Файлы хранятся локально в этом браузере; в отчёт они включаются как вложения-ссылки. Максимум — 8 МБ на файл и 20 МБ на урок.' => 'Файлы сохраняются на сервере (до 5 файлов на урок, до 10 МБ каждый). В отчёт попадают ссылки на скачивание.',
    'Локальное хранилище вложений недоступно в этом браузере. Ответы можно сдавать отдельным файлом.' => 'Не удалось загрузить список вложений. Обновите страницу.',
    'Ответы и отметки сохраняются локально в браузере. Решение РОПа в этом автономном файле является локальной отметкой и не заменяет официальную фиксацию в КВАНТ.' => 'INSIGHTPRO · Отчёт сформирован на сервере. Решение РОПа в отчёте — локальная отметка в учебном кабинете.',
    '<div class="status" id="lessonSaveStatus">PDF создаётся через окно печати браузера. Прямое формирование PDF без браузера в этой автономной версии не используется.</div>' => '<div class="status" id="lessonSaveStatus">Отчёт с ответами скачивается с сервера (HTML). PDF — через печать скачанного файла.</div>',
    'Вложение удалено из локального хранилища.' => 'Вложение удалено с сервера.',
];
$jsText = str_replace(array_keys($replacements), array_values($replacements), $jsText);

$cssText = rtrim(implode('', $css));
// Фирменный блок переопределяет .wrap без display:grid — без этого колонки схлопываются.
$cssText = str_replace(
    '.wrap{max-width:1440px;margin:22px auto 28px;padding:0 18px;grid-template-columns:',
    '.wrap{max-width:1440px;margin:22px auto 28px;padding:0 18px;display:grid;grid-template-columns:',
    $cssText,
);
$navWrapFix = <<<'CSS'

/* Правки вёрстки навигации (длинные названия этапов и уроков) */
aside{position:sticky;top:14px;max-height:calc(100vh - 28px);overflow:auto;overflow-x:hidden}
aside .group-title{overflow-wrap:anywhere;line-height:1.45}
aside .day{align-items:flex-start;min-width:0}
aside .day-name{min-width:0;flex:1;overflow-wrap:anywhere;line-height:1.4}
CSS;
if (!str_contains($cssText, 'aside .day-name{min-width:0')) {
    $cssText .= $navWrapFix;
}
file_put_contents($root . '/public/assets/course.css', $cssText . "\n");
$jsText = preg_replace('/\s*renderNav\(\);renderProgress\(\);renderDay\(\);\s*\z/', "\n", $jsText);
file_put_contents($root . '/public/assets/course.js', $jsText);

$htmlHead = file_get_contents($source, false, null, 0, 500000);
if (preg_match('/<img class="brand-mark" src="data:image\/webp;base64,([^"]+)"/', $htmlHead, $logoMatch)) {
    $webp = base64_decode($logoMatch[1], true);
    if ($webp !== false) {
        file_put_contents($root . '/public/assets/logo.webp', $webp);
    }
}

file_put_contents(
    $root . '/templates/course/body.partial.php',
    <<<'HTML'
<header class="brand-header">
 <div class="header-inner">
  <img class="brand-mark" src="/assets/logo.webp" alt="INSIGHTPRO — КВАНТ, отдел продаж">
  <div class="header-copy">
   <div class="eyebrow"><span class="eyebrow-dot"></span> INSIGHTPRO · КВАНТ · ОТДЕЛ ПРОДАЖ</div>
   <h1>Курс подготовки менеджера по продажам</h1>
   <p>30 последовательных уроков: теория, самостоятельные задания, практика, учебный журнал и подтверждение навыков.</p>
   <p class="header-note">Вводный урок и 30 учебных модулей. Практический допуск и подтверждение прохождения осуществляет РОП.</p>
   <div class="header-tags"><span>30 уроков</span><span>Практика и обратная связь</span><span>Методология INSIGHT DRIVEN SALES™</span></div>
  </div>
 </div>
</header>
<div class="wrap">
<aside>
 <div class="progress-head"><span>Прогресс обучения</span><span id="progressText">0 / 30 уроков</span></div>
 <div class="track"><div class="bar" id="progressBar" style="width: 0%;"></div></div>
 <div class="small" style="margin-top:7px">Отмечайте модуль завершённым после проверки наставником.</div>
 <div id="nav"></div>
 <div class="actions course-toolbar">
   <button class="action" type="button" onclick="window.print()">Печать текущей страницы</button>
   <button class="action" type="button" onclick="exportData()">Общий отчёт о прогрессе</button>
 </div>
 <div class="status" id="courseSyncStatus">Загрузка данных с сервера…</div>
</aside>
<main class="main">
 <div id="content"></div>
</main>
</div>
<footer>INSIGHTPRO × КВАНТ — программа подготовки менеджера по продажам.</footer>
HTML
);

$titlesScript = $root . '/bin/extract-lesson-titles.php';
if (is_readable($titlesScript)) {
    passthru(PHP_BINARY . ' ' . escapeshellarg($titlesScript), $titlesExit);
}

echo "Extracted course.css, course.js, logo.webp, body.partial.php\n";