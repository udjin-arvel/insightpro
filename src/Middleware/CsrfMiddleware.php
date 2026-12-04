<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Support\Csrf;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Exception\HttpForbiddenException;

final class CsrfMiddleware implements MiddlewareInterface
{
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $method = strtoupper($request->getMethod());
        if (in_array($method, self::SAFE_METHODS, true)) {
            return $handler->handle($request);
        }

        $path = $request->getUri()->getPath();
        if ($method === 'POST' && $path === '/api/lead') {
            return $handler->handle($request);
        }

        $parsed = $request->getParsedBody();
        $token = null;
        if (is_array($parsed) && isset($parsed['_csrf_token'])) {
            $token = (string) $parsed['_csrf_token'];
        }
        if ($token === null || $token === '') {
            $headers = $request->getHeaderLine('X-CSRF-Token');
            if ($headers !== '') {
                $token = $headers;
            }
        }
        if (($token === null || $token === '') && isset($_POST['_csrf_token'])) {
            $token = (string) $_POST['_csrf_token'];
        }

        if (!Csrf::validate($token)) {
            throw new HttpForbiddenException($request, 'Неверный или устаревший CSRF-токен. Обновите страницу и попробуйте снова.');
        }

        return $handler->handle($request);
    }
}