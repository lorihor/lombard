<?php
require_once __DIR__.'/config/database.php';
$pageTitle='Главная — Ломбард';
require __DIR__.'/includes/header.php';
$stmt=$pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 6");
$products=$stmt->fetchAll();
?>
<div class="hero p-5 rounded-4 mb-5">
<h1 class="display-5 fw-bold">Ломбард — деньги под залог и выгодные товары</h1>
<p class="lead">Оценка имущества, выдача денежных средств и каталог товаров, перешедших в собственность ломбарда.</p>
<a class="btn btn-warning btn-lg" href="/catalog.php">Перейти в каталог</a>
</div>
<h2 class="mb-4">Новые товары</h2>
<div class="row g-4">
<?php foreach($products as $p): ?>
<div class="col-md-6 col-lg-4"><div class="card h-100 shadow-sm">
<img src="<?= htmlspecialchars($p['image'] ?: '/assets/images/products/placeholder.svg') ?>" class="card-img-top product-img" alt="">
<div class="card-body"><h5><?= htmlspecialchars($p['name']) ?></h5><p><?= htmlspecialchars($p['short_description']) ?></p>
<strong><?= number_format($p['price'],0,' ',' ') ?> ₽</strong>
<a class="btn btn-dark w-100 mt-3" href="/product.php?id=<?= $p['id'] ?>">Подробнее</a></div></div></div>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
