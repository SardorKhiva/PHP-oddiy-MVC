<?php

// === Model (foydalanuvchi ma'lumotlari bilan ishlash)===
class UserModel
{
    // foydalanuvchilar massivi (real loyihada ma'lumotlar bazasi bilan ishlanadi)
    private $users = [
        ["id" => 1, "name" => "Ali", "email" => "ali@mail.uz"],
        ["id" => 2, "name" => "Vali", "email" => "vali@mail.uz"],
        ["id" => 3, "name" => "Sardor", "email" => "sardor@mail.uz"]
    ];

    // barcha foydalanuvchilarni oluvchi metod
    public function getAllUsers(): mixed
    {
        return $this->users;
    }

    // yangi foydalanuvchi qo'shuvchi metod
    public function addUser($name, $email)
    {
        // id hosil qilamiz (oxirgi++)
        $id = count($this->users) + 1;
        $this->users[] = ['id' => $id, 'name' => $name, 'email' => $email];
        return true;
    }
}