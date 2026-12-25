<?php
require_once __DIR__.'/config/database.php';
$pageTitle='Каталог';
$products=$pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
require __DIR__.'/includes/header.php';
?>
<h1>Каталог товаров</h1><p class="text-muted">Товары, доступные для покупки.</p>
<div class="row g-4">
<?php foreach($products as $p): ?>
<div class="col-sm-6 col-lg-4"><div class="card h-100 shadow-sm">
<img src="<?= htmlspecialchars($p['image'] ?: '/assets/images/products/placeholder.svg') ?>" class="card-img-top product-img" alt="">
<div class="card-body d-flex flex-column"><h5><?= htmlspecialchars($p['name']) ?></h5><p><?= htmlspecialchars($p['short_description']) ?></p>
<div class="mt-auto"><div class="fs-5 fw-bold mb-2"><?= number_format($p['price'],0,' ',' ') ?> ₽</div>
<a href="/product.php?id=<?= $p['id'] ?>" class="btn btn-outline-dark">Карточка товара</a>
<form method="post" action="/cart.php" class="d-inline"><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="add"><button class="btn btn-warning">В корзину</button></form>
</div></div></div></div>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
