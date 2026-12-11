<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$src = $root . '/.project/9_Экскурсия в КВАНТ — INSIGHTPRO.html';
$outDir = $root . '/public/assets/excursion';

if (!is_readable($src)) {
    fwrite(STDERR, "Source HTML not found: {$src}\n");
    exit(1);
}

if (!is_dir($outDir) && !mkdir($outDir, 0755, true) && !is_dir($outDir)) {
    fwrite(STDERR, "Cannot create {$outDir}\n");
    exit(1);
}

$html = (string) file_get_contents($src);

/** @var list<array{0: callable(string): bool, 1: string}> */
$rules = [
    [static fn (string $a): bool => $a === 'ИНСАЙТПРО', 'insightpro-wordmark.png'],
    [static fn (string $a): bool => str_starts_with($a, 'Ноутбук с открытым'), 'hero-laptop.png'],
    [static fn (string $a): bool => str_starts_with($a, 'Фрагмент интерфейса'), 'about-interface.webp'],
    [static fn (string $a): bool => str_starts_with($a, 'Слайд 3'), 'slide-03.jpg'],
    [static fn (string $a): bool => str_starts_with($a, 'Слайд 8'), 'slide-08.jpg'],
    [static fn (string $a): bool => str_starts_with($a, 'Слайд 10'), 'slide-10.jpg'],
    [static fn (string $a): bool => str_starts_with($a, 'Слайд 12'), 'slide-12.jpg'],
    [static fn (string $a): bool => str_contains($a, 'Коммуникатор и контроль'), 'slide-06a.jpg'],
    [static fn (string $a): bool => str_contains($a, 'Основные инструменты'), 'slide-06b.jpg'],
    [static fn (string $a): bool => str_starts_with($a, 'Слайд 5'), 'slide-05.jpg'],
    [static fn (string $a): bool => str_starts_with($a, 'Сравнение работы'), 'changes-before-after.png'],
    [static fn (string $a): bool => str_starts_with($a, 'QR-код для перехода'), 'reviews-qr.png'],
    [static fn (string $a): bool => str_starts_with($a, 'QR-код страницы'), 'form-qr.png'],
    [static fn (string $a): bool => $a === 'КВАНТ', 'kvant-logo.png'],
];

function resolveFilename(string $alt, array $rules, int $fallbackIndex): string
{
    foreach ($rules as [$predicate, $file]) {
        if ($predicate($alt)) {
            return $file;
        }
    }

    return sprintf('asset-%02d.bin', $fallbackIndex);
}

function saveDataUri(string $dataUri, string $path): ?int
{
    if (!preg_match('#^data:([^;,]+);base64,(.+)$#s', $dataUri, $m)) {
        return null;
    }
    $decoded = base64_decode($m[2], true);
    if ($decoded === false) {
        return null;
    }
    file_put_contents($path, $decoded);

    return strlen($decoded);
}

$index = 0;
if (preg_match_all('#<img\b[^>]+>#', $html, $imgTags)) {
    foreach ($imgTags[0] as $tag) {
        if (!preg_match('#src="(data:[^"]+)"#', $tag, $srcM)) {
            continue;
        }
        $alt = '';
        if (preg_match('#alt="([^"]*)"#', $tag, $altM)) {
            $alt = $altM[1];
        }
        $filename = resolveFilename($alt, $rules, $index++);
        $bytes = saveDataUri($srcM[1], $outDir . '/' . $filename);
        if ($bytes !== null) {
            echo "/assets/excursion/{$filename}\t{$bytes}\t{$alt}\n";
        }
    }
}

if (preg_match('#<source\b[^>]*src="(data:video/[^"]+)"#', $html, $vidM)) {
    $bytes = saveDataUri($vidM[1], $outDir . '/formula-rosta.mp4');
    if ($bytes !== null) {
        echo "/assets/excursion/formula-rosta.mp4\t{$bytes}\tvideo\n";
    }
}

echo "Done.\n";