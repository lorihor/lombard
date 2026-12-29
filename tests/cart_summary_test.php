<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/cart_summary.php';
$a = ['id'=>1,'price'=>100];
$b = ['id'=>2,'price'=>250];
$cases = [
    'empty' => [[], [], 0, []],
    'one' => [[$a], [1=>1], 100, [100]],
    'quantity' => [[$a], [1=>3], 300, [300]],
    'two products' => [[$a,$b], [1=>1,2=>1], 350, [100,250]],
    'mixed quantities' => [[$a,$b], [1=>2,2=>3], 950, [200,750]],
    'zero price' => [[['id'=>1,'price'=>0]], [1=>4], 0, [0]],
    'decimal price' => [[['id'=>1,'price'=>12.5]], [1=>2], 25.0, [25.0]],
    'order retained' => [[$b,$a], [1=>1,2=>2], 600, [500,100]],
];
foreach ($cases as $name=>[$products,$cart,$total,$sums]) {
    $result = buildCartSummary($products,$cart);
    if ($result['total'] !== $total || array_column($result['items'],'sum') !== $sums) {
        throw new RuntimeException("FAIL $name");
    }
    echo "PASS $name\n";
}
echo count($cases) . " tests passed\n";
