<?php

declare(strict_types=1);

$path = dirname(__DIR__) . '/templates/navigator/body.partial.php';
$c = (string) file_get_contents($path);

$old = '<button onclick="makeNote()">Сформировать заметку</button><button class="secondary" onclick="copyNote()">Скопировать</button>';
$new = '<p id="crmSaveStatus" class="crm-save-status muted" aria-live="polite"></p>'
    . '<div class="note-actions"><button type="button" onclick="makeNote()">Сформировать заметку</button>'
    . '<button type="button" class="secondary" onclick="copyNote()">Скопировать</button></div>';

if (strpos($c, $old) === false) {
    fwrite(STDERR, "record buttons pattern not found\n");
    exit(1);
}
$c = str_replace($old, $new, $c);
$c = (string) preg_replace('/src="data:image[^"]+"/', 'src="/assets/logo.webp"', $c, 1);
file_put_contents($path, $c);
echo "ok\n";