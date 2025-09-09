<?php

require_once __DIR__ . '/controllers/UserController.php';

// Controller hosil qilish
$controller = new UserController();

// amallarni chaqirish
$controller->index();