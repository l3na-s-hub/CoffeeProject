<?php

require_once 'guard.php';
require_once '../db.php';

$stmt = $pdo->query("
    SELECT * FROM products
    ORDER BY id DESC
");

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Товары</title>

    <style>

        body {
            font-family: Arial;
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        img {
            width: 80px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }

        .button {
            background: black;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
        }

    </style>

</head>
<body>

<div class="top">

    <h1>Товары</h1>

    <a class="button" href="add-product.php">
        Добавить товар
    </a>

</div>

<table>

    <tr>
        <th>ID</th>
        <th>Фото</th>
        <th>Название</th>
        <th>Цена</th>
        <th>Старая цена</th>
        <th>Категория</th>
        <th>Активен</th>
        <th>Действия</th>
    </tr>

    <?php foreach ($products as $product): ?>

        <tr>

            <td>
                <?= $product['id'] ?>
            </td>

            <td>
                <img src="../<?= $product['image_url'] ?>" alt="">
            </td>

            <td>
                <?= $product['name'] ?>
            </td>

            <td>
                $<?= $product['price'] ?>
            </td>

            <td>

                <?php if ($product['old_price']): ?>

                    $<?= $product['old_price'] ?>

                <?php else: ?>

                    —

                <?php endif; ?>

            </td>

            <td>
                <?= $product['category'] ?>
            </td>

            <td>

                <?php if ($product['is_active']): ?>

                    Да

                <?php else: ?>

                    Нет

                <?php endif; ?>

            </td>

            <td>

                <a href="edit-product.php?id=<?= $product['id'] ?>">
                    Изменить
                </a>

                |

                <a href="delete-product.php?id=<?= $product['id'] ?>">
                    Удалить
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>