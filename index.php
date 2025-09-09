<?php
// === Web dasturga kirish nuqtasi (Front Controller) ===

// Controller ni ulash
require_once __DIR__ . '/controllers/UserController.php';

// Controller obyektini hosil qilish
$controller = new UserController();

// URL action parametrini tekshirish
$action = $_GET['action'] ?? 'index'; // odatda index

// qayta yo'naltirish
if ($action === 'index') {
    // ro'yhatni ko'rsatish
    $controller->index();
} elseif ($action === 'add') {
    // qo'shish formasini ko'rsatish
    $controller->add();
} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // foydalanuvchini saqlash
    $controller->save($_POST['name'], $_POST['email']);
} else {
    echo "Sahifa topilmadi !";
}

// amallarni chaqirish
// $controller->index();