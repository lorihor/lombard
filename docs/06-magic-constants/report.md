# Результат

Метод Replace Magic Number with Symbolic Constant. Для CAPTCHA и длины пароля введены именованные значения в `includes/registration_validation.php`. Границы рейтинга находятся в `includes/review_rules.php`. Лимит главной страницы назван `HOME_PRODUCT_LIMIT`.

Сообщение о длине пароля и подсказка формы используют тот же лимит. Варианты рейтинга строятся по его границам.

```sh
php tests/registration_validation_test.php
php tests/registration_behavior_test.php
php tests/review_rating_test.php
php tests/product_cards_test.php
```

Проверки регистрации, границ рейтинга и страниц прошли на PHP 8.2 с подменой БД там, где она нужна.
