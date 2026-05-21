<?php

require_once 'guard.php';
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $image_url = $_POST['image_url'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $is_active = $_POST['is_active'];

    $stmt = $pdo->prepare("
        INSERT INTO products
        (
            name,
            price,
            old_price,
            image_url,
            description,
            category,
            is_active
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");

    $stmt->execute([
        $name,
        $price,
        $old_price ?: null,
        $image_url,
        $description,
        $category,
        $is_active
    ]);

    header('Location: products.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить товар</title>

    <style>

        body {
            font-family: Arial;
            padding: 40px;
        }

        form {
            width: 400px;
        }

        input,
        textarea,
        select {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
        }

        button {
            background: black;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
        }

    </style>

</head>
<body>

<h1>Добавить товар</h1>

<form method="POST">

    <input
        type="text"
        name="name"
        placeholder="Название"
        required
    >

    <input
        type="number"
        step="0.01"
        name="price"
        placeholder="Цена"
        required
    >

    <input
        type="number"
        step="0.01"
        name="old_price"
        placeholder="Старая цена"
    >

    <input
        type="text"
        name="image_url"
        placeholder="Путь к изображению"
        required
    >

    <textarea
        name="description"
        placeholder="Описание"
    ></textarea>

    <select name="category">

        <option value="featured">
            featured
        </option>

        <option value="more">
            more
        </option>

    </select>

    <select name="is_active">

        <option value="1">
            Активен
        </option>

        <option value="0">
            Не активен
        </option>

    </select>

    <button type="submit">
        Добавить товар
    </button>

</form>

</body>
</html>