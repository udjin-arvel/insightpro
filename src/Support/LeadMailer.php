<?php

declare(strict_types=1);

namespace App\Support;

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

final class LeadMailer
{
    /**
     * @param array{name: string, company: string, phone: string, email: string, task: string, source?: string} $lead
     */
    public function send(array $lead, string $clientIp): void
    {
        $host = (string) ($_ENV['MAIL_HOST'] ?? '');
        $username = (string) ($_ENV['MAIL_USERNAME'] ?? '');
        $password = (string) ($_ENV['MAIL_PASSWORD'] ?? '');
        $from = (string) ($_ENV['MAIL_FROM'] ?? $username);
        $to = (string) ($_ENV['MAIL_TO'] ?? 'info@insightsales.pro');
        $port = (int) ($_ENV['MAIL_PORT'] ?? 465);
        $encryption = strtolower((string) ($_ENV['MAIL_ENCRYPTION'] ?? 'ssl'));

        if ($host === '' || $username === '' || $password === '') {
            throw new \RuntimeException('Почтовый сервер не настроен.');
        }

        $mail = new PHPMailer(true);
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->Port = $port;
        $mail->SMTPSecure = $encryption === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;

        $mail->setFrom($from, 'ИНСАЙТПРО');
        $mail->addAddress($to);

        if ($lead['email'] !== '') {
            $mail->addReplyTo($lead['email'], $lead['name']);
        }

        $subjectName = $lead['name'] !== '' ? $lead['name'] : 'без имени';
        $source = (string) ($lead['source'] ?? 'home');
        $isExcursion = $source === 'excursion';
        $mail->Subject = $isExcursion
            ? 'Заявка на экскурсию — ' . $subjectName
            : 'Заявка с главной — ' . $subjectName;

        $lines = [
            $isExcursion
                ? 'Новая заявка на экскурсию insightsales.pro'
                : 'Новая заявка с главной страницы insightsales.pro',
            '',
            'Имя: ' . $lead['name'],
            'Компания: ' . ($lead['company'] !== '' ? $lead['company'] : '—'),
            'Телефон: ' . $lead['phone'],
            'Email: ' . ($lead['email'] !== '' ? $lead['email'] : '—'),
            'Задача:',
            $lead['task'] !== '' ? $lead['task'] : '—',
            '',
            'IP: ' . $clientIp,
            'Время (UTC): ' . gmdate('Y-m-d H:i:s'),
        ];
        $mail->Body = implode("\n", $lines);

        try {
            $mail->send();
        } catch (MailException $e) {
            throw new \RuntimeException('Не удалось отправить письмо: ' . $mail->ErrorInfo, 0, $e);
        }
    }
}