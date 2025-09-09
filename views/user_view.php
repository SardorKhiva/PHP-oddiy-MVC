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
        <?php foreach ($users as $user): ?>
            <li>
                <?= $user['id'] ?> - <?= htmlspecialchars($user['name']) ?>
                (<?= htmlspecialchars($user['email']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>