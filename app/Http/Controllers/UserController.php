<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
<<<<<<< HEAD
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
=======
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $users = $this->userRepository->getAllActiveUsers($search, $status);

$totalCount = User::count();
$activeCount = User::where('status', 'Active')->count();
$inactiveCount = User::where('status', 'Inactive')->count();

return view('users.index', compact(
    'users',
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
<<<<<<< HEAD
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'status' => 'required|in:Active,Inactive',
        ]);

        $validated['password'] = Hash::make(Str::random(16));

        User::create($validated);
=======
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
        ]);

        $duplicate = User::withTrashed()
            ->where(function ($query) use ($validated) {
                $query->whereRaw('LOWER(username) = ?', [strtolower($validated['username'])])
                    ->orWhereRaw('LOWER(email) = ?', [strtolower($validated['email'])]);
            })
            ->first();
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'A user with this username or email already exists. Do you want to continue?')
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
<<<<<<< HEAD
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'status' => 'required|in:Active,Inactive',
=======
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
        ]);

        $duplicate = User::withTrashed()
            ->where('id', '!=', $id)
            ->where(function ($query) use ($validated) {
                $query->whereRaw('LOWER(username) = ?', [strtolower($validated['username'])])
                    ->orWhereRaw('LOWER(email) = ?', [strtolower($validated['email'])]);
            })
            ->first();

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'Another user already has this username or email. Do you want to continue?')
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

    public function archiveList()
    {
<<<<<<< HEAD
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
=======
        $users = $this->userRepository->getArchivedUsers();
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c

        $otherMatches = collect();
        if ($request->filled('search')) {
            $otherMatches = $this->applyFilters(User::query(), $request)
                ->latest()
                ->get();
        }

        return view('users.index', compact('users', 'otherMatches'));
    }
<<<<<<< HEAD
}
=======

    public function restore($id)
    {
        $this->userRepository->restoreUser($id);

        return redirect()
            ->route('users.archive.index')
            ->with('success', 'User restored to directory successfully!');
    }
}
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
