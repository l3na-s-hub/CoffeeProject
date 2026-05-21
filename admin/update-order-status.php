<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    die('Нет доступа');
}

$id = $_POST['id'];
$status = $_POST['status'];

$stmt = $pdo->prepare("
    UPDATE orders
    SET status = ?
    WHERE id = ?
");

$stmt->execute([$status, $id]);

header("Location: orders.php");
exit;