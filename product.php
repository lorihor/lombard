<?php
require_once __DIR__.'/config/database.php';
$id=(int)($_GET['id']??0);
$stmt=$pdo->prepare("SELECT * FROM products WHERE id=?"); $stmt->execute([$id]); $p=$stmt->fetch();
if(!$p){http_response_code(404);die('Товар не найден');}
$pageTitle=$p['name']; require __DIR__.'/includes/header.php';
?>
<div class="row g-4"><div class="col-md-6"><img class="img-fluid rounded shadow product-detail-img" src="<?= htmlspecialchars($p['image'] ?: '/assets/images/products/placeholder.svg') ?>"></div>
<div class="col-md-6"><span class="badge bg-secondary"><?= htmlspecialchars($p['category']) ?></span><h1 class="mt-2"><?= htmlspecialchars($p['name']) ?></h1>
<p><?= nl2br(htmlspecialchars($p['description'])) ?></p><div class="display-6 fw-bold"><?= number_format($p['price'],0,' ',' ') ?> ₽</div>
<form method="post" action="/cart.php" class="mt-4"><input type="hidden" name="product_id" value="<?= $p['id'] ?>"><input type="hidden" name="action" value="add"><button class="btn btn-warning btn-lg">Добавить в корзину</button></form>
</div></div>
<?php require __DIR__.'/includes/footer.php'; ?>
