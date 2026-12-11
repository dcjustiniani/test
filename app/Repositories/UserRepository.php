<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserRepositoryInterface
{
    public function getAllActiveUsers()
    {
        return User::orderBy('id', 'asc')->get();
    }

    public function getArchivedUsers()
    {
        return User::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
    }

    public function findUserById($id)
    {
        return User::withTrashed()->findOrFail($id);
    }

    public function createUser(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'status' => $data['status'],
            'password' => Hash::make('password123'),
        ]);
    }

    public function updateUser($id, array $data)
    {
        $user = $this->findUserById($id);

        $user->update([
            'name' => $data['name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'status' => $data['status'],
        ]);

        return $user;
    }

    public function softDeleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return $user;
    }

    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return $user;
    }
}