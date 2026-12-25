<?php
require_once __DIR__.'/config/database.php';require_once __DIR__.'/includes/product_card.php';
$pageTitle='Каталог';
$products=$pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
require __DIR__.'/includes/header.php';
?>
<h1>Каталог товаров</h1><p class="text-muted">Товары, доступные для покупки.</p>
<div class="row g-4">
<?php foreach ($products as $product): ?>
<?php renderProductCard($product, true); ?>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
