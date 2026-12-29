<?php
declare(strict_types=1);
// Characterize the actual add/edit forms using a database substitute.
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.form-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/admin', '/config', '/includes', '/src'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create fixture'); }
}
$files = [];
try {
    foreach (['admin/product_add.php', 'admin/product_edit.php', 'src/ProductData.php'] as $file) {
        copy($root . '/' . $file, $tmp . '/' . $file);
        $files[] = $file;
    }
    if (is_file($root . '/includes/product_form.php')) {
        copy($root . '/includes/product_form.php', $tmp . '/includes/product_form.php');
        $files[] = 'includes/product_form.php';
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class FormDatabase {
    public function prepare($sql) {
        return new class {
            public function execute($values) {}
            public function fetch() { return $GLOBALS['fixtureProduct']; }
        };
    }
}
$pdo = new FormDatabase();
STUB,
        'includes/auth.php' => '<?php function requireAdmin() {}',
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
$fixtureProduct = json_decode(base64_decode($argv[2]), true, 512, JSON_THROW_ON_ERROR);
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET = ['id' => 42];
require __DIR__ . '/admin/' . $argv[1];
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file, $content);
        $files[] = $file;
    }
    $product = [
        'id' => 42, 'name' => '<Кольцо>', 'short_description' => 'A & B',
        'description' => 'Описание', 'price' => '125.50', 'image' => '/ring.png',
        'category' => 'Украшения', 'quantity' => 3,
    ];
    $encoded = base64_encode(json_encode($product, JSON_THROW_ON_ERROR));
    $count = 0;
    foreach (['product_add.php', 'product_edit.php'] as $page) {
        $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php')
            . ' ' . escapeshellarg($page) . ' ' . escapeshellarg($encoded);
        $lines = [];
        exec($command, $lines, $status);
        $html = implode("\n", $lines);
        if ($status !== 0) { throw new RuntimeException("Render failed: $page"); }
        foreach (['name', 'short_description', 'description', 'price', 'image', 'category', 'quantity'] as $field) {
            if (!str_contains($html, 'name="' . $field . '"')) {
                throw new RuntimeException("Missing $field in $page");
            }
            $count++;
        }
        $expected = $page === 'product_edit.php' ? ['&lt;Кольцо&gt;', 'A &amp; B', '125.50', '/ring.png', 'Украшения'] : ['value="1"', 'placeholder="Название"'];
        foreach ($expected as $fragment) {
            if (!str_contains($html, $fragment)) { throw new RuntimeException("Missing $fragment in $page"); }
            $count++;
        }
        if (str_contains($html, '<Кольцо>')) { throw new RuntimeException('Unescaped product name'); }
    }
    echo "$count form checks passed\n";
} finally {
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
