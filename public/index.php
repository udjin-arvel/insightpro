<?php

declare(strict_types=1);

use App\Middleware\CsrfMiddleware;
use App\Middleware\SessionMiddleware;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;
use Slim\Middleware\BodyParsingMiddleware;
use Slim\Psr7\Response as SlimResponse;

require dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);
if (is_readable($root . '/.env')) {
    Dotenv\Dotenv::createImmutable($root)->safeLoad();
}

$app = AppFactory::create();
$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(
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

$errorMiddleware->setErrorHandler(
    HttpNotFoundException::class,
    static function (
        Request $request,
        Throwable $exception,
        bool $displayErrorDetails,
        bool $logErrors,
        bool $logErrorDetails,
    ) use ($templates): Response {
        $response = new SlimResponse();
        $path = $request->getUri()->getPath();

        if (str_starts_with($path, '/api')) {
            $response->getBody()->write((string) json_encode(['error' => 'Not found'], JSON_UNESCAPED_UNICODE));

            return $response
                ->withHeader('Content-Type', 'application/json; charset=utf-8')
                ->withStatus(404);
        }

        $html = $templates->render('not-found', [
            'title' => 'Страница не найдена — INSIGHTPRO',
            'path' => $path,
        ]);
        $response->getBody()->write($html);

        return $response
            ->withHeader('Content-Type', 'text/html; charset=utf-8')
            ->withStatus(404);
    },
);

$registerRoutes = require $root . '/src/routes.php';
$registerRoutes($app, $templates);

$app->run();