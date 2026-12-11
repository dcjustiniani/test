
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-[#fffaf2]"
      style="font-family: 'Optima', 'Palatino Linotype', 'Book Antiqua', Palatino, serif;">

<div class="max-w-5xl mx-auto px-5 py-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-[#741c1c]">
                User Directory
            </h1>
            <p class="text-gray-600 text-sm">
                Manage registered users
            </p>
        </div>

        <a href="{{ route('users.archived') }}"
           class="bg-[#861b1b] hover:bg-[#681313] text-white px-4 py-2 rounded-lg shadow transition">
            Archived Users
        </a>
    </div>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR MESSAGE -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- ADD NEW USER -->
    <div class="bg-white border-t-[6px] border-[#14532d] rounded-xl shadow-md p-5 mb-7">

        <h2 class="text-lg font-semibold text-[#14532d] mb-3">
            Add New User
        </h2>

        <form action="{{ route('users.store') }}"
              method="POST"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            @csrf

            <input
                type="text"
                name="name"
                placeholder="First Name"
                value="{{ old('name') }}"
                class="w-full border border-[#997777] rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-[#861b1b]"
                required
            >

            <input
                type="text"
                name="last_name"
                placeholder="Last Name"
                value="{{ old('last_name') }}"
                class="w-full border border-[#997777] rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-[#861b1b]"
                required
            >

            <select
                name="status"
                class="w-full border border-[#997777] rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-[#861b1b]"
                required>

                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>

            </select>

            <button
                type="submit"
                class="bg-[#861b1b] hover:bg-[#681313] text-white font-medium rounded-lg px-4 py-3 shadow transition">
                Add User
            </button>

        </form>
    </div>

    <!-- SEARCH BAR -->
    <div class="bg-white rounded-xl shadow-md p-4 mb-4">

        <form action="{{ route('users.index') }}"
              method="GET"
              class="flex flex-col md:flex-row gap-3">

            <div class="relative flex-1">

                <span class="absolute left-3 top-3.5 text-gray-500">
                    🔍
                </span>

                <input
                    type="text"
                    name="search"
                    value="{{ $search ?? '' }}"
                    placeholder="Search by first name or last name..."
                    class="w-full border border-[#997777] rounded-lg py-3 pl-10 pr-3 focus:outline-none focus:ring-2 focus:ring-[#861b1b]"
                >

            </div>

            <button
                type="submit"
                class="bg-[#861b1b] hover:bg-[#681313] text-white px-7 py-3 rounded-lg shadow transition">
                Search
            </button>

            <a
                href="{{ route('users.index') }}"
                class="bg-[#14532d] hover:bg-[#0d3b20] text-white px-7 py-3 rounded-lg text-center shadow transition">
                Reset
            </a>

        </form>
    </div>

    <!-- USERS TABLE -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-[#f8faf9] text-[#741c1c]">

                    <tr class="border-b-2 border-[#14532d]">

                        <th class="px-4 py-4 font-bold">ID</th>

                        <th class="px-4 py-4 font-bold">Name</th>

                        <th class="px-4 py-4 font-bold">Last Name</th>

                        <th class="px-4 py-4 font-bold">Status</th>

                        <th class="px-4 py-4 font-bold">Actions</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr class="border-b border-gray-200 hover:bg-[#fffaf2] transition">

                            <td class="px-4 py-4">
                                {{ $user->id }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $user->name }}
                            </td>

                            <td class="px-4 py-4">
                                {{ $user->last_name }}
                            </td>

                            <td class="px-4 py-4">

                                <span class="inline-block px-3 py-1 rounded-full text-xs
                                    {{ $user->status === 'Active'
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-red-100 text-red-800' }}">

                                    {{ $user->status }}

                                </span>

                            </td>

                            <td class="px-4 py-3">

                                <div class="flex items-center gap-2">

                                    <!-- EDIT -->
                                    <button
                                        type="button"
                                        onclick="editUser({{ $user->id }}, @js($user->name), @js($user->last_name), @js($user->status))"
                                        class="bg-[#e3b63e] hover:bg-[#c99c25] text-gray-900 px-3 py-2 rounded-md transition">
                                        Edit
                                    </button>

                                    <!-- ARCHIVE -->
                                    <form
                                        action="{{ route('users.archive', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to archive this user?')">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="bg-[#861b1b] hover:bg-[#681313] text-white px-3 py-2 rounded-md transition">
                                            Archive
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="p-6 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- EDIT USER MODAL -->
<div id="editModal"
     class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">

    <div class="bg-white p-6 rounded-xl shadow-xl w-full max-w-md">

        <h2 class="text-xl font-bold text-[#741c1c] mb-5">
            Edit User
        </h2>

        <form id="editForm" method="POST" class="space-y-4">

            @csrf
            @method('PUT')

            <input
                type="text"
                name="name"
                id="editName"
                placeholder="First Name"
                class="border border-[#997777] p-3 rounded-lg w-full"
                required
            >

            <input
                type="text"
                name="last_name"
                id="editLastName"
                placeholder="Last Name"
                class="border border-[#997777] p-3 rounded-lg w-full"
                required
            >

            <select
                name="status"
                id="editStatus"
                class="border border-[#997777] p-3 rounded-lg w-full">

                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>

            </select>

            <div class="flex justify-end gap-2">

                <button
                    type="button"
                    onclick="closeModal()"
                    class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded-lg">
                    Cancel
                </button>

                <button
                    type="submit"
                    class="bg-[#861b1b] hover:bg-[#681313] text-white px-4 py-2 rounded-lg">
                    Save Changes
                </button>

            </div>

        </form>

    </div>
</div>

<!-- JAVASCRIPT -->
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
