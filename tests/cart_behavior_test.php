<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.cart-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/config', '/includes'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create fixture'); }
}
$files = [];
try {
    copy($root . '/cart.php', $tmp . '/cart.php');
    $files[] = 'cart.php';
    if (is_file($root . '/includes/cart_summary.php')) {
        copy($root . '/includes/cart_summary.php', $tmp . '/includes/cart_summary.php');
        $files[] = 'includes/cart_summary.php';
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class CartDatabase {
    public function prepare($sql) {
        return new class implements IteratorAggregate {
            public array $ids = [];
            public function execute($ids) { $this->ids = $ids; }
            public function getIterator(): Traversable {
                $products = [
                    1 => ['id'=>1,'name'=>'Кольцо','price'=>100],
                    2 => ['id'=>2,'name'=>'Часы','price'=>250],
                ];
                return new ArrayIterator(array_values(array_intersect_key($products, array_flip($this->ids))));
            }
        };
    }
}
$pdo = new CartDatabase();
STUB,
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
session_save_path(__DIR__);
session_id('fixture');
session_start();
$input = json_decode(base64_decode($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$_SESSION = ['cart' => $input['cart']];
$_SERVER['REQUEST_METHOD'] = $input['method'];
$_POST = $input['post'];
ob_start();
register_shutdown_function(static function () {
    $html = ob_get_clean();
    echo json_encode(['html'=>$html,'session'=>$_SESSION], JSON_THROW_ON_ERROR);
});
require __DIR__ . '/cart.php';
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file, $content);
        $files[] = $file;
    }
    $cases = [
        ['add first', [], 'POST', ['action'=>'add','product_id'=>1], [1=>1], ''],
        ['add again', [1=>2], 'POST', ['action'=>'add','product_id'=>1], [1=>3], ''],
        ['add second', [1=>1], 'POST', ['action'=>'add','product_id'=>2], [1=>1,2=>1], ''],
        ['remove', [1=>2,2=>1], 'POST', ['action'=>'remove','product_id'=>1], [2=>1], ''],
        ['remove missing', [1=>2], 'POST', ['action'=>'remove','product_id'=>2], [1=>2], ''],
        ['clear', [1=>2,2=>1], 'POST', ['action'=>'clear'], [], ''],
        ['unknown action', [1=>2], 'POST', ['action'=>'other'], [1=>2], ''],
        ['empty display', [], 'GET', [], [], 'Корзина пуста'],
        ['single total', [1=>2], 'GET', [], [1=>2], 'Итого: 200'],
        ['combined total', [1=>2,2=>1], 'GET', [], [1=>2,2=>1], 'Итого: 450'],
    ];
    foreach ($cases as [$name,$cart,$method,$post,$expected,$fragment]) {
        $input = base64_encode(json_encode(compact('cart','method','post'), JSON_THROW_ON_ERROR));
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php') . ' ' . escapeshellarg($input);
        $lines = [];
        exec($cmd, $lines, $status);
        $result = json_decode(implode("\n",$lines), true, 512, JSON_THROW_ON_ERROR);
        if ($status !== 0 || $result['session']['cart'] != $expected || !str_contains($result['html'],$fragment)) {
            throw new RuntimeException("FAIL $name");
        }
        echo "PASS $name\n";
    }
    echo count($cases) . " tests passed\n";
} finally {
    if (is_file($tmp . '/sess_fixture')) { unlink($tmp . '/sess_fixture'); }
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
