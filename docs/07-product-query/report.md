# Результат

Метод Extract Function. Запрос вынесен в `fetchAllProducts` в `includes/product_queries.php`. Каталог и административный список используют общую выборку.

Порядок товаров и состав SQL сохранены.

```sh
php tests/product_queries_test.php
php tests/product_cards_test.php
```

Прошли 8 проверок функции и 20 проверок страниц с подменой БД.
