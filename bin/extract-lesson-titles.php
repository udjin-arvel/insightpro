<?php

declare(strict_types=1);

$js = file_get_contents(dirname(__DIR__) . '/public/assets/course.js');
if (!preg_match('/const days=(\[[\s\S]*?\]);\s*\nconst phaseShort/', $js, $m)) {
    fwrite(STDERR, "days array not found\n");
    exit(1);
}

/** @var list<array{0: string}> $days */
$days = null;
eval('$days = ' . $m[1] . ';');

$titles = [];
foreach ($days as $i => $row) {
    $titles[(string) $i] = $row[0];
}

$out = dirname(__DIR__) . '/data/course-lesson-titles.json';
if (!is_dir(dirname($out))) {
    mkdir(dirname($out), 0755, true);
}
file_put_contents($out, json_encode($titles, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
echo "Wrote {$out} (" . count($titles) . " lessons)\n";