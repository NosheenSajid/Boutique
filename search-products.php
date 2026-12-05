<?php

declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

$searchTerm = trim((string) ($_GET['q'] ?? ''));

header('Content-Type: application/json; charset=utf-8');

if ($searchTerm === '') {
    echo json_encode([]);
    exit;
}

$searchPattern = '%' . $searchTerm . '%';
$stmt = $pdo->prepare(
    'SELECT id, name, slug, main_image, price, sale_price
     FROM products
     WHERE status = 1
       AND (name LIKE :search_name OR slug LIKE :search_slug OR description LIKE :search_description)
     ORDER BY id ASC
     LIMIT 8'
);
$stmt->execute([
    'search_name' => $searchPattern,
    'search_slug' => $searchPattern,
    'search_description' => $searchPattern,
]);

$results = [];

foreach ($stmt->fetchAll() as $product) {
    $results[] = [
        'name' => (string) $product['name'],
        'url' => BASE_URL . 'product.php?id=' . (int) $product['id'],
        'image' => (string) $product['main_image'],
        'price' => (float) $product['price'],
        'sale_price' => $product['sale_price'] !== null
            ? (float) $product['sale_price']
            : null,
    ];
}

echo json_encode($results, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
