# Результат

Метод Decompose Conditional и Extract Function. Проверка CAPTCHA и полей вынесена в `registrationValidationError`. Обработчик обращается к БД после успешной проверки.

Выбор метода помогает видеть порядок проверок в одном месте. Тексты ошибок и приоритет CAPTCHA сохранены.

```sh
php tests/registration_behavior_test.php
php tests/registration_validation_test.php
```

До и после изменения прошли 10 проверок обработчика с подменой БД. Ещё 9 модульных тестов проверили функцию.
