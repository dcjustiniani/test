<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function getAllActiveUsers($search = null, $status = null)
    {
        return User::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('username', 'ILIKE', "%{$search}%")
                  ->orWhere('email', 'ILIKE', "%{$search}%");
            });
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->orderBy('id', 'asc')
        ->paginate(5)
        ->withQueryString();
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
        'name' => $data['username'],
        'last_name' => '',
        'username' => $data['username'],
        'email' => $data['email'],
        'status' => $data['status'],
    ]);
}

    public function updateUser($id, array $data)
{
    $user = $this->findUserById($id);

    $user->update([
        'name' => $data['username'],
        'last_name' => '',
        'username' => $data['username'],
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
