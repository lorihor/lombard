<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/product_queries.php';
class ProductQueryFixture {
    public array $queries = [];
    public int $fetches = 0;
    public function __construct(private array $rows) {}
    public function query(string $sql): object {
        $this->queries[] = $sql;
        return new class($this->rows, $this) {
            public function __construct(private array $rows, private ProductQueryFixture $owner) {}
            public function fetchAll(): array { $this->owner->fetches++; return $this->rows; }
        };
    }
}
$cases = [
    'empty' => [],
    'one' => [['id'=>1,'name'=>'Кольцо']],
    'two' => [['id'=>2],['id'=>1]],
    'zero price' => [['id'=>3,'price'=>'0.00']],
    'unicode' => [['id'=>4,'name'=>'Часы']],
    'nullable image' => [['id'=>5,'image'=>null]],
    'three rows' => [['id'=>9],['id'=>4],['id'=>1]],
    'extra fields retained' => [['id'=>8,'category'=>'Фото','quantity'=>0]],
];
foreach ($cases as $name=>$rows) {
    $db = new ProductQueryFixture($rows);
    if (fetchAllProducts($db) !== $rows || $db->queries !== ['SELECT * FROM products ORDER BY id DESC'] || $db->fetches !== 1) {
        throw new RuntimeException("FAIL $name");
    }
    echo "PASS $name\n";
}
echo count($cases) . " tests passed\n";
