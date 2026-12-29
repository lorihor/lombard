<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/registration_validation.php';
$base = ['Иванова','Анна','anna@example.com','123456','7'];
$cases = [
    ['valid', [], ''],
    ['captcha first', [0=>'',4=>''], 'Неверная CAPTCHA'],
    ['surname required', [0=>''], 'Заполните поля'],
    ['name required', [1=>''], 'Заполните поля'],
    ['email required', [2=>''], 'Заполните поля'],
    ['invalid email', [2=>'not-an-email'], 'Заполните поля'],
    ['short password', [3=>'12345'], 'Заполните поля'],
    ['long password', [3=>'1234567'], ''],
    ['wrong captcha', [4=>'8'], 'Неверная CAPTCHA'],
];
foreach ($cases as [$name,$changes,$expected]) {
    $args = array_replace($base,$changes);
    if (!str_contains(registrationValidationError(...$args),$expected)) {
        throw new RuntimeException("FAIL $name");
    }
    if ($expected === '' && registrationValidationError(...$args) !== '') {
        throw new RuntimeException("Unexpected error $name");
    }
    echo "PASS $name\n";
}
echo count($cases) . " tests passed\n";
