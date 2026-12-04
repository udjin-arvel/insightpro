<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Exception\HttpForbiddenException;

final class AdminMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $user = SessionAuth::user();
        if ($user !== null && ($user['role'] ?? '') === 'admin') {
            return $handler->handle($request);
        }

        throw new HttpForbiddenException($request, 'Доступ только для администратора.');
    }
}