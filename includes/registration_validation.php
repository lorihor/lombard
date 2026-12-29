<?php
function registrationValidationError(
    string $surname, string $name, string $email, string $password, mixed $captcha
): string {
    if ($captcha !== '7') {
        return 'Неверная CAPTCHA. Решите пример: 3 + 4 = ?';
    }
    if (!$surname || !$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        return 'Заполните поля корректно. Пароль — минимум 6 символов.';
    }
    return '';
}
