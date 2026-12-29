<?php
declare(strict_types=1);

// Render the real pages with a recording database substitute.
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.cards-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/config', '/includes'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create ' . $tmp . $dir); }
}
$files = [];
try {
    foreach (['index.php', 'catalog.php'] as $file) {
        copy($root . '/' . $file, $tmp . '/' . $file);
        $files[] = $file;
    }
    if (is_file($root . '/includes/product_card.php')) {
        copy($root . '/includes/product_card.php', $tmp . '/includes/product_card.php');
        $files[] = 'includes/product_card.php';
    }
    if (is_file($root . '/includes/product_queries.php')) {
        copy($root . '/includes/product_queries.php', $tmp . '/includes/product_queries.php');
        $files[] = 'includes/product_queries.php';
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class CardDatabase {
    public function query($sql) {
        return new class {
            public function fetchAll() { return $GLOBALS['testProducts']; }
        };
    }
}
$pdo = new CardDatabase();
STUB,
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
$testProducts = json_decode(base64_decode($argv[2]), true, 512, JSON_THROW_ON_ERROR);
require __DIR__ . '/' . $argv[1];
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file, $content);
        $files[] = $file;
    }
    $product = [
        'id' => 42, 'name' => 'Кольцо', 'short_description' => 'Описание',
        'image' => '/ring.png', 'price' => 12000,
    ];
    $cases = [
        'name' => [[$product], ['<h5>Кольцо</h5>'], []],
        'description' => [[$product], ['<p>Описание</p>'], []],
        'image' => [[$product], ['src="/ring.png"'], []],
        'fallback image' => [[array_replace($product, ['image' => ''])], ['src="/assets/images/products/placeholder.svg"'], []],
        'escaped name' => [[array_replace($product, ['name' => '<script>'])], ['&lt;script&gt;'], ['<script>']],
        'escaped description' => [[array_replace($product, ['short_description' => 'A & B'])], ['A &amp; B'], ['A & B']],
        'formatted price' => [[$product], ['12 000 ₽'], []],
        'product link' => [[$product], ['/product.php?id=42'], []],
        'empty list' => [[], [], ['/product.php?id=', 'card-img-top product-img']],
        'multiple products' => [[$product, array_replace($product, ['id' => 7, 'name' => 'Часы'])], ['/product.php?id=42', '/product.php?id=7', '<h5>Часы</h5>'], []],
    ];
    $count = 0;
    foreach (['index.php', 'catalog.php'] as $page) {
        foreach ($cases as $name => [$products, $required, $forbidden]) {
            $encoded = base64_encode(json_encode($products, JSON_THROW_ON_ERROR));
            $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php')
                . ' ' . escapeshellarg($page) . ' ' . escapeshellarg($encoded);
            $lines = [];
            exec($command, $lines, $status);
            $html = implode("\n", $lines);
            if ($status !== 0) { throw new RuntimeException("Render failed: $page / $name"); }
            foreach ($required as $text) {
                if (!str_contains($html, $text)) { throw new RuntimeException("Missing $text: $page / $name"); }
            }
            foreach ($forbidden as $text) {
                if (str_contains($html, $text)) { throw new RuntimeException("Unexpected $text: $page / $name"); }
            }
            $action = 'action="/cart.php"';
            $hasProducts = count($products) > 0;
            if (str_contains($html, $action) !== ($page === 'catalog.php' && $hasProducts)) {
                throw new RuntimeException("Cart action mismatch: $page / $name");
            }
            echo "PASS $page / $name\n";
            $count++;
        }
    }
    echo "$count checks passed\n";
} finally {
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
