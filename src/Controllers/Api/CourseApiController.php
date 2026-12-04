<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Answer;
use App\Models\Attachment;
use App\Models\LessonProgress;
use App\Support\LessonReportBuilder;
use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class CourseApiController
{
    public function state(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $answers = Answer::forUser($userId);
        $progress = LessonProgress::forUser($userId);
        $saved = [];

        foreach ($answers as $lessonId => $items) {
            if (isset($items[Answer::PROFILE_KEY]) && $lessonId === -1) {
                $saved['_profile'] = $items[Answer::PROFILE_KEY];
                continue;
            }
            if (isset($items[Answer::BUNDLE_KEY])) {
                $saved[(string) $lessonId] = $items[Answer::BUNDLE_KEY];
            }
        }

        foreach ($progress as $lessonId => $row) {
            if ($lessonId < 0) {
                continue;
            }
            $key = (string) $lessonId;
            if (!isset($saved[$key])) {
                $saved[$key] = [];
            }
            if (($row['status'] ?? '') === 'done') {
                $saved[$key]['done'] = true;
            }
        }

        $attachmentIndex = [];
        foreach (Attachment::listForUser($userId) as $row) {
            $lid = (string) (int) $row['lesson_id'];
            $attachmentIndex[$lid] ??= [];
            $attachmentIndex[$lid][] = [
                'id' => (int) $row['id'],
                'original_name' => $row['original_name'],
                'size' => (int) $row['size'],
                'created_at' => $row['created_at'],
            ];
        }

        return $this->json($response, [
            'saved' => $saved,
            'progress' => $progress,
            'attachments' => $attachmentIndex,
        ]);
    }

    public function saveLesson(Request $request, Response $response, array $args): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $lessonId = (int) ($args['lessonId'] ?? 0);
        if ($lessonId < -1 || $lessonId > 29) {
            return $this->json($response, ['error' => 'Invalid lesson'], 422);
        }

        $body = (array) $request->getParsedBody();
        $state = $body['state'] ?? null;
        if (!is_array($state)) {
            return $this->json($response, ['error' => 'state object required'], 422);
        }

        Answer::upsert($userId, $lessonId, Answer::BUNDLE_KEY, $state);
        LessonProgress::syncDoneFromBundle($userId, $lessonId, $state);

        return $this->json($response, ['ok' => true]);
    }

    public function saveProfile(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $body = (array) $request->getParsedBody();
        $profile = $body['profile'] ?? null;
        if (!is_array($profile)) {
            return $this->json($response, ['error' => 'profile object required'], 422);
        }

        Answer::upsert($userId, -1, Answer::PROFILE_KEY, [
            'name' => (string) ($profile['name'] ?? ''),
            'taskRef' => (string) ($profile['taskRef'] ?? ''),
        ]);

        return $this->json($response, ['ok' => true]);
    }

    public function saveAnswer(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $body = (array) $request->getParsedBody();
        $lessonId = isset($body['lesson_id']) ? (int) $body['lesson_id'] : null;
        $activityKey = isset($body['activity_key']) ? trim((string) $body['activity_key']) : '';
        $data = $body['answer_data'] ?? null;

        if ($lessonId === null || $lessonId < -1 || $lessonId > 29 || $activityKey === '' || !is_array($data)) {
            return $this->json($response, ['error' => 'Invalid payload'], 422);
        }

        Answer::upsert($userId, $lessonId, $activityKey, $data);

        return $this->json($response, ['ok' => true]);
    }

    public function lessonReport(Request $request, Response $response, array $args): Response
    {
        $sessionUserId = SessionAuth::id();
        if ($sessionUserId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $lessonId = (int) ($args['lessonId'] ?? -999);
        if ($lessonId < -1 || $lessonId > 29) {
            return $this->json($response, ['error' => 'Invalid lesson'], 422);
        }

        $user = SessionAuth::user();
        $targetUserId = $sessionUserId;
        $queryUserId = $request->getQueryParams()['user_id'] ?? null;
        if ($queryUserId !== null && $queryUserId !== '') {
            if (($user['role'] ?? '') !== 'admin') {
                return $this->json($response, ['error' => 'Forbidden'], 403);
            }
            $targetUserId = (int) $queryUserId;
        }

        $html = LessonReportBuilder::buildHtml($targetUserId, $lessonId);
        $filename = LessonReportBuilder::attachmentFilename($targetUserId, $lessonId);
        $asciiName = preg_replace('/[^\x20-\x7E]+/', '_', $filename) ?: 'lesson-report.html';

        $response->getBody()->write($html);

        return $response
            ->withHeader('Content-Type', 'text/html; charset=utf-8')
            ->withHeader('Content-Disposition', 'attachment; filename="' . $asciiName . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    }

    public function saveProgress(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $body = (array) $request->getParsedBody();
        $lessonId = isset($body['lesson_id']) ? (int) $body['lesson_id'] : -999;
        $status = (string) ($body['status'] ?? 'in_progress');
        if ($lessonId < 0 || $lessonId > 29) {
            return $this->json($response, ['error' => 'Invalid lesson_id'], 422);
        }
        if (!in_array($status, ['in_progress', 'done'], true)) {
            return $this->json($response, ['error' => 'Invalid status'], 422);
        }

        LessonProgress::setStatus($userId, $lessonId, $status);

        return $this->json($response, ['ok' => true]);
    }

    private function json(Response $response, array $payload, int $status = 200): Response
    {
        $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE));

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }
}