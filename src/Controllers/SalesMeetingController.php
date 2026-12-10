<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class SalesMeetingController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $html = $this->templates->render('sales-meeting/shell', [
            'title' => 'КВАНТ | Навигатор продающей встречи — INSIGHTPRO',
            'user' => SessionAuth::user(),
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}