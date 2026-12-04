<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;

final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly string $loginPath = '/login',
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (SessionAuth::check()) {
            return $handler->handle($request);
        }

        $response = new Response();
        $target = $this->loginPath . '?next=' . rawurlencode($request->getUri()->getPath());

        return $response
            ->withHeader('Location', $target)
            ->withStatus(302);
    }
}