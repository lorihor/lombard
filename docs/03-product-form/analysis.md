# 03. Повторяющийся код формы товара

## Цитата плохого кода

В `admin/product_add.php` форма содержит поля:

```php
<input class="form-control mb-3" name="name" placeholder="Название" required>
<textarea class="form-control mb-3" name="description" placeholder="Подробное описание" required></textarea>
```

В `admin/product_edit.php` те же поля записаны повторно, с текущими значениями товара:

```php
<input class="form-control mb-3" name="name" value="<?=htmlspecialchars($p['name'])?>" required>
<textarea class="form-control mb-3" name="description" required><?=htmlspecialchars($p['description'])?></textarea>
```

## Описание

«Повторяющийся код» (Duplicated Code). Разметка семи полей формы товара повторяется в добавлении и редактировании.

## Почему это плохо

При изменении поля или его оформления нужно менять обе формы. Можно забыть одну из них, и формы начнут различаться случайно.

## Возможная причина

Формы создавались отдельно. При добавлении редактирования разметка могла быть скопирована из формы добавления.
