<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Display all users
   
// Display all users with search, status filter, and pagination
// Display all users with search and status filter
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = User::when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('last_name', 'ILIKE', "%{$search}%");
            });
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()
        ->get();

        return view('users.index', compact('users', 'search', 'status'));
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
