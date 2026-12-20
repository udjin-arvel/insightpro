<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class NavigatorV2Controller
{
    public function index(Request $request, Response $response): Response
    {
        $htmlPath = dirname(__DIR__, 2) . '/storage/navigator-v2.html';
        if (!is_readable($htmlPath)) {
            $response->getBody()->write(
                '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>ИНСАЙТПРО</title></head>'
                . '<body><p>Навигатор не собран. Выполните <code>php bin/extract-navigator-v2.php</code>.</p></body></html>',
            );

            return $response->withHeader('Content-Type', 'text/html; charset=utf-8')->withStatus(503);
        }

        $response->getBody()->write((string) file_get_contents($htmlPath));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}