<?php
if (session_status() === PHP_SESSION_NONE) session_start();
function requireLogin(): void {
    if (empty($_SESSION['user'])) { header('Location: /login.php'); exit; }
}
function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); die('Доступ запрещён.'); }
}
