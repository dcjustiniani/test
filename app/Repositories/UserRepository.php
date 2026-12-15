<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserRepository implements UserRepositoryInterface
{
    public function getAllActiveUsers()
    {
        return User::orderBy('created_at', 'desc')->get();
    }

    public function findUserById($id)
    {
        return User::findOrFail($id);
    }

    public function createUser(array $data)
    {
        return User::create([
            'name'      => $data['name'],
            'last_name' => $data['last_name'],
            'email'     => $data['email'],
            'status'    => $data['status'],
            'password'  => Hash::make(Str::random(16)),
        ]);
    }

    public function updateUser($id, array $data)
    {
        $user = $this->findUserById($id);

        $user->update([
            'name'      => $data['name'],
            'last_name' => $data['last_name'],
            'email'     => $data['email'],
            'status'    => $data['status'],
        ]);

        return $user;
    }

    public function softDeleteUser($id)
    {
        $user = $this->findUserById($id);

        return $user->delete();
    }
}