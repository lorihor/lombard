<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Ломбард') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand fw-bold" href="/">ЛОМБАРД</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="/catalog.php">Каталог</a></li>
<li class="nav-item"><a class="nav-link" href="/cart.php">Корзина</a></li>
<?php if (!empty($_SESSION['user'])): ?>
<li class="nav-item"><a class="nav-link" href="/reviews.php">Отзывы</a></li>
<?php if ($_SESSION['user']['role'] === 'admin'): ?>
<li class="nav-item"><a class="nav-link" href="/admin/">Админка</a></li>
<?php endif; ?>
<li class="nav-item"><a class="nav-link" href="/logout.php">Выйти</a></li>
<?php else: ?>
<li class="nav-item"><a class="nav-link" href="/login.php">Войти</a></li>
<li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2" href="/register.php">Регистрация</a></li>
<?php endif; ?>
</ul>
</div></div></nav>
<main class="container py-4">
