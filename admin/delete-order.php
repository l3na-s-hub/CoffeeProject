<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    die('Нет доступа');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM orders
    WHERE id = ?
");

$stmt->execute([$id]);

header("Location: orders.php");
exit;