<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Models\Attachment;
use App\Support\AttachmentStorage;
use App\Support\SessionAuth;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\UploadedFileInterface;
use Slim\Psr7\Stream;

final class AttachmentApiController
{
    public function list(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $params = $request->getQueryParams();
        $lessonId = isset($params['lesson_id']) ? (int) $params['lesson_id'] : -999;
        if ($lessonId < -1 || $lessonId > 29) {
            return $this->json($response, ['error' => 'Invalid lesson_id'], 422);
        }

        $items = Attachment::listForLesson($userId, $lessonId);

        return $this->json($response, ['items' => $items]);
    }

    public function upload(Request $request, Response $response): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $parsed = (array) $request->getParsedBody();
        $lessonId = isset($parsed['lesson_id']) ? (int) $parsed['lesson_id'] : -999;
        if ($lessonId < -1 || $lessonId > 29) {
            return $this->json($response, ['error' => 'Invalid lesson_id'], 422);
        }

        $files = $request->getUploadedFiles();
        $upload = $files['file'] ?? null;
        if (!$upload instanceof UploadedFileInterface) {
            return $this->json($response, ['error' => 'File is required'], 422);
        }

        if ($upload->getError() !== UPLOAD_ERR_OK) {
            return $this->json($response, ['error' => 'Upload failed'], 400);
        }

        if (Attachment::countForLesson($userId, $lessonId) >= AttachmentStorage::MAX_FILES_PER_LESSON) {
            return $this->json($response, [
                'error' => 'Максимум ' . AttachmentStorage::MAX_FILES_PER_LESSON . ' файлов на урок.',
            ], 422);
        }

        $size = (int) $upload->getSize();
        if ($size <= 0 || $size > AttachmentStorage::MAX_FILE_BYTES) {
            return $this->json($response, ['error' => 'Размер файла до 10 МБ.'], 422);
        }

        $clientName = $upload->getClientFilename() ?? 'file';
        $ext = AttachmentStorage::extensionFromFilename($clientName);
        if (!AttachmentStorage::isAllowedExtension($ext)) {
            return $this->json($response, ['error' => 'Тип файла не разрешён.'], 422);
        }

        $storedName = AttachmentStorage::generateStoredName($ext);
        $destPath = AttachmentStorage::pathForStoredName($storedName);
        $upload->moveTo($destPath);

        $mime = AttachmentStorage::detectMime($destPath);
        if (!AttachmentStorage::mimeMatchesExtension($ext, $mime)) {
            @unlink($destPath);

            return $this->json($response, ['error' => 'MIME-тип не совпадает с расширением.'], 422);
        }

        $id = Attachment::create(
            $userId,
            $lessonId,
            AttachmentStorage::safeOriginalName($clientName),
            $storedName,
            $mime,
            $size
        );

        return $this->json($response, [
            'ok' => true,
            'attachment' => [
                'id' => $id,
                'lesson_id' => $lessonId,
                'original_name' => AttachmentStorage::safeOriginalName($clientName),
                'size' => $size,
            ],
        ], 201);
    }

    public function download(Request $request, Response $response, array $args): Response
    {
        $user = SessionAuth::user();
        if ($user === null) {
            return $response->withStatus(401);
        }

        $id = (int) ($args['id'] ?? 0);
        $row = Attachment::findById($id);
        if ($row === null) {
            return $response->withStatus(404);
        }

        $isOwner = (int) $row['user_id'] === (int) $user['id'];
        $isAdmin = ($user['role'] ?? '') === 'admin';
        if (!$isOwner && !$isAdmin) {
            return $response->withStatus(403);
        }

        $path = AttachmentStorage::pathForStoredName((string) $row['stored_name']);
        if (!is_readable($path)) {
            return $response->withStatus(404);
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return $response->withStatus(500);
        }

        $filename = AttachmentStorage::safeOriginalName((string) $row['original_name']);
        $asciiFallback = preg_replace('/[^\x20-\x7E]+/', '_', $filename) ?: 'file';
        $disposition = 'attachment; filename="' . str_replace('"', '', $asciiFallback) . '"'
            . "; filename*=UTF-8''" . rawurlencode($filename);

        return $response
            ->withBody(new Stream($handle))
            ->withHeader('Content-Type', (string) $row['mime_type'])
            ->withHeader('Content-Length', (string) filesize($path))
            ->withHeader('Content-Disposition', $disposition);
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $userId = SessionAuth::id();
        if ($userId === null) {
            return $this->json($response, ['error' => 'Unauthorized'], 401);
        }

        $id = (int) ($args['id'] ?? 0);
        $row = Attachment::findById($id);
        if ($row === null) {
            return $this->json($response, ['error' => 'Not found'], 404);
        }

        if ((int) $row['user_id'] !== $userId) {
            return $this->json($response, ['error' => 'Forbidden'], 403);
        }

        $path = AttachmentStorage::pathForStoredName((string) $row['stored_name']);
        Attachment::deleteById($id, $userId);
        if (is_file($path)) {
            @unlink($path);
        }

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