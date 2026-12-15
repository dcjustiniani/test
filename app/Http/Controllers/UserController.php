<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                  ->orWhere('last_name', 'ilike', "%{$search}%")
                  ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return $query;
    }

    // Display active users
    public function index(Request $request)
    {
        $query = $this->applyFilters(User::query(), $request);
        $users = $query->latest()->get();

        $otherMatches = collect();
        if ($request->filled('search')) {
            $otherMatches = $this->applyFilters(User::onlyTrashed(), $request)
                ->latest()
                ->get();
        }

        return view('users.index', compact('users', 'otherMatches'));
    }

    // Store a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'status' => 'required|in:Active,Inactive',
        ]);

        $validated['password'] = Hash::make(Str::random(16));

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
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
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
    public function archived(Request $request)
    {
        $query = $this->applyFilters(User::onlyTrashed(), $request);
        $users = $query->latest()->get();

        $otherMatches = collect();
        if ($request->filled('search')) {
            $otherMatches = $this->applyFilters(User::query(), $request)
                ->latest()
                ->get();
        }

        return view('users.index', compact('users', 'otherMatches'));
    }
}