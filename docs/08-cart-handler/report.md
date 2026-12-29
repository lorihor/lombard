# Результат

Метод Extract Function. Расчёт позиций и суммы вынесен в `buildCartSummary` в `includes/cart_summary.php`. Обработчик по-прежнему управляет сессией, запросом и выводом.

Функцию расчёта можно проверить отдельно от HTTP.

```sh
php tests/cart_summary_test.php
php tests/cart_behavior_test.php
```

Прошли 8 модульных тестов и 10 проверок обработчика с подменой БД.
