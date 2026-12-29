<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.login-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/config', '/includes'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create fixture'); }
}
$files = [];
try {
    copy($root . '/login.php', $tmp . '/login.php');
    $files[] = 'login.php';
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class LoginDatabase {
    public function prepare($sql) {
        return new class {
            private string $email = '';
            public function execute($values) {
                $this->email = $values[0];
                $GLOBALS['queries'][] = $values;
            }
            public function fetch() {
                return $this->email === 'anna@example.com'
                    ? ['id'=>7,'email'=>$this->email,'password'=>$GLOBALS['hash'],'role'=>'user']
                    : false;
            }
        };
    }
}
$pdo = new LoginDatabase();
STUB,
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
session_save_path(__DIR__);
session_id('fixture');
$input = json_decode(base64_decode($argv[1]),true,512,JSON_THROW_ON_ERROR);
$_SERVER['REQUEST_METHOD'] = $input['method'];
$_POST = $input['form'];
$_GET = [];
$GLOBALS['hash'] = $input['hash'];
$GLOBALS['queries'] = [];
ob_start();
register_shutdown_function(static function () {
    $html = ob_get_clean();
    echo json_encode(['html'=>$html,'session'=>$_SESSION,'queries'=>$GLOBALS['queries']],JSON_THROW_ON_ERROR);
});
require __DIR__ . '/login.php';
STUB,
    ];
    foreach ($stubs as $file=>$content) {
        file_put_contents($tmp . '/' . $file,$content);
        $files[] = $file;
    }
    $hash = password_hash('correct123',PASSWORD_DEFAULT);
    $cases = [
        ['get','GET',[],false,0],
        ['valid','POST',['email'=>'anna@example.com','password'=>'correct123'],true,1],
        ['trim email','POST',['email'=>' anna@example.com ','password'=>'correct123'],true,1],
        ['wrong password','POST',['email'=>'anna@example.com','password'=>'wrong'],false,1],
        ['unknown user','POST',['email'=>'other@example.com','password'=>'correct123'],false,1],
        ['empty fields','POST',[],false,1],
        ['missing password','POST',['email'=>'anna@example.com'],false,1],
        ['missing email','POST',['password'=>'correct123'],false,1],
    ];
    foreach ($cases as [$name,$method,$form,$success,$queryCount]) {
        $input = base64_encode(json_encode(compact('method','form','hash'),JSON_THROW_ON_ERROR));
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php') . ' ' . escapeshellarg($input);
        $lines = [];
        exec($cmd,$lines,$status);
        $result = json_decode(implode("\n",$lines),true,512,JSON_THROW_ON_ERROR);
        $loggedIn = isset($result['session']['user']['id']);
        // Clear the fixture session between independent login attempts.
        if (is_file($tmp . '/sess_fixture')) { unlink($tmp . '/sess_fixture'); }
        if ($status !== 0 || $loggedIn !== $success || count($result['queries']) !== $queryCount
            || ($method === 'POST' && !$success && !str_contains($result['html'],'Неверный email или пароль'))) {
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
