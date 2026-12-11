<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
<<<<<<< Updated upstream
    // Display all users
   
// Display all users with search, status filter, and pagination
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
    ->paginate(5)
    ->withQueryString();

    return view('index', compact('users', 'search', 'status'));
}
=======
    protected UserRepositoryInterface $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository =$userRepository;
    }

    public function index()
    {
        $users =$this->userRepository->getAllActiveUsers();
>>>>>>> Stashed changes


    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'confirm_duplicate' => ['nullable', 'boolean'],
        ]);

        $duplicate = User::withTrashed()
            ->where(function ($query) use ($validated) {
                $query->whereRaw('LOWER(email) = ?', [strtolower($validated['email'])])
                    ->orWhere(function ($sub) use ($validated) {
                        $sub->whereRaw('LOWER(name) = ?', [strtolower($validated['name'])])
                            ->whereRaw('LOWER(last_name) = ?', [strtolower($validated['last_name'])]);
                    });
            })
            ->first();

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'Are you sure you want to save this? A user with a matching email or name already exists.')
                ->with('require_duplicate_confirm', true);
        }

        $created = $this->userRepository->createUser($validated);

        $recentUser =$created instanceof User
            ? $created
            : (object) [
                'name' => $validated['name'],
                'last_name' => $validated['last_name'],
            ];

        return redirect()
            ->route('users.index')
            ->with('success', 'User added to directory successfully!')
            ->with('recently_added_user', $recentUser);
    }

    public function edit($id)
    {
        $user = $this->userRepository->findUserById($id);

        return view('users.edit', compact('user'));
    }

    public function update(Request $request,$id)
    {
        $validated =$request->validate([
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
                    ->orWhere(function ($sub) use ($validated) {
                        $sub->whereRaw('LOWER(name) = ?', [strtolower($validated['name'])])
                            ->whereRaw('LOWER(last_name) = ?', [strtolower($validated['last_name'])]);
                    });
            })
            ->first();

        if ($duplicate && !$request->boolean('confirm_duplicate')) {
            return redirect()
                ->back()
                ->withInput()
                ->with('duplicate_warning', 'Are you sure you want to save this? Another user already has this email or name.')
                ->with('require_duplicate_confirm', true);
        }

        $this->userRepository->updateUser($id,$validated);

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
        $users =$this->userRepository->getArchivedUsers();

        return view('users.archive', compact('users'));
    }

    public function restore($id)
    {
        $this->userRepository->restoreUser($id);

        return redirect()
            ->route('users.archive.index')
            ->with('success', 'User restored to directory successfully!');
    }
}