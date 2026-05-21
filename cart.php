<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'db.php';

$cart = $_SESSION['cart'] ?? [];

$products = [];
$total = 0;

$cart = $_SESSION['cart'] ?? [];

if (!empty($cart)) {

    $placeholders = implode(',', array_fill(0, count($cart), '?'));

    $stmt = $pdo->prepare("
        SELECT * FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute(array_keys($cart));

    $products = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Корзина</title>
    <link rel="stylesheet" href="assets/style/cart.css">
</head>
<body>
    <div class="cart">
        <div class="cart-info">
            <h1>Cart</h1>

            <?php foreach ($products as $product): ?>

            <?php
                $qty = $cart[$product['id']];
                $sum = $qty * $product['price'];
                $total += $sum;
            ?>


            <div class="cart-products">
                <div class="cart-product">
                    <p class="cart-product-name"><?= $product['name'] ?></p>
                    <p class="cart-product-price"><?= $qty ?> x <?= $product['price'] ?> = <?= $sum ?></p>
                    <a href="delete-from-cart.php?id=<?= $product['id'] ?>">
                    Delete
                    </a>
                </div>
            </div>

            <div class="total">
                <?php endforeach; ?>

                <h2>Total: <?= $total ?>$</h2>

                <a class="order" href="checkout.php">Оформить заказ</a>
                <a href="index.php" class="back-to-shop">
                    ← Вернуться к покупкам
                </a>
            </div>

         </div>
    </div>  
</body>
</html>