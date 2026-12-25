<?php
/** Render the shared product card, retaining each page's actions and layout. */
function renderProductCard(array $product, bool $isCatalog): void
{
    ?>
    <div class="<?= $isCatalog ? 'col-sm-6' : 'col-md-6' ?> col-lg-4">
      <div class="card h-100 shadow-sm">
        <img src="<?= htmlspecialchars($product['image'] ?: '/assets/images/products/placeholder.svg') ?>" class="card-img-top product-img" alt="">
        <div class="card-body<?= $isCatalog ? ' d-flex flex-column' : '' ?>">
          <h5><?= htmlspecialchars($product['name']) ?></h5>
          <p><?= htmlspecialchars($product['short_description']) ?></p>
          <?php if ($isCatalog): ?>
            <div class="mt-auto">
              <div class="fs-5 fw-bold mb-2"><?= number_format($product['price'], 0, ' ', ' ') ?> ₽</div>
              <a href="/product.php?id=<?= $product['id'] ?>" class="btn btn-outline-dark">Карточка товара</a>
              <form method="post" action="/cart.php" class="d-inline">
                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                <input type="hidden" name="action" value="add">
                <button class="btn btn-warning">В корзину</button>
              </form>
            </div>
          <?php else: ?>
            <strong><?= number_format($product['price'], 0, ' ', ' ') ?> ₽</strong>
            <a class="btn btn-dark w-100 mt-3" href="/product.php?id=<?= $product['id'] ?>">Подробнее</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php
}
