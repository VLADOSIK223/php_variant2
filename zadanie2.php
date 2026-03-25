<?php
function filterByPriceRange(array $products, float $min, float $max): array {
    $filtered = [];
    foreach ($products as $product) {
        if ($product['price'] >= $min && $product['price'] <= $max) {
            $filtered[] = $product;
        }
    }
    return $filtered;
}


$products = [
    ['title' => 'Телефон', 'price' => 50000],
    ['title' => 'Чехол', 'price' => 1500],
    ['title' => 'Зарядка', 'price' => 3000],
];

echo "Результат задачи №2 (товары от 2000 до 40000):\n";
print_r(filterByPriceRange($products, 2000, 40000));
