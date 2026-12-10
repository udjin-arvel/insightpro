<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Answer;
use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class KpApiController
{
    private const LESSON_ID = -3;
    private const MAX_FIELD_LEN = 20000;

    /** @var list<string> */
    private const FIELDS = [
        'company',
        'contact',
        'manager',
        'date',
        'pain',
        'goal',
        'tariff',
        'staff',
        'period',
        'customPrice',
        'support',
        'supportMonths',
        'servicesPrice',
        'services',
        'stages',
        'timing',
        'agreements',
        'payment',
        'next',
        'notes',
    ];

    public function getCard(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $card = Answer::getByKey($userId, self::LESSON_ID, Answer::KP_CARD_KEY);

        return $this->json($response, ['card' => $this->normalizeCard($card ?? [])]);
    }

    public function saveCard(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $body = (array) $request->getParsedBody();
        $raw = $body['card'] ?? null;
        if (!is_array($raw)) {
            return $this->json($response, ['error' => 'card object required'], 422);
        }

        $card = $this->normalizeCard($raw);
        Answer::upsert($userId, self::LESSON_ID, Answer::KP_CARD_KEY, $card);

        return $this->json($response, ['ok' => true, 'card' => $card]);
    }

    /** @param array<string, mixed> $raw */
    private function normalizeCard(array $raw): array
    {
        $out = [];
        foreach (self::FIELDS as $field) {
            if ($field === 'support') {
                $out[$field] = !empty($raw[$field]) && $raw[$field] !== '0' && $raw[$field] !== 'false';
                continue;
            }
            $value = $raw[$field] ?? '';
            if (!is_string($value) && !is_numeric($value)) {
                $value = '';
            }
            $out[$field] = mb_substr((string) $value, 0, self::MAX_FIELD_LEN);
        }

        return $out;
    }

    private function json(Response $response, array $payload, int $status = 200): Response
    {
        $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }
}