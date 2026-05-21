<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    die('Нет доступа');
}

$stmt = $pdo->query("
    SELECT orders.*, users.name AS user_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");

$orders = $stmt->fetchAll();

?>

<h1>Заказы</h1>

<?php if (empty($orders)): ?>

    <p>Заказов пока нет</p>

<?php endif; ?>

<?php foreach ($orders as $order): ?>

    <div style="border:1px solid #ccc; padding:20px; margin-bottom:20px;">

        <p><strong>ID заказа:</strong> <?= $order['id'] ?></p>

        <p><strong>Пользователь:</strong> <?= $order['user_name'] ?></p>

        <p><strong>Сумма:</strong> $<?= $order['total_price'] ?></p>

        <p><strong>Статус:</strong> <?= $order['status'] ?></p>

        <p><strong>Дата:</strong> <?= $order['created_at'] ?></p>

	<a href="delete-order.php?id=<?= $order['id'] ?>">
         Удалить заказ
         </a>

    </div>

<?php endforeach; ?>