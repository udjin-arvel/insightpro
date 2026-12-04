<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Answer;
use App\Models\Attachment;
use App\Models\LessonProgress;
use App\Models\User;
use App\Support\AdminLessonPresenter;
use App\Support\Csrf;
use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpNotFoundException;

final class AdminController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $html = $this->templates->render('admin/index', [
            'title' => 'Админ-панель — студенты',
            'users' => User::listForAdmin(),
            'admin' => SessionAuth::user(),
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    public function showStudent(Request $request, Response $response, array $args): Response
    {
        $student = $this->loadStudent($request, $args);
        $userId = (int) $student['id'];

        $answers = Answer::forUser($userId);
        $profile = $answers[-1][Answer::PROFILE_KEY] ?? null;
        $progress = LessonProgress::forUser($userId);
        $lessons = AdminLessonPresenter::collectLessons($answers, $progress);
        $attachments = Attachment::listForUser($userId);

        $html = $this->templates->render('admin/student', [
            'title' => 'Студент — ' . User::displayName($student),
            'student' => $student,
            'profile' => is_array($profile) ? $profile : [],
            'doneLessons' => LessonProgress::countDoneForUser($userId),
            'lessons' => $lessons,
            'attachments' => $attachments,
            'csrf_token' => Csrf::token(),
            'admin' => SessionAuth::user(),
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    public function resetProgress(Request $request, Response $response, array $args): Response
    {
        $student = $this->loadStudent($request, $args);
        $userId = (int) $student['id'];

        if (($student['role'] ?? '') === 'admin') {
            return $response->withHeader('Location', '/admin/students/' . $userId)
                ->withStatus(302);
        }

        Answer::deleteAllForUser($userId);
        LessonProgress::deleteAllForUser($userId);

        return $response->withHeader('Location', '/admin/students/' . $userId . '?reset=ok')
            ->withStatus(302);
    }

    private function loadStudent(ServerRequestInterface $request, array $args): array
    {
        $id = (int) ($args['id'] ?? 0);
        if ($id <= 0) {
            throw new HttpNotFoundException($request);
        }

        $student = User::findById($id);
        if ($student === null) {
            throw new HttpNotFoundException($request);
        }

        return $student;
    }
}