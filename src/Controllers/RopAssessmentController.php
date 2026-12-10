<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class RopAssessmentController
{
    /** @var array<string, array{title: string, slug: string, path: string}> */
    private const PAGES = [
        'readiness' => [
            'title' => 'Оценка готовности МПП к работе',
            'slug' => 'readiness',
            'path' => '/rop/readiness',
        ],
        'skills-map' => [
            'title' => 'Карта оценки знаний и практических навыков МПП',
            'slug' => 'skills-map',
            'path' => '/rop/skills-map',
        ],
        'presentation' => [
            'title' => 'Оценка навыков продающей презентации МПП',
            'slug' => 'presentation',
            'path' => '/rop/presentation',
        ],
        'practice' => [
            'title' => 'Оценка практических навыков МПП',
            'slug' => 'practice',
            'path' => '/rop/practice',
        ],
    ];

    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function readiness(Request $request, Response $response): Response
    {
        return $this->render('readiness', $response);
    }

    public function skillsMap(Request $request, Response $response): Response
    {
        return $this->render('skills-map', $response);
    }

    public function presentation(Request $request, Response $response): Response
    {
        return $this->render('presentation', $response);
    }

    public function practice(Request $request, Response $response): Response
    {
        return $this->render('practice', $response);
    }

    private function render(string $key, Response $response): Response
    {
        $page = self::PAGES[$key];
        $slug = $page['slug'];
        $html = $this->templates->render('rop/shell', [
            'title' => $page['title'] . ' — INSIGHTPRO',
            'page_title' => $page['title'],
            'user' => SessionAuth::user(),
            'slug' => $slug,
            'login_next' => $page['path'],
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}