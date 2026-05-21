<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

if (!isset($_SESSION['user'])) {
    die('Войдите в аккаунт');
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    die('Корзина пустая');
}

$total = 0;

$ids = array_keys($cart);

$placeholders = implode(',', array_fill(0, count($ids), '?'));

$stmt = $pdo->prepare("
    SELECT * FROM products
    WHERE id IN ($placeholders)
");

$stmt->execute($ids);

$products = $stmt->fetchAll();

foreach ($products as $product) {

    $qty = $cart[$product['id']];

    $total += $product['price'] * $qty;
}

$stmt = $pdo->prepare("
    INSERT INTO orders (user_id, total_price, status)
    VALUES (?, ?, ?)
");

$stmt->execute([
    $_SESSION['user']['id'],
    $total,
    'new'
]);

$_SESSION['cart'] = [];

header("Location: cart.php");
exit;