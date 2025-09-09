<?php

class UserModel
{
    private $users = [
        ["id" => 1, "name" => "Ali", "email" => "ali@mail.uz"],
        ["id" => 2, "name" => "Vali", "email" => "vali@mail.uz"],
        ["id" => 3, "name" => "Sardor", "email" => "sardor@mail.uz"]
    ];

    public function getAllUsers(): mixed
    {
        return $this->users;
    }
}