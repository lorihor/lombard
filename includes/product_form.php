<?php
function renderProductFields(array $product = [], bool $isEditing = false): void
{
    $value = static fn(string $field): string => htmlspecialchars((string) ($product[$field] ?? ''), ENT_QUOTES, 'UTF-8');
    $attribute = static fn(string $field): string => $isEditing ? ' value="' . $value($field) . '"' : '';
    ?>
    <input class="form-control mb-3" name="name"<?= $attribute('name') ?><?= $isEditing ? '' : ' placeholder="Название"' ?> required>
    <input class="form-control mb-3" name="short_description"<?= $attribute('short_description') ?><?= $isEditing ? '' : ' placeholder="Краткое описание"' ?> required>
    <textarea class="form-control mb-3" name="description"<?= $isEditing ? '' : ' placeholder="Подробное описание"' ?> required><?= $isEditing ? $value('description') : '' ?></textarea>
    <input class="form-control mb-3" name="price" type="number" step="0.01"<?= $attribute('price') ?><?= $isEditing ? '' : ' placeholder="Цена"' ?> required>
    <input class="form-control mb-3" name="image"<?= $attribute('image') ?><?= $isEditing ? '' : ' placeholder="Путь к картинке, например /assets/images/products/placeholder.svg"' ?>>
    <input class="form-control mb-3" name="category"<?= $attribute('category') ?><?= $isEditing ? '' : ' placeholder="Категория"' ?> required>
    <input class="form-control mb-3" name="quantity" type="number" min="0"<?= $isEditing ? $attribute('quantity') : ' value="1" placeholder="Количество"' ?>>
    <?php
}
