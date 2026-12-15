@extends('layouts.app')

@section('content')
<style>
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
        background-color: var(--danger-soft);
        color: var(--danger-text);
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
</style>

<div class="panel-card">
    <div class="panel-banner">
        <div>
            <h2 class="panel-banner-title">Archived Users</h2>
        </div>
        <div class="banner-counter">
            <span>Archived</span>
            <strong>{{ $users->count() }}</strong>
        </div>
    </div>

    <div class="panel-body">
        <div style="margin-bottom: 1rem;">
            <a href="{{ route('users.index') }}" class="btn btn-outline">&larr; Back to User Management</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Archived At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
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
                            <td style="color: var(--text-muted);">{{ optional($user->deleted_at)->format('M d, Y h:i A') }}</td>
                            <td>
                                <form action="{{ route('users.restore', $user->id) }}" method="POST" onsubmit="return confirm('Restore this user to the directory?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-soft-restore">Restore</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                No archived users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection