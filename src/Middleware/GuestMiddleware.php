<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;

final class GuestMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly string $redirectTo = '/course',
    ) {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (!SessionAuth::check()) {
            return $handler->handle($request);
        }

        $response = new Response();

        return $response
            ->withHeader('Location', $this->redirectTo)
            ->withStatus(302);
    }
}