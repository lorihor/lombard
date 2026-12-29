<?php
const HOME_PRODUCT_LIMIT = 6;
require_once __DIR__.'/config/database.php';require_once __DIR__.'/includes/product_card.php';
$pageTitle='Главная — Ломбард';
require __DIR__.'/includes/header.php';
$stmt=$pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT " . HOME_PRODUCT_LIMIT);
$products=$stmt->fetchAll();
?>
<div class="hero p-5 rounded-4 mb-5">
<h1 class="display-5 fw-bold">Ломбард — деньги под залог и выгодные товары</h1>
<p class="lead">Оценка имущества, выдача денежных средств и каталог товаров, перешедших в собственность ломбарда.</p>
<a class="btn btn-warning btn-lg" href="/catalog.php">Перейти в каталог</a>
</div>
<h2 class="mb-4">Новые товары</h2>
<div class="row g-4">
<?php foreach ($products as $product): ?>
<?php renderProductCard($product, false); ?>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
