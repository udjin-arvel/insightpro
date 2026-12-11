<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Support\LeadFormValidator;
use App\Support\LeadMailer;
use App\Support\LeadRateLimiter;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
final class LeadApiController
{
    public function submit(Request $request, Response $response): Response
    {
        $payload = $request->getParsedBody();
        if (!is_array($payload)) {
            $raw = (string) $request->getBody();
            $decoded = json_decode($raw, true);
            $payload = is_array($decoded) ? $decoded : [];
        }

        $clientIp = $this->clientIp($request);
        if (LeadRateLimiter::isLimited($clientIp)) {
            return $this->json($response, [
                'ok' => false,
                'errors' => ['spam' => 'Слишком много заявок. Попробуйте позже.'],
            ], 429);
        }

        $startedAt = isset($payload['formStartedAt']) ? (int) $payload['formStartedAt'] : 0;
        if ($startedAt > 0 && (int) (microtime(true) * 1000) - $startedAt < 1200) {
            return $this->json($response, [
                'ok' => false,
                'errors' => ['spam' => 'Пожалуйста, подождите секунду и отправьте заявку повторно.'],
            ], 422);
        }

        $errors = LeadFormValidator::validate($payload);
        if ($errors !== []) {
            return $this->json($response, ['ok' => false, 'errors' => $errors], 422);
        }

        $source = trim((string) ($payload['source'] ?? ''));
        if ($source !== 'excursion') {
            $source = 'home';
        }

        $lead = [
            'name' => trim((string) ($payload['name'] ?? '')),
            'company' => trim((string) ($payload['company'] ?? '')),
            'phone' => trim((string) ($payload['phone'] ?? '')),
            'email' => trim((string) ($payload['email'] ?? '')),
            'task' => trim((string) ($payload['task'] ?? '')),
            'source' => $source,
        ];

        try {
            (new LeadMailer())->send($lead, $clientIp);
            LeadRateLimiter::record($clientIp);
        } catch (\Throwable $e) {
            $message = ($_ENV['APP_ENV'] ?? 'production') === 'local'
                ? $e->getMessage()
                : 'Не удалось отправить заявку. Попробуйте позже или свяжитесь с нами по телефону.';

            return $this->json($response, [
                'ok' => false,
                'errors' => ['form' => $message],
            ], 503);
        }

        return $this->json($response, ['ok' => true], 200);
    }

    private function clientIp(Request $request): string
    {
        $forwarded = $request->getHeaderLine('X-Forwarded-For');
        if ($forwarded !== '') {
            $parts = explode(',', $forwarded);

            return trim($parts[0]);
        }

        $serverParams = $request->getServerParams();

        return (string) ($serverParams['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    private function json(Response $response, array $payload, int $status): Response
    {
        $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE));
        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }
}