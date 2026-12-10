<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Answer;
use App\Models\Attachment;
use App\Models\LessonProgress;
use App\Models\User;
use App\Support\AdminLessonPresenter;
use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class ProfileController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $user = SessionAuth::user();
        if ($user === null) {
            return $response->withHeader('Location', '/login?next=/profile')->withStatus(302);
        }

        $userId = (int) $user['id'];
        $answers = Answer::forUser($userId);
        $profile = $answers[-1][Answer::PROFILE_KEY] ?? null;
        $progress = LessonProgress::forUser($userId);
        $lessons = AdminLessonPresenter::collectLessons($answers, $progress);
        $attachments = Attachment::listForUser($userId);

        $html = $this->templates->render('profile/index', [
            'title' => 'Мой профиль — ' . User::displayName($user),
            'user' => $user,
            'profile' => is_array($profile) ? $profile : [],
            'doneLessons' => LessonProgress::countDoneForUser($userId),
            'lessons' => $lessons,
            'attachments' => $attachments,
            'login_next' => '/profile',
        ]);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }
}