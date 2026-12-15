<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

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

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = $this->applyFilters(User::query(), $request)
            ->latest()
            ->get();

        $otherMatches = collect();
        if ($request->filled('search')) {
            $otherMatches = $this->applyFilters(User::onlyTrashed(), $request)
                ->latest()
                ->get();
        }

        $totalCount = User::count();
        $activeCount = User::where('status', 'Active')->count();
        $inactiveCount = User::where('status', 'Inactive')->count();

        return view('users.index', compact(
            'users',
            'otherMatches',
            'search',
            'status',
            'totalCount',
            'activeCount',
            'inactiveCount'
        ));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
        ]);

        $duplicate = User::withTrashed()
            ->where(function ($query) use ($validated) {
                $query->whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])
                    ->orWhere(function ($nameQuery) use ($validated) {
                        $nameQuery->whereRaw('LOWER(name) = ?', [strtolower($validated['name'])])
                            ->whereRaw('LOWER(last_name) = ?', [strtolower($validated['last_name'])]);
                    });
            })
            ->first();

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'A user with this name or email already exists. Do you want to continue?')
                ->with('require_duplicate_confirm', true);
        }

        $created = $this->userRepository->createUser($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User added to directory successfully!')
            ->with('recently_added_user', $created);
    }

    public function edit($id)
    {
        $user = $this->userRepository->findUserById($id);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
        ]);

        $duplicate = User::withTrashed()
            ->where('id', '!=', $id)
            ->where(function ($query) use ($validated) {
                $query->whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])
                    ->orWhere(function ($nameQuery) use ($validated) {
                        $nameQuery->whereRaw('LOWER(name) = ?', [strtolower($validated['name'])])
                            ->whereRaw('LOWER(last_name) = ?', [strtolower($validated['last_name'])]);
                    });
            })
            ->first();

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'Another user already has this name or email. Do you want to continue?')
                ->with('require_duplicate_confirm', true);
        }

        $this->userRepository->updateUser($id, $validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully!');
    }

    public function archive($id)
    {
        $this->userRepository->softDeleteUser($id);

        return redirect()
            ->route('users.index')
            ->with('success', 'User has been moved to the archive.');
    }

    public function archiveList(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = $this->applyFilters(User::onlyTrashed(), $request)
            ->latest()
            ->get();

        $otherMatches = collect();
        if ($request->filled('search')) {
            $otherMatches = $this->applyFilters(User::query(), $request)
                ->latest()
                ->get();
        }

        $totalCount = User::onlyTrashed()->count();
        $activeCount = User::onlyTrashed()->where('status', 'Active')->count();
        $inactiveCount = User::onlyTrashed()->where('status', 'Inactive')->count();

        return view('users.index', compact(
            'users',
            'otherMatches',
            'search',
            'status',
            'totalCount',
            'activeCount',
            'inactiveCount'
        ));
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->route('users.index')
            ->with('success', 'User restored successfully!');
    }
}