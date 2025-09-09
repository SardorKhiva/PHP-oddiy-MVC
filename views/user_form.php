<?php
// === Foydalanuvchi qo'shish formasi ko'rinishi ===
?>

<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foydalanuvchi kiritish</title>
</head>

<body>
    <h1> Foydalanuvchini saytga kiritish </h1>
    <!-- POST metodi orqali forma yuborish -->
    <form action="?action=save" method="post">
        <label for="name">Ismi:
            <input type="text" name="name" id="name" required>
        </label><br><br>
        <label for="email">Email:
            <input type="email" name="email" id="email" required>
        </label><br><br>
        <button type="submit">Saqlash</button>
    </form>

    <!-- Qaytish havolasi -->
    <a href="index.php">Ro'yhatga qaytish</a>
</body>

</html>