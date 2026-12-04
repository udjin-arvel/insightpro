<?php

declare(strict_types=1);

namespace App\Support;

final class LeadFormValidator
{
    /**
     * @param array<string, mixed> $data
     * @return array<string, string>
     */
    public static function validate(array $data): array
    {
        $errors = [];

        $website = trim((string) ($data['website'] ?? ''));
        if ($website !== '') {
            $errors['spam'] = 'Обнаружена автоматическая отправка.';

            return $errors;
        }

        $name = trim((string) ($data['name'] ?? ''));
        if (mb_strlen($name) < 2) {
            $errors['name'] = 'Укажите ваше имя (минимум 2 символа).';
        }

        $phone = (string) ($data['phone'] ?? '');
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) < 10 || strlen($digits) > 15) {
            $errors['phone'] = 'Укажите корректный номер телефона.';
        }

        $email = trim((string) ($data['email'] ?? ''));
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Укажите корректный адрес электронной почты.';
        }

        $consent = $data['consent'] ?? false;
        if ($consent !== true && $consent !== 'true' && $consent !== '1' && $consent !== 1) {
            $errors['consent'] = 'Необходимо согласие на обработку персональных данных.';
        }

        return $errors;
    }
}