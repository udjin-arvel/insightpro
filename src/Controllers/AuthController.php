<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Support\Csrf;
use App\Support\SessionAuth;
use League\Plates\Engine;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class AuthController
{
    public function __construct(
        private readonly Engine $templates,
    ) {
    }

    public function showLogin(Request $request, Response $response): Response
    {
        $params = $request->getQueryParams();

        return $this->html($response, 'auth/login', [
            'title' => 'Вход — INSIGHTPRO × КВАНТ',
            'csrf_token' => Csrf::token(),
            'errors' => $this->pullFlash('errors', []),
            'old' => $this->pullFlash('old', []),
            'next' => $this->sanitizeNext($params['next'] ?? '/education'),
        ]);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = (array) $request->getParsedBody();
        $login = trim((string) ($data['login'] ?? ''));
        $password = (string) ($data['password'] ?? '');
        $remember = !empty($data['remember']);
        $next = $this->sanitizeNext((string) ($data['next'] ?? '/education'));

        $errors = [];
        if ($login === '') {
            $errors[] = 'Укажите email или телефон.';
        }
        if ($password === '') {
            $errors[] = 'Введите пароль.';
        }

        if ($errors !== []) {
            return $this->redirectWithInput($response, '/login', $errors, [
                'login' => $login,
                'remember' => $remember ? '1' : '0',
                'next' => $next,
            ]);
        }

        $user = User::findByLogin($login);
        if ($user === null || !User::verifyPassword($user, $password)) {
            return $this->redirectWithInput($response, '/login', ['Неверный логин или пароль.'], [
                'login' => $login,
                'next' => $next,
            ]);
        }

        SessionAuth::login($user, $remember);

        return $this->redirect($response, $next);
    }

    public function showRegister(Request $request, Response $response): Response
    {
        return $this->html($response, 'auth/register', [
            'title' => 'Регистрация — INSIGHTPRO × КВАНТ',
            'csrf_token' => Csrf::token(),
            'errors' => $this->pullFlash('errors', []),
            'old' => $this->pullFlash('old', []),
        ]);
    }

    public function register(Request $request, Response $response): Response
    {
        $data = (array) $request->getParsedBody();
        $email = User::normalizeEmail(isset($data['email']) ? (string) $data['email'] : null);
        $phone = User::normalizePhone(isset($data['phone']) ? (string) $data['phone'] : null);
        $password = (string) ($data['password'] ?? '');
        $passwordConfirm = (string) ($data['password_confirm'] ?? '');
        $policy = !empty($data['privacy_policy']);

        $old = [
            'email' => $email ?? (string) ($data['email'] ?? ''),
            'phone' => $phone ?? (string) ($data['phone'] ?? ''),
        ];

        $errors = [];
        if ($email === null && $phone === null) {
            $errors[] = 'Укажите email или телефон (хотя бы одно поле).';
        }
        if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Некорректный email.';
        }
        if ($phone !== null && strlen(preg_replace('/\D+/', '', $phone) ?? '') < 10) {
            $errors[] = 'Некорректный номер телефона.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Пароль должен быть не короче 8 символов.';
        }
        if ($password !== $passwordConfirm) {
            $errors[] = 'Пароли не совпадают.';
        }
        if (!$policy) {
            $errors[] = 'Необходимо принять политику конфиденциальности.';
        }
        if ($email !== null && User::findByEmail($email) !== null) {
            $errors[] = 'Пользователь с таким email уже зарегистрирован.';
        }
        if ($phone !== null && User::findByPhone($phone) !== null) {
            $errors[] = 'Пользователь с таким телефоном уже зарегистрирован.';
        }

        if ($errors !== []) {
            return $this->redirectWithInput($response, '/register', $errors, $old);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userId = User::create($email, $phone, $hash, 'student');
        $user = User::findById($userId);
        if ($user === null) {
            return $this->redirectWithInput($response, '/register', ['Ошибка регистрации. Попробуйте позже.'], $old);
        }

        SessionAuth::login($user, false);

        return $this->redirect($response, '/education');
    }

    public function logout(Request $request, Response $response): Response
    {
        SessionAuth::logout();

        return $this->redirect($response, '/login');
    }

    private function html(Response $response, string $template, array $data): Response
    {
        $response->getBody()->write($this->templates->render($template, $data));

        return $response->withHeader('Content-Type', 'text/html; charset=utf-8');
    }

    private function redirect(Response $response, string $path): Response
    {
        return $response
            ->withHeader('Location', $path)
            ->withStatus(302);
    }

    private function redirectWithInput(Response $response, string $path, array $errors, array $old): Response
    {
        $_SESSION['_flash_errors'] = $errors;
        $_SESSION['_flash_old'] = $old;

        return $this->redirect($response, $path);
    }

    private function pullFlash(string $key, mixed $default): mixed
    {
        $sessionKey = '_flash_' . $key;
        $value = $_SESSION[$sessionKey] ?? $default;
        unset($_SESSION[$sessionKey]);

        return $value;
    }

    private function sanitizeNext(string $next): string
    {
        if ($next === '' || !str_starts_with($next, '/') || str_starts_with($next, '//')) {
            return '/education';
        }

        return $next;
    }
}