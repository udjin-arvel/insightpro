<?php

declare(strict_types=1);

use App\Middleware\CsrfMiddleware;
use App\Middleware\SessionMiddleware;
use League\Plates\Engine;
use Slim\Factory\AppFactory;
use Slim\Middleware\BodyParsingMiddleware;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
if (is_readable($root . '/.env')) {
    Dotenv\Dotenv::createImmutable($root)->safeLoad();
}

$app = AppFactory::create();
$app->addRoutingMiddleware();
$app->addErrorMiddleware(
    ($_ENV['APP_ENV'] ?? 'production') === 'local',
    true,
    true,
);

// LIFO: сессия и разбор тела запроса — до проверки CSRF (в т.ч. multipart).
$app->add(new CsrfMiddleware());
$app->add(new BodyParsingMiddleware());
$app->add(new SessionMiddleware());

$templates = new Engine($root . '/templates');
$templates->registerFunction('csrf_field', static function (): string {
    $token = htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8');

    return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
});

$registerRoutes = require $root . '/src/routes.php';
$registerRoutes($app, $templates);

$app->run();