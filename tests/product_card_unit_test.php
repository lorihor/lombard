<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/product_card.php';

function cardHtml(array $product, bool $isCatalog): string
{
    ob_start();
    renderProductCard($product, $isCatalog);
    return ob_get_clean();
}

$base = [
    'id' => 42, 'name' => 'Кольцо', 'short_description' => 'Описание',
    'image' => '/ring.png', 'price' => 12000,
];
$cases = [
    'name is rendered' => [$base, false, '<h5>Кольцо</h5>', true],
    'description is rendered' => [$base, true, '<p>Описание</p>', true],
    'image is rendered' => [$base, false, 'src="/ring.png"', true],
    'empty image uses fallback' => [array_replace($base, ['image' => '']), true, 'placeholder.svg', true],
    'name is escaped' => [array_replace($base, ['name' => '<b>']), false, '&lt;b&gt;', true],
    'description is escaped' => [array_replace($base, ['short_description' => 'A & B']), true, 'A &amp; B', true],
    'price is formatted' => [$base, true, '12 000 ₽', true],
    'link uses product id' => [$base, false, '/product.php?id=42', true],
    'catalog has cart form' => [$base, true, 'action="/cart.php"', true],
    'home has no cart form' => [$base, false, 'action="/cart.php"', false],
];
$failed = 0;
foreach ($cases as $name => [$product, $variant, $fragment, $expected]) {
    $found = str_contains(cardHtml($product, $variant), $fragment);
    if ($found !== $expected) {
        fwrite(STDERR, "FAIL $name\n");
        $failed++;
    } else {
        echo "PASS $name\n";
    }
}
echo count($cases) . " tests, $failed failures\n";
exit($failed === 0 ? 0 : 1);
