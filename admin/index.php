<?php require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/auth.php';requireAdmin();$pageTitle='Админка';require __DIR__.'/../includes/header.php';?>
<h1>Админ-панель</h1><p>Управление каталогом товаров.</p><a class="btn btn-warning" href="/admin/products.php">Открыть товары</a>
<?php require __DIR__.'/../includes/footer.php'; ?>