<?php
const REGISTRATION_CAPTCHA_ANSWER = '7';
const MIN_PASSWORD_LENGTH = 6;

function registrationValidationError(
    string $surname, string $name, string $email, string $password, mixed $captcha
): string {
    if ($captcha !== REGISTRATION_CAPTCHA_ANSWER) {
        return 'Неверная CAPTCHA. Решите пример: 3 + 4 = ?';
    }
    if (!$surname || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < MIN_PASSWORD_LENGTH) {
        return sprintf('Заполните поля корректно. Пароль — минимум %d символов.', MIN_PASSWORD_LENGTH);
    }
    return '';
}
