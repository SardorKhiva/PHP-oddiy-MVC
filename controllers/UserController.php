<?php

require_once __DIR__ . '/../models/UserModel.php';

class UserController
{
    public function index()
    {
        $model = new UserModel();
        $users = $model->getAllUsers();

        require __DIR__ . '/../views/user_view.php';
    }
}