<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

final class SessionMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $secure = SessionAuth::cookieSecureForIni();
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_name($_ENV['SESSION_NAME'] ?? 'insightpro_sess');
            session_start();
        }

        SessionAuth::attemptRememberFromCookie();

        return $handler->handle($request);
    }
}