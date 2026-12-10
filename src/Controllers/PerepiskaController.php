<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Csrf;
use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class PerepiskaController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $loggedIn = SessionAuth::check();
        $html = $this->templates->render('perepiska/shell', [
            'title' => 'КВАНТ — переписка, подогрев и запись на презентацию',
            'user' => $loggedIn ? SessionAuth::user() : null,
            'logged_in' => $loggedIn,
            'csrf_token' => Csrf::token(),
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}