<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.rating-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/config', '/includes'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create fixture'); }
}
$files = [];
try {
    copy($root . '/reviews.php', $tmp . '/reviews.php');
    $files[] = 'reviews.php';
    foreach (['review_rules.php'] as $name) {
        if (is_file($root . '/includes/' . $name)) {
            copy($root . '/includes/' . $name, $tmp . '/includes/' . $name);
            $files[] = 'includes/' . $name;
        }
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class ReviewDatabase {
    public function prepare($sql) {
        return new class {
            public function execute($values) { $GLOBALS['saved'] = $values; }
        };
    }
    public function query($sql) {
        return new class { public function fetchAll() { return []; } };
    }
}
$pdo = new ReviewDatabase();
STUB,
        'includes/auth.php' => '<?php function requireLogin() {}',
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
$input = json_decode(base64_decode($argv[1]),true,512,JSON_THROW_ON_ERROR);
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = ['product_id'=>42,'rating'=>$input,'text'=>' Отзыв '];
$_SESSION = ['user'=>['id'=>7]];
$GLOBALS['saved'] = null;
ob_start();
require __DIR__ . '/reviews.php';
ob_end_clean();
echo json_encode($GLOBALS['saved'],JSON_THROW_ON_ERROR);
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file,$content);
        $files[] = $file;
    }
    $cases = [['-10',1],['0',1],['1',1],['2',2],['3',3],['4',4],['5',5],['6',5],['99',5],['abc',1]];
    foreach ($cases as [$input,$expected]) {
        $encoded = base64_encode(json_encode($input,JSON_THROW_ON_ERROR));
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php') . ' ' . escapeshellarg($encoded);
        $lines = [];
        exec($cmd,$lines,$status);
        $values = json_decode(implode("\n",$lines),true,512,JSON_THROW_ON_ERROR);
        if ($status !== 0 || $values !== [42,7,$expected,'Отзыв']) {
            throw new RuntimeException("FAIL rating $input");
        }
        echo "PASS rating $input\n";
    }
    echo count($cases) . " tests passed\n";
} finally {
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
