<?php

namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    public function getAllActiveUsers();

    public function getArchivedUsers();

    public function findUserById($id);

    public function createUser(array $data);

    public function updateUser($id, array $data);

    public function softDeleteUser($id);

    public function restoreUser($id);
}