
@extends('layouts.app')

@section('content')
@php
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
    }

    .recent-tag {
        background-color: var(--gold);
        color: var(--maroon-dark);
        font-size: 0.72rem;
        font-weight: bold;
        text-transform: uppercase;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
    }

    .recent-name {
        font-weight: bold;
        color: var(--maroon-dark);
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

    .filter-form {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    .filter-form input,
    .filter-form select {
        padding: 0.55rem 0.75rem;
        border: 1px solid var(--border-color);
        border-radius: 7px;
    }

    /* Fix Laravel pagination arrows */
nav[role="navigation"] svg {
    width: 16px !important;
    height: 16px !important;
    max-width: 16px !important;
    max-height: 16px !important;
    display: inline-block !important;
    vertical-align: middle;
}

/* Laravel pagination arrow fix */
/* Fix Laravel pagination icons */
.pagination-wrapper svg {
    width: 16px !important;
    height: 16px !important;
    min-width: 16px !important;
    max-width: 16px !important;
    min-height: 16px !important;
    max-height: 16px !important;
    display: inline-block !important;
}

.pagination-wrapper nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

.pagination-wrapper nav a,
.pagination-wrapper nav span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}


.custom-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding: 14px 0;
    border-top: 1px solid var(--border-color);
}

.pagination-info {
    font-size: 0.85rem;
    color: var(--text-muted);
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 8px;
}

.page-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 7px 12px;
    border: 1px solid var(--border-color);
    border-radius: 7px;
    background: white;
    color: var(--maroon);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: bold;
}

.page-btn:hover:not(.disabled) {
    background: var(--gold-soft);
    border-color: var(--gold);
}

.page-btn.disabled {
    color: #9CA3AF;
    cursor: not-allowed;
    background: #F9FAFB;
}

.page-current {
    padding: 7px 12px;
    background: var(--maroon);
    color: white;
    border-radius: 7px;
    font-size: 0.85rem;
    font-weight: bold;
}

@media (max-width: 600px) {
    .custom-pagination {
        flex-direction: column;
        align-items: flex-start;
    }
}


</style>

<div class="panel-card">
    <div class="panel-banner">
        <div>
            <h2 class="panel-banner-title">User Directory Management</h2>
        </div>
        <div class="banner-counter">
            <span>Total Users</span>
            <strong>{{ $users->total() }}</strong>
        </div>
    </div>

    <div class="panel-body">

        @if($recentUser)
            <div id="recentAddedToast" class="recent-added-box">
                <span class="recent-tag">Recently Added</span>
                <span class="recent-name">{{ $recentUser->username }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="action-strip">
            <div class="action-left">
                <a href="{{ route('users.create') }}" class="btn btn-forest">
                    + Add New User
                </a>

                <a href="{{ route('users.archive.index') }}" class="btn btn-outline">
                    Archived Users
                </a>
            </div>
        </div>

        <form action="{{ route('users.index') }}" method="GET" class="filter-form">
            <input
                type="text"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Search username or email..."
            >

            <select name="status">
                <option value="">All Status</option>
                <option value="Active" {{ ($status ?? '') === 'Active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="Inactive" {{ ($status ?? '') === 'Inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>

            <button type="submit" class="btn btn-forest">Filter</button>

            <a href="{{ route('users.index') }}" class="btn btn-outline">
                Reset
            </a>
        </form>

        <div class="table-wrap">
            <table id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>

                            <td>
                                <div class="user-cell">
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($user->username, 0, 1)) }}
                                    </div>
                                    <span style="font-weight: bold;">
                                        {{ $user->username }}
                                    </span>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="status-badge {{ $user->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                                    &bull; {{ $user->status }}
                                </span>
                            </td>

                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-soft-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('users.archive', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Archive this user?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn btn-soft-archive">
                                            Archive
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 2rem;">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper" style="margin-top: 1rem;">
    {{ $users->links('vendor.pagination.custom') }}
</div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('recentAddedToast');

        if (toast) {
            setTimeout(function () {
                toast.style.opacity = '0';
                setTimeout(function () {
                    toast.remove();
                }, 400);
            }, 4000);
        }
    });
</script>
@endsection
