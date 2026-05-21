<?php

require_once 'guard.php';
require_once '../db.php';

if (!isset($_GET['id'])) {
    die('ID не найден');
}

$id = $_GET['id'];

/* получаем товар */
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die('Товар не найден');
}

/* обновление */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $old_price = $_POST['old_price'];
    $image_url = $_POST['image_url'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $is_active = $_POST['is_active'];

    $stmt = $pdo->prepare("
        UPDATE products
        SET
            name = ?,
            price = ?,
            old_price = ?,
            image_url = ?,
            description = ?,
            category = ?,
            is_active = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $name,
        $price,
        $old_price ?: null,
        $image_url,
        $description,
        $category,
        $is_active,
        $id
    ]);

    header('Location: products.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать товар</title>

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

<h1>Редактировать товар</h1>

<form method="POST">

    <input type="text" name="name"
           value="<?= $product['name'] ?>" required>

    <input type="number" step="0.01" name="price"
           value="<?= $product['price'] ?>" required>

    <input type="number" step="0.01" name="old_price"
           value="<?= $product['old_price'] ?>">

    <input type="text" name="image_url"
           value="<?= $product['image_url'] ?>" required>

    <textarea name="description"><?= $product['description'] ?></textarea>

    <select name="category">
        <option value="featured" <?= $product['category']=='featured'?'selected':'' ?>>
            featured
        </option>

        <option value="more" <?= $product['category']=='more'?'selected':'' ?>>
            more
        </option>
    </select>

    <select name="is_active">

        <option value="1" <?= $product['is_active']==1?'selected':'' ?>>
            Активен
        </option>

        <option value="0" <?= $product['is_active']==0?'selected':'' ?>>
            Не активен
        </option>

    </select>

    <button type="submit">
        Сохранить
    </button>

</form>

</body>
</html>