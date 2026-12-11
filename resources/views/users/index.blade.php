@extends('layouts.app')

@section('content')
@php
    $totalCount = $users->count();
    $activeCount = $users->where('status', 'Active')->count();
    $inactiveCount = $users->where('status', 'Inactive')->count();
    $recentUser = session('recently_added_user');
@endphp

<style>
    .recent-added-box {
        background: linear-gradient(90deg, var(--gold-soft) 0%, #FFFFFF 75%);
        border: 1px solid var(--gold);
        border-left: 4px solid var(--maroon);
        border-radius: 12px;
        padding: 0.75rem 1.05rem;
        margin-bottom: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
        transition: opacity 0.4s ease, max-height 0.4s ease, margin 0.4s ease, padding 0.4s ease;
    }

    .recent-added-box.is-hiding {
        opacity: 0;
        max-height: 0;
        margin-bottom: 0;
        padding-top: 0;
        padding-bottom: 0;
        overflow: hidden;
        border-width: 0;
    }

    .recent-tag {
        background-color: var(--gold);
        color: var(--maroon-dark);
        font-size: 0.72rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
    }

    .recent-name {
        font-family: 'Palatino Linotype', 'Book Antiqua', Palatino, serif;
        font-size: 1rem;
        font-weight: bold;
        color: var(--maroon-dark);
    }

    .action-strip {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        padding-bottom: 0.95rem;
        margin-bottom: 0.85rem;
        border-bottom: 1px solid #F3F4F6;
    }

    .action-left {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
    }

    .mini-pills {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
        font-size: 0.8rem;
    }

    .mini-pill-active {
        background-color: var(--forest-soft);
        color: var(--forest);
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        font-weight: bold;
    }

    .mini-pill-inactive {
        background-color: var(--danger-soft);
        color: var(--danger-text);
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        font-weight: bold;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background-color: #FAFAFA;
        color: var(--text-muted);
        font-size: 0.76rem;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        text-align: left;
        padding: 0.72rem 0.85rem;
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }

    td {
        padding: 0.78rem 0.85rem;
        border-bottom: 1px solid #F3F4F6;
        font-size: 0.9rem;
        vertical-align: middle;
    }

    tbody tr:nth-child(even) {
        background-color: #FCFCFD;
    }

    tbody tr:hover {
        background-color: var(--gold-soft);
    }

    .user-cell {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .avatar-circle {
        width: 32px;
        height: 32px;
        border-radius: 999px;
        background-color: var(--maroon);
        color: var(--gold);
        display: grid;
        place-items: center;
        font-weight: bold;
        font-size: 0.78rem;
        flex-shrink: 0;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: bold;
    }

    .status-active {
        background-color: var(--forest-soft);
        color: var(--forest);
    }

    .status-inactive {
        background-color: var(--danger-soft);
        color: var(--danger-text);
    }

    .actions-cell {
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
</style>

<div class="panel-card">
    <div class="panel-banner">
        <div>
            <h2 class="panel-banner-title">User Directory Management</h2>
        </div>
        <div class="banner-counter">
            <span>Total Users</span>
            <strong>{{ $totalCount }}</strong>
        </div>
    </div>

<<<<<<< Updated upstream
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
=======
    <div class="panel-body">
        @if($recentUser)
            <div id="recentAddedToast" class="recent-added-box">
                <span class="recent-tag">Recently Added</span>
                <span class="recent-name">{{ $recentUser->name }} {{ $recentUser->last_name }}</span>
>>>>>>> Stashed changes
            </div>
        @endif

        <div class="action-strip">
            <div class="action-left">
                <a href="{{ route('users.create') }}" class="btn btn-forest">+ Add New User</a>
                <select id="statusFilter" aria-label="Filter by status">
                    <option value="ALL">Status: All</option>
                    <option value="Active">Status: Active</option>
                    <option value="Inactive">Status: Inactive</option>
                </select>
            </div>

            <div class="mini-pills">
                <span class="mini-pill-active">Active: {{ $activeCount }}</span>
                <span class="mini-pill-inactive">Inactive: {{ $inactiveCount }}</span>
            </div>
        </div>

        <div class="table-wrap">
            <table id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr
                            data-search="{{ strtolower($user->name . ' ' . $user->last_name . ' ' . $user->email) }}"
                            data-status="{{ $user->status }}"
                        >
                            <td style="color: var(--text-muted); font-weight: bold;">{{ $index + 1 }}</td>
                            <td>
                                <div class="user-cell">
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($user->name, 0, 1) . substr($user->last_name, 0, 1)) }}
                                    </div>
                                    <span style="font-weight: bold;">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->last_name }}</td>
                            <td style="color: var(--text-muted);">{{ $user->email }}</td>
                            <td>
                                <span class="status-badge {{ $user->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                    &bull; {{ $user->status }}
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-soft-edit">Edit</a>

                                    <form action="{{ route('users.archive', $user->id) }}" method="POST" onsubmit="return confirm('Archive this user?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-soft-archive">Archive</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                No users found. Click <strong>+ Add New User</strong> to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    (function () {
        const recentToast = document.getElementById('recentAddedToast');
        if (recentToast) {
            setTimeout(() => {
                recentToast.classList.add('is-hiding');
                setTimeout(() => recentToast.remove(), 450);
            }, 4000);
        }

        const topSearch = document.getElementById('globalQuickSearch');
        const topSearchBtn = document.getElementById('topSearchBtn');
        const statusFilter = document.getElementById('statusFilter');
        const rows = document.querySelectorAll('#usersTable tbody tr[data-status]');

        function filterRows() {
            const query = topSearch ? topSearch.value.trim().toLowerCase() : '';
            const status = statusFilter ? statusFilter.value : 'ALL';

            rows.forEach((row) => {
                const haystack = row.getAttribute('data-search') || '';
                const rowStatus = row.getAttribute('data-status') || '';

                const matchesSearch = haystack.includes(query);
                const matchesStatus = status === 'ALL' || rowStatus === status;

                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
        }

        if (topSearch) {
            topSearch.addEventListener('input', filterRows);
        }
        if (topSearchBtn) {
            topSearchBtn.addEventListener('click', filterRows);
        }
        if (statusFilter) {
            statusFilter.addEventListener('change', filterRows);
        }
    })();
</script>
@endsection