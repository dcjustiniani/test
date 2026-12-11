
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto p-8">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold">User Directory</h1>
            <p class="text-gray-500">Manage registered users</p>
        </div>

        <a href="{{ route('users.archived') }}"
           class="bg-gray-700 text-white px-4 py-2 rounded-lg">
            Archived Users
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white p-6 rounded-xl shadow mb-8">
        <h2 class="text-xl font-semibold mb-4">Add New User</h2>

        <form action="{{ route('users.store') }}" method="POST"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @csrf

            <input type="text" name="name" placeholder="First Name"
                   value="{{ old('name') }}"
                   class="border p-3 rounded-lg" required>

            <input type="text" name="last_name" placeholder="Last Name"
                   value="{{ old('last_name') }}"
                   class="border p-3 rounded-lg" required>

            <select name="status" class="border p-3 rounded-lg">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <button type="submit"
                    class="bg-blue-600 text-white rounded-lg p-3 hover:bg-blue-700">
                Add User
            </button>
        </form>
    </div>

<!-- Search Users -->


<!-- Search and Filter Users -->
<div class="bg-white p-4 rounded-xl shadow mb-6">
    <form action="{{ route('users.index') }}" method="GET"
          class="flex flex-col md:flex-row gap-3">

        <!-- Search by Name -->
        <input
            type="text"
            name="search"
            placeholder="Search by first name or last name..."
            value="{{ $search ?? '' }}"
            class="border p-3 rounded-lg flex-1"
        >

        <!-- Filter by Status -->
        <select
            name="status"
            class="border p-3 rounded-lg"
        >
            <option value="">All Status</option>

            <option value="Active"
                {{ ($status ?? '') == 'Active' ? 'selected' : '' }}>
                Active
            </option>

            <option value="Inactive"
                {{ ($status ?? '') == 'Inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        <!-- Search Button -->
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
            Search
        </button>

        <!-- Clear Button -->
        <a href="{{ route('users.index') }}"
           class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg text-center hover:bg-gray-300">
            Clear
        </a>

    </form>
</div>


    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Name</th>
                    <th class="p-4">Last Name</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr class="border-t">
                        <td class="p-4">{{ $user->id }}</td>
                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4">{{ $user->last_name }}</td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-sm
                                {{ $user->status === 'Active'
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-red-100 text-red-700' }}">
                                {{ $user->status }}
                            </span>
                        </td>

                        <td class="p-4 flex gap-2">
                            <button type="button"
                                onclick="editUser({{ $user->id }}, @js($user->name), @js($user->last_name), @js($user->status))"
                                class="bg-yellow-500 text-white px-3 py-2 rounded">
                                Edit
                            </button>

                            <form action="{{ route('users.archive', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Archive this user?')">
                                @csrf
                                <button class="bg-red-600 text-white px-3 py-2 rounded">
                                    Archive
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
                </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex flex-col md:flex-row justify-between items-center gap-4">

        <p class="text-sm text-gray-600">
            Showing {{ $users->firstItem() ?? 0 }}
            to {{ $users->lastItem() ?? 0 }}
            of {{ $users->total() }} users
        </p>

        <div>
            {{ $users->links() }}
        </div>

    </div>

</div>

<!-- Edit User Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white p-6 rounded-xl w-full max-w-md">
        <h2 class="text-xl font-bold mb-4">Edit User</h2>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <input type="text" name="name" id="editName"
                   class="border p-3 rounded w-full" required>

            <input type="text" name="last_name" id="editLastName"
                   class="border p-3 rounded w-full" required>

            <select name="status" id="editStatus"
                    class="border p-3 rounded w-full">
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
            </select>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                        class="bg-gray-300 px-4 py-2 rounded">
                    Cancel
                </button>

                <button class="bg-blue-600 text-white px-4 py-2 rounded">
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
