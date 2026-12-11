<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Display all users with search functionality
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::when($search, function ($query, $search) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%");
        })->latest()->get();

        return view('users.index', compact('users', 'search'));
    }

    // Store a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully!');
    }

    // Update an existing user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'status' => 'required|in:Active,Inactive',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    // Soft delete / archive user
    public function archive(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User archived successfully!');
    }

    // Restore archived user
    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);

        $user->restore();

        return redirect()->route('users.index')
            ->with('success', 'User restored successfully!');
    }

    // Display archived users
    public function archived()
    {
        $users = User::onlyTrashed()->latest()->get();

        return view('users.archived', compact('users'));
    }
}
