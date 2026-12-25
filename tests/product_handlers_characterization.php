<?php
declare(strict_types=1);

// Run the real admin handlers against a recording PDO substitute in an isolated
// directory. No database or authenticated browser session is required.
$root = dirname(__DIR__);
$tmp = __DIR__ . DIRECTORY_SEPARATOR . '.lombard-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/admin', '/config', '/includes', '/src'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) {
        throw new RuntimeException('Cannot create test directory: ' . $tmp . $dir);
    }
}
$files = [];
try {
    foreach (['admin/product_add.php', 'admin/product_edit.php'] as $file) {
        copy($root . '/' . $file, $tmp . '/' . $file);
        $files[] = $file;
    }
    if (is_file($root . '/src/ProductData.php')) {
        copy($root . '/src/ProductData.php', $tmp . '/src/ProductData.php');
        $files[] = 'src/ProductData.php';
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class RecordingDatabase {
    public function prepare($sql) { return new RecordingStatement($sql); }
}
class RecordingStatement {
    public function __construct(private string $sql) {}
    public function execute($values) {
        if (str_starts_with($this->sql, 'INSERT') || str_starts_with($this->sql, 'UPDATE')) {
            echo json_encode(['sql' => $this->sql, 'values' => $values], JSON_THROW_ON_ERROR);
        }
    }
    public function fetch() { return ['id' => 42]; }
}
$pdo = new RecordingDatabase();
STUB,
        'includes/auth.php' => '<?php function requireAdmin() {}',
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_GET = ['id' => 42];
$_POST = json_decode(base64_decode($argv[2]), true, 512, JSON_THROW_ON_ERROR);
ob_start();
require __DIR__ . '/admin/' . $argv[1];
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file, $content);
        $files[] = $file;
    }
    $base = [
        'name' => 'Кольцо', 'short_description' => 'Кратко',
        'description' => 'Описание', 'price' => '125.75',
        'image' => '/ring.png', 'category' => 'Украшения', 'quantity' => '3',
    ];
    $cases = [
        'standard' => [$base, ['Кольцо', 'Кратко', 'Описание', 125.75, '/ring.png', 'Украшения', 3]],
        'zero price' => [array_replace($base, ['price' => '0']), ['Кольцо', 'Кратко', 'Описание', 0, '/ring.png', 'Украшения', 3]],
        'decimal price' => [array_replace($base, ['price' => '0.99']), ['Кольцо', 'Кратко', 'Описание', 0.99, '/ring.png', 'Украшения', 3]],
        'zero quantity' => [array_replace($base, ['quantity' => '0']), ['Кольцо', 'Кратко', 'Описание', 125.75, '/ring.png', 'Украшения', 0]],
        'empty image' => [array_replace($base, ['image' => '']), ['Кольцо', 'Кратко', 'Описание', 125.75, '', 'Украшения', 3]],
        'unicode' => [array_replace($base, ['name' => 'Часы ⌚']), ['Часы ⌚', 'Кратко', 'Описание', 125.75, '/ring.png', 'Украшения', 3]],
        'whitespace' => [array_replace($base, ['name' => '  Кольцо  ']), ['  Кольцо  ', 'Кратко', 'Описание', 125.75, '/ring.png', 'Украшения', 3]],
        'multiline' => [array_replace($base, ['description' => "Строка 1\nСтрока 2"]), ['Кольцо', 'Кратко', "Строка 1\nСтрока 2", 125.75, '/ring.png', 'Украшения', 3]],
        'extra field' => [array_replace($base, ['role' => 'admin']), ['Кольцо', 'Кратко', 'Описание', 125.75, '/ring.png', 'Украшения', 3]],
    ];
    $count = 0;
    foreach (['product_add.php' => 'INSERT', 'product_edit.php' => 'UPDATE'] as $handler => $verb) {
        foreach ($cases as $name => [$form, $expected]) {
            if ($verb === 'UPDATE') { $expected[] = 42; }
            $encoded = base64_encode(json_encode($form, JSON_THROW_ON_ERROR));
            $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php')
                . ' ' . escapeshellarg($handler) . ' ' . escapeshellarg($encoded);
            $lines = [];
            exec($command, $lines, $status);
            $result = json_decode(implode("\n", $lines), true);
            if ($status !== 0 || !is_array($result) || !str_starts_with($result['sql'], $verb)
                || $result['values'] != $expected) {
                throw new RuntimeException("FAIL $handler / $name: " . implode("\n", $lines));
            }
            echo "PASS $handler / $name\n";
            $count++;
        }
    }
    echo "$count tests passed\n";
} finally {
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
