<?php

require_once ROOT_PATH . "/Model/Database.php";

class UserModel extends Database
{

    public function getUsers(int $limit) : array {
        return $this->selectUsers($limit);
    }

    public function storageUser(array $newUsers) : array {
        return $this->insertUsers($newUsers);
    }
}