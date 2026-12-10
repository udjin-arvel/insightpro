<?php

declare(strict_types=1);

namespace App\Support;

/** Централизованные флаги доступа к рабочим страницам (гость / только авторизация). */
final class PageAccess
{
    public static function educationRequiresAuth(): bool
    {
        return true;
    }

    public static function navigatorRequiresAuth(): bool
    {
        return true;
    }
}