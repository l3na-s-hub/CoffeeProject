<?php

require_once 'guard.php';
require_once '../db.php';

if (!isset($_GET['id'])) {
    die('ID не найден');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM products
    WHERE id = ?
");

$stmt->execute([$id]);

header('Location: products.php');
exit();