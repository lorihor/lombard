<?php
declare(strict_types=1);

use Lombard\ProductData;

require_once __DIR__ . '/../src/ProductData.php';

// Each case exercises the same public interface used by both admin handlers.
$base = [
    'name' => 'Золотое кольцо',
    'short_description' => 'Кольцо',
    'description' => 'Подробное описание',
    'price' => '18500.50',
    'image' => '/assets/ring.png',
    'category' => 'Украшения',
    'quantity' => '3',
];

$cases = [
    'all fields retain SQL order' => [$base, [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 18500.50,
        '/assets/ring.png', 'Украшения', 3,
    ]],
    'price preserves fractional part' => [array_replace($base, ['price' => '12.75']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 12.75,
        '/assets/ring.png', 'Украшения', 3,
    ]],
    'zero price is preserved' => [array_replace($base, ['price' => '0']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 0.0,
        '/assets/ring.png', 'Украшения', 3,
    ]],
    'quantity is converted to integer' => [array_replace($base, ['quantity' => '12']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 18500.50,
        '/assets/ring.png', 'Украшения', 12,
    ]],
    'zero quantity is preserved' => [array_replace($base, ['quantity' => '0']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 18500.50,
        '/assets/ring.png', 'Украшения', 0,
    ]],
    'empty image remains empty' => [array_replace($base, ['image' => '']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 18500.50,
        '', 'Украшения', 3,
    ]],
    'text is preserved without trimming' => [array_replace($base, ['name' => '  Часы  ']), [
        '  Часы  ', 'Кольцо', 'Подробное описание', 18500.50,
        '/assets/ring.png', 'Украшения', 3,
    ]],
    'multiline description remains intact' => [array_replace($base, ['description' => "Строка 1\nСтрока 2"]), [
        'Золотое кольцо', 'Кольцо', "Строка 1\nСтрока 2", 18500.50,
        '/assets/ring.png', 'Украшения', 3,
    ]],
    'extra form fields do not enter SQL parameters' => [array_replace($base, ['id' => '99']), [
        'Золотое кольцо', 'Кольцо', 'Подробное описание', 18500.50,
        '/assets/ring.png', 'Украшения', 3,
    ]],
];

$failures = 0;
foreach ($cases as $name => [$form, $expected]) {
    try {
        $actual = ProductData::fromPost($form)->toSqlParameters();
        if ($actual !== $expected) {
            throw new RuntimeException('Unexpected SQL parameters: ' . var_export($actual, true));
        }
        echo "PASS: $name\n";
    } catch (Throwable $error) {
        $failures++;
        fwrite(STDERR, "FAIL: $name — " . $error->getMessage() . "\n");
    }
}
echo count($cases) . " tests, $failures failures\n";
exit($failures === 0 ? 0 : 1);
