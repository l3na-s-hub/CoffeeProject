<?php

require_once 'guard.php';
require_once '../db.php';

if (!isset($_GET['id'])) {
    die('ID не найден');
}

$id = $_GET['id'];

$stmt = $pdo->prepare("
    DELETE FROM users
    WHERE id = ?
");

$stmt->execute([$id]);

header('Location: users.php');
exit();