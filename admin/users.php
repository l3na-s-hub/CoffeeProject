<?php

require_once 'guard.php';
require_once '../db.php';

$stmt = $pdo->query("
    SELECT * FROM users
    ORDER BY id DESC
");

$users = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Пользователи</title>

    <style>
        body {
            font-family: Arial;
            padding: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        .button {
            background: black;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
        }
    </style>

</head>
<body>

<h1>Пользователи</h1>

<table>

    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Email</th>
        <th>Роль</th>
        <th>Действия</th>
    </tr>

    <?php foreach ($users as $user): ?>

        <tr>

            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>

            <td>
                <?= $user['is_admin'] ? 'Админ' : 'Пользователь' ?>
            </td>

            <td>

                <a href="edit-user.php?id=<?= $user['id'] ?>">
                    Изменить
                </a>

                |

                <a href="delete-user.php?id=<?= $user['id'] ?>">
                    Удалить
                </a>

            </td>

        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>