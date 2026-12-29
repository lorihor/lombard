<?php
/** Build the displayed cart items and total from fetched products. */
function buildCartSummary(iterable $products, array $cart): array
{
    $items = [];
    $total = 0;
    foreach ($products as $product) {
        $product['quantity'] = $cart[$product['id']];
        $product['sum'] = $product['price'] * $product['quantity'];
        $total += $product['sum'];
        $items[] = $product;
    }
    return ['items' => $items, 'total' => $total];
}
