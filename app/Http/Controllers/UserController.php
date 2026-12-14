<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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

    public function createUser(array $data)
{
    return User::create([
        'username' => $data['username'],
        'email' => $data['email'],
        'status' => $data['status'],
        'password' => Hash::make(Str::random(32)),
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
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
            'username' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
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
        $users = $this->userRepository->getArchivedUsers();

        return view('users.archived', compact('users'));
    }

    public function restore($id)
    {
        $this->userRepository->restoreUser($id);

        return redirect()
            ->route('users.archive.index')
            ->with('success', 'User restored to directory successfully!');
    }
}
