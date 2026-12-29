<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/product_form.php';
function fields(array $product, bool $editing): string {
    ob_start();
    renderProductFields($product, $editing);
    return ob_get_clean();
}
$p = ['name'=>'<Часы>', 'short_description'=>'A & B', 'description'=>'<Описание>',
      'price'=>'42.50', 'image'=>'/a.png', 'category'=>'Часы', 'quantity'=>3];
$cases = [
    ['new name placeholder', fields([], false), 'placeholder="Название"'],
    ['default quantity', fields([], false), 'value="1"'],
    ['edit name escaped', fields($p, true), '&lt;Часы&gt;'],
    ['edit short description escaped', fields($p, true), 'A &amp; B'],
    ['edit description escaped', fields($p, true), '&lt;Описание&gt;'],
    ['edit price', fields($p, true), 'value="42.50"'],
    ['edit image', fields($p, true), 'value="/a.png"'],
    ['edit quantity', fields($p, true), 'value="3"'],
    ['category', fields($p, true), 'value="Часы"'],
];
foreach ($cases as [$name,$html,$fragment]) {
    if (!str_contains($html,$fragment)) { throw new RuntimeException("FAIL $name"); }
    echo "PASS $name\n";
}
echo count($cases) . " tests passed\n";
