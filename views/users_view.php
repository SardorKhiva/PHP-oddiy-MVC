<?php
// === Foydalanuvchilar ro'yhatini ko'rsatilishi ===
// bu yerga kontroller $users o'zgaruvchisini yuboradi 
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foydalanuvchilar ro'yhati</title>
</head>

<body>
    <h1> Foydalanuvchilar </h1>
    <ul>
        <!-- user larni birma-bir tanlab olib chiqarish -->
        <?php foreach ($users as $user): ?>
            <li>
                <?= $user['id'] ?> - <?= htmlspecialchars($user['name']) ?>
                (<?= htmlspecialchars($user['email']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>

    <!-- Qo'shish formasiga havola  -->
    <a href="?action=add">Foydalanuvchi qo'shish</a>

</body>

</html>