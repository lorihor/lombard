<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$tmp = __DIR__ . '/.registration-test-' . bin2hex(random_bytes(8));
$dirs = ['', '/config', '/includes'];
foreach ($dirs as $dir) {
    if (!mkdir($tmp . $dir)) { throw new RuntimeException('Cannot create fixture'); }
}
$files = [];
try {
    copy($root . '/register.php', $tmp . '/register.php');
    $files[] = 'register.php';
    foreach (['registration_validation.php', 'registration_rules.php'] as $name) {
        if (is_file($root . '/includes/' . $name)) {
            copy($root . '/includes/' . $name, $tmp . '/includes/' . $name);
            $files[] = 'includes/' . $name;
        }
    }
    $stubs = [
        'config/database.php' => <<<'STUB'
<?php
class RegistrationDatabase {
    public function prepare($sql) {
        return new class($sql) {
            public function __construct(private string $sql) {}
            public function execute($values) { $GLOBALS['queries'][] = [$this->sql,$values]; }
            public function fetch() { return $GLOBALS['duplicate'] ? ['id'=>1] : false; }
        };
    }
}
$pdo = new RegistrationDatabase();
STUB,
        'includes/header.php' => '',
        'includes/footer.php' => '',
        'run.php' => <<<'STUB'
<?php
session_save_path(__DIR__);
session_id('fixture');
$input = json_decode(base64_decode($argv[1]), true, 512, JSON_THROW_ON_ERROR);
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST = $input['form'];
$GLOBALS['duplicate'] = $input['duplicate'];
$GLOBALS['queries'] = [];
ob_start();
register_shutdown_function(static function () {
    $html = ob_get_clean();
    echo json_encode(['html'=>$html,'queries'=>$GLOBALS['queries']], JSON_THROW_ON_ERROR);
});
require __DIR__ . '/register.php';
STUB,
    ];
    foreach ($stubs as $file => $content) {
        file_put_contents($tmp . '/' . $file, $content);
        $files[] = $file;
    }
    $base = ['surname'=>'Иванова','name'=>'Анна','patronymic'=>'','email'=>'anna@example.com',
             'password'=>'secret123','captcha'=>'7'];
    $cases = [
        ['valid', [], false, '', 2],
        ['captcha first', ['captcha'=>'0','name'=>''], false, 'Неверная CAPTCHA', 0],
        ['missing name', ['name'=>''], false, 'Заполните поля', 0],
        ['missing surname', ['surname'=>''], false, 'Заполните поля', 0],
        ['invalid email', ['email'=>'invalid'], false, 'Заполните поля', 0],
        ['short password', ['password'=>'12345'], false, 'Заполните поля', 0],
        ['minimum password', ['password'=>'123456'], false, '', 2],
        ['duplicate email', [], true, 'Пользователь с таким email уже существует', 1],
        ['trim email', ['email'=>' anna@example.com '], false, '', 2],
        ['wrong captcha', ['captcha'=>''], false, 'Неверная CAPTCHA', 0],
    ];
    foreach ($cases as [$name,$changes,$duplicate,$error,$queryCount]) {
        $form = array_replace($base,$changes);
        $input = base64_encode(json_encode(compact('form','duplicate'), JSON_THROW_ON_ERROR));
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($tmp . '/run.php') . ' ' . escapeshellarg($input);
        $lines = [];
        exec($cmd,$lines,$status);
        $result = json_decode(implode("\n",$lines),true,512,JSON_THROW_ON_ERROR);
        if ($status !== 0 || count($result['queries']) !== $queryCount
            || ($error !== '' && !str_contains($result['html'],$error))) {
            throw new RuntimeException("FAIL $name");
        }
        if ($queryCount === 2) {
            $values = $result['queries'][1][1];
            if ($values[3] !== 'anna@example.com' || !password_verify($form['password'],$values[4])) {
                throw new RuntimeException("FAIL saved values $name");
            }
        }
        echo "PASS $name\n";
    }
    echo count($cases) . " tests passed\n";
} finally {
    if (is_file($tmp . '/sess_fixture')) { unlink($tmp . '/sess_fixture'); }
    foreach ($files as $file) { unlink($tmp . '/' . $file); }
    foreach (array_reverse($dirs) as $dir) { rmdir($tmp . $dir); }
}
