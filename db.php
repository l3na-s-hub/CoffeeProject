<?php

$host = '127.0.0.1';
$port = '3308';

$dbname = 'l3nashubg2';
$user = 'l3nashubg2';
$pass = '03Udamut';

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
;

} catch (PDOException $e) {

    die("Ошибка подключения к БД: " . $e->getMessage());

}