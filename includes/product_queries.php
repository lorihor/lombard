<?php
/** Fetch the full product list in the order used by the catalog and admin. */
function fetchAllProducts($pdo): array
{
    return $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
}
