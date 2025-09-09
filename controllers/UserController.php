<?php

// === Kontroller (Model va View(ko'rinish)ni bog'laydi) ===
require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    private $model;

    private function __construct()
    {
        // model obyektini hosil qilish
        $this->model = new UserModel();
    }

    // amal: foydalanuvchilar ro'yhatini ko'rsatish
    public function index()
    {
        // modeldagi barcha foydalanuvchilarni olish
        $users = $this->model->getAllUsers();

        // view ni ulash
        require __DIR__ . '/../views/users_view.php';
    }

    // amal: qo'shish formasini ko'rsatish
    public function add()
    {
        // formani ulash
        require __DIR__ . '/../views/user_form.php';
    }

    // amal: yangi foydalanuvchini qo'shish
    public function save($name, $email)
    {
        // foydalanuvchini modelga qo'shish
        $this->model->addUser($name, $email);

        // qo'shgandan keyin ro'yhatga qaytish
        $this->index();
    }
}