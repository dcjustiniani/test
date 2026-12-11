<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #faf7f0;
            color: #2b2623;
            font-family: 'Inter', sans-serif;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .card-surface {
            background-color: #ffffff;
            border: 1px solid #ede6da;
            box-shadow: 0 4px 16px rgba(43, 38, 35, 0.05);
        }
        .btn-maroon {
            background-color: #7c1d1d;
            color: #ffffff;
        }
        .btn-maroon:hover {
            background-color: #631515;
        }
        .btn-green {
            background-color: #14532d;
            color: #ffffff;
        }
        .btn-green:hover {
            background-color: #0f3f22;
        }
    </style>
</head>
<body class="min-h-screen">

<div class="max-w-6xl mx-auto p-6 md:p-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <div>
            <h1 class="font-serif-title text-3xl md:text-4xl font-bold text-[#7c1d1d]">User Directory</h1>
            <p class="text-sm text-[#6e655f] mt-1">Manage registered users</p>
        </div>

        <a href="{{ route('users.archived') }}"
           class="btn-maroon text-sm font-medium px-5 py-2.5 rounded-lg shadow-sm transition self-start sm:self-auto">
            Archived Users
        </a>
    </div>

    <!-- Flash & Validation Messages -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-[#14532d] px-4 py-3 rounded-lg mb-4 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-[#7c1d1d] px-4 py-3 rounded-lg mb-4 text-sm">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Add New User Card -->
    <div class="card-surface rounded-xl overflow-hidden mb-6">
        <div class="h-1.5 bg-[#14532d] w-full"></div>
        <div class="p-6">
            <h2 class="text-lg font-bold text-[#14532d] mb-4">Add New User</h2>

            <form action="{{ route('users.store') }}" method="POST"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                @csrf

                <input type="text" name="name" placeholder="First Name"
                       value="{{ old('name') }}"
                       class="border border-[#d8d0c5] bg-white text-[#2b2623] placeholder-[#9a9088] px-4 py-2.5 rounded-lg focus:outline-none focus:border-[#7c1d1d]" required>

                <input type="text" name="last_name" placeholder="Last Name"
                       value="{{ old('last_name') }}"
                       class="border border-[#d8d0c5] bg-white text-[#2b2623] placeholder-[#9a9088] px-4 py-2.5 rounded-lg focus:outline-none focus:border-[#7c1d1d]" required>

                <select name="status"
                        class="border border-[#d8d0c5] bg-white text-[#2b2623] px-4 py-2.5 rounded-lg focus:outline-none focus:border-[#7c1d1d]">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>

                <button type="submit"
                        class="btn-maroon font-medium rounded-lg px-5 py-2.5 transition">
                    Add User
                </button>
            </form>
        </div>
    </div>

    <!-- Search Users -->
    <div class="card-surface p-4 rounded-xl mb-6">
        <form action="{{ route('users.index') }}" method="GET"
              class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">

            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-[#7c1d1d]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input
                    type="text"
                    name="search"
                    placeholder="Search by first name or last name..."
                    value="{{ $search ?? '' }}"
                    class="w-full border border-[#d8d0c5] bg-white text-[#2b2623] placeholder-[#9a9088] pl-10 pr-4 py-2.5 rounded-lg focus:outline-none focus:border-[#7c1d1d]"
                >
            </div>

            <button type="submit"
                    class="btn-maroon text-sm font-medium px-6 py-2.5 rounded-lg transition">
                Search
            </button>

            <a href="{{ route('users.index') }}"
               class="btn-green text-sm font-medium px-6 py-2.5 rounded-lg text-center transition">
                Reset
            </a>
        </form>
    </div>

    <!-- Users Table -->
    <div class="card-surface rounded-xl overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#ece5d8] text-sm font-semibold text-[#7c1d1d]">
                    <th class="py-4 px-5">ID</th>
                    <th class="py-4 px-5">Name</th>
                    <th class="py-4 px-5">Last Name</th>
                    <th class="py-4 px-5">Status</th>
                    <th class="py-4 px-5">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#f1ece2] text-sm">
                @forelse($users as $user)
                    <tr class="hover:bg-[#fdfbf7] transition">
                        <td class="py-4 px-5 text-[#4a433e]">{{ $loop->remaining + 1 }}</td>
                        <td class="py-4 px-5 text-[#2b2623] font-medium">{{ $user->name }}</td>
                        <td class="py-4 px-5 text-[#2b2623]">{{ $user->last_name }}</td>
                        <td class="py-4 px-5">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-medium
                                {{ $user->status === 'Active'
                                    ? 'bg-green-100 text-[#14532d]'
                                    : 'bg-red-100 text-[#7c1d1d]' }}">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                    onclick="editUser({{ $user->id }}, @js($user->name), @js($user->last_name), @js($user->status))"
                                    class="btn-green text-xs font-medium px-3.5 py-2 rounded-md transition">
                                    Edit
                                </button>

                                <form action="{{ route('users.archive', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Archive this user?')">
                                    @csrf
                                    <button type="submit"
                                            class="btn-maroon text-xs font-medium px-3.5 py-2 rounded-md transition">
                                        Archive
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-[#7a716b]">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- Edit User Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="card-surface rounded-xl w-full max-w-md p-6">
        <h2 class="font-serif-title text-xl font-bold text-[#7c1d1d] mb-4">Edit User</h2>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <input type="text" name="name" id="editName"
                   class="border border-[#d8d0c5] bg-white text-[#2b2623] px-3.5 py-2.5 rounded-lg w-full focus:outline-none focus:border-[#7c1d1d]" required>

            <input type="text" name="last_name" id="editLastName"
                   class="border border-[#d8d0c5] bg-white text-[#2b2623] px-3.5 py-2.5 rounded-lg w-full focus:outline-none focus:border-[#7c1d1d]" required>

            <select name="status" id="editStatus"
                    class="border border-[#d8d0c5] bg-white text-[#2b2623] px-3.5 py-2.5 rounded-lg w-full focus:outline-none focus:border-[#7c1d1d]">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal()"
                        class="bg-[#e8e2d7] text-[#2b2623] text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#ddd4c5] transition">
                    Cancel
                </button>

                <button type="submit"
                        class="btn-maroon text-sm font-medium px-4 py-2 rounded-lg transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editUser(id, name, lastName, status) {
        document.getElementById('editForm').action = `/users/${id}`;
        document.getElementById('editName').value = name;
        document.getElementById('editLastName').value = lastName;
        document.getElementById('editStatus').value = status;

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

</body>
</html>