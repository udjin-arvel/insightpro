<?php

declare(strict_types=1);

use App\Controllers\Api\AttachmentApiController;
use App\Controllers\Api\CourseApiController;
use App\Controllers\Api\LeadApiController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\Api\KpApiController;
use App\Controllers\Api\NavigatorApiController;
use App\Controllers\Api\PerepiskaApiController;
use App\Controllers\AgentsController;
use App\Controllers\DiagnosticController;
use App\Controllers\CourseController;
use App\Controllers\FirstDayController;
use App\Controllers\RopAssessmentController;
use App\Controllers\GuideController;
use App\Controllers\KpController;
use App\Controllers\NavigatorController;
use App\Controllers\NavigatorV2Controller;
use App\Controllers\OverviewController;
use App\Controllers\PerepiskaController;
use App\Controllers\ProfileController;
use App\Controllers\SalesMeetingController;
use App\Support\PageAccess;
use App\Database;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;

return function (App $app, Engine $templates): void {
    $auth = new AuthController($templates);
    $course = new CourseController($templates);
    $navigator = new NavigatorController($templates);
    $navigatorV2 = new NavigatorV2Controller();
    $navigatorApi = new NavigatorApiController();
    $kp = new KpController($templates);
    $kpApi = new KpApiController();
    $perepiska = new PerepiskaController($templates);
    $perepiskaApi = new PerepiskaApiController();
    $courseApi = new CourseApiController();
    $attachmentApi = new AttachmentApiController();
    $admin = new AdminController($templates);
    $profile = new ProfileController($templates);
    $overview = new OverviewController($templates);
    $firstDay = new FirstDayController($templates);
    $guide = new GuideController($templates);
    $salesMeeting = new SalesMeetingController($templates);
    $agents = new AgentsController($templates);
    $diagnostic = new DiagnosticController($templates);
    $ropAssessment = new RopAssessmentController($templates);
    $leadApi = new LeadApiController();
    $guest = new GuestMiddleware('/education');
    $requireAuth = new AuthMiddleware('/login');

    $redirectSitePrefix = static function (Response $response): Response {
        return $response->withHeader('Location', '/')->withStatus(301);
    };
    $app->get('/_site', $redirectSitePrefix);
    $app->get('/_site/', $redirectSitePrefix);

    $app->get('/', function (Request $request, Response $response): Response {
        $landingIndex = dirname(__DIR__) . '/storage/landing-index.html';
        if (!is_readable($landingIndex)) {
            $response->getBody()->write(
                '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>ИНСАЙТПРО</title></head>'
                . '<body><p>Главная страница не собрана. Выполните <code>npm run build</code> в каталоге <code>landing</code>.</p></body></html>',
            );

            return $response->withHeader('Content-Type', 'text/html; charset=utf-8')->withStatus(503);
        }

        $response->getBody()->write((string) file_get_contents($landingIndex));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    });

    $servePrerenderedLanding = static function (Response $response, string $storageFile, string $buildHint): Response {
        $htmlPath = dirname(__DIR__) . '/storage/' . $storageFile;
        if (!is_readable($htmlPath)) {
            $response->getBody()->write(
                '<!DOCTYPE html><html lang="ru"><head><meta charset="utf-8"><title>ИНСАЙТПРО</title></head>'
                . '<body><p>Страница не собрана. Выполните <code>npm run build</code> в каталоге <code>landing</code>'
                . ($buildHint !== '' ? ' (' . $buildHint . ')' : '')
                . '.</p></body></html>',
            );

            return $response->withHeader('Content-Type', 'text/html; charset=utf-8')->withStatus(503);
        }

        $response->getBody()->write((string) file_get_contents($htmlPath));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    };

    $app->get('/excursion', static function (Request $request, Response $response) use ($servePrerenderedLanding): Response {
        return $servePrerenderedLanding($response, 'excursion-index.html', 'маршрут /excursion');
    });

    $app->get('/client-acquisition', static function (Request $request, Response $response) use ($servePrerenderedLanding): Response {
        return $servePrerenderedLanding($response, 'client-acquisition-index.html', 'маршрут /client-acquisition');
    });

    $app->post('/api/lead', [$leadApi, 'submit']);

    $app->get('/privacy', function (Request $request, Response $response) use ($templates): Response {
        $html = $templates->render('privacy', ['title' => 'Политика конфиденциальности']);
        $response->getBody()->write($html);

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    });

    $app->get('/health', function (Request $request, Response $response): Response {
        $payload = [
            'status' => 'ok',
            'app' => 'insightsales-course',
            'database' => 'unknown',
        ];

        try {
            Database::connect()->query('SELECT 1');
            $payload['database'] = 'connected';
        } catch (Throwable $e) {
            $payload['status'] = 'degraded';
            $payload['database'] = 'error';
            $payload['message'] = ($_ENV['APP_ENV'] ?? 'production') === 'local'
                ? $e->getMessage()
                : 'Connection failed';
        }

        $response->getBody()->write((string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($payload['status'] === 'ok' ? 200 : 503);
    });

    $app->group('', function ($group) use ($auth, $guest) {
        $group->get('/login', [$auth, 'showLogin'])->add($guest);
        $group->post('/login', [$auth, 'login'])->add($guest);
        $group->get('/register', [$auth, 'showRegister'])->add($guest);
        $group->post('/register', [$auth, 'register'])->add($guest);
    });

    $app->post('/logout', [$auth, 'logout'])->add($requireAuth);

    $app->get('/profile', [$profile, 'index'])->add($requireAuth);

    $app->get('/overview', [$overview, 'index'])->add($requireAuth);
    $app->get('/first-day', [$firstDay, 'index'])->add($requireAuth);
    $app->get('/guide', [$guide, 'index'])->add($requireAuth);
    $app->get('/sales-meeting', [$salesMeeting, 'index'])->add($requireAuth);

    $app->get('/agents', [$agents, 'index'])->add($requireAuth);
    $app->get('/diagnostic', [$diagnostic, 'index'])->add($requireAuth);
    $app->get('/rop/readiness', [$ropAssessment, 'readiness'])->add($requireAuth);
    $app->get('/rop/skills-map', [$ropAssessment, 'skillsMap'])->add($requireAuth);
    $app->get('/rop/presentation', [$ropAssessment, 'presentation'])->add($requireAuth);
    $app->get('/rop/practice', [$ropAssessment, 'practice'])->add($requireAuth);

    $educationRoute = $app->get('/education', [$course, 'index']);
    if (PageAccess::educationRequiresAuth()) {
        $educationRoute->add($requireAuth);
    }

    $app->get('/navigator-guide', [$navigator, 'index'])->add($requireAuth);

    $navigatorRoute = $app->get('/navigator', [$navigatorV2, 'index']);
    if (PageAccess::navigatorRequiresAuth()) {
        $navigatorRoute->add($requireAuth);
    }

    $app->get('/kp', [$kp, 'index']);

    $app->get('/perepiska', [$perepiska, 'index']);

    $app->get('/course', function (Request $request, Response $response): Response {
        return $response->withHeader('Location', '/education')->withStatus(301);
    });

    $app->group('/api', function ($group) use ($courseApi, $attachmentApi, $navigatorApi, $kpApi, $perepiskaApi, $requireAuth) {
        $group->get('/navigator/card', [$navigatorApi, 'getCard']);
        $group->put('/navigator/card', [$navigatorApi, 'saveCard']);

        $group->get('/kp/card', [$kpApi, 'getCard']);
        $group->put('/kp/card', [$kpApi, 'saveCard']);

        $group->get('/perepiska/card', [$perepiskaApi, 'getCard']);
        $group->put('/perepiska/card', [$perepiskaApi, 'saveCard']);

        $group->get('/course/state', [$courseApi, 'state']);
        $group->get('/course/lessons/{lessonId}/report', [$courseApi, 'lessonReport']);
        $group->put('/course/lessons/{lessonId}', [$courseApi, 'saveLesson']);
        $group->put('/course/profile', [$courseApi, 'saveProfile']);
        $group->post('/answers', [$courseApi, 'saveAnswer']);
        $group->post('/progress', [$courseApi, 'saveProgress']);

        $group->get('/attachments', [$attachmentApi, 'list']);
        $group->post('/attachments', [$attachmentApi, 'upload']);
        $group->delete('/attachments/{id}', [$attachmentApi, 'delete']);
        $group->get('/attachments/download/{id}', [$attachmentApi, 'download']);
    })->add($requireAuth);

    $adminMiddleware = new AdminMiddleware();
    $app->group('/admin', function ($group) use ($admin) {
        $group->get('', [$admin, 'index']);
        $group->get('/students/{id}', [$admin, 'showStudent']);
        $group->post('/students/{id}/reset', [$admin, 'resetProgress']);
    })->add($adminMiddleware)->add($requireAuth);
};