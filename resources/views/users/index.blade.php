<<<<<<< HEAD
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Directory Management</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: #f8f9fa;
      color: #1f2937;
      min-height: 100vh;
    }

    /* Top Navigation Bar */
    .topbar {
      background-color: #ffffff;
      border-bottom: 1px solid #e5e7eb;
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      cursor: pointer;
    }

    .brand-badge {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background-color: #8a1538;
      color: #ffcc33;
      font-weight: 700;
      font-size: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .brand-name {
      font-family: Georgia, serif;
      font-size: 20px;
      font-weight: 700;
      color: #111827;
    }

    .topbar-search {
      display: flex;
      align-items: center;
      gap: 10px;
      flex: 1;
      max-width: 620px;
    }

    .topbar-search input {
      flex: 1;
      height: 40px;
      padding: 0 14px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 14px;
      color: #374151;
      background-color: #ffffff;
      outline: none;
    }

    .topbar-search input:focus {
      border-color: #8a1538;
    }

    .btn-maroon {
      height: 40px;
      padding: 0 20px;
      border-radius: 999px;
      border: none;
      background-color: #8a1538;
      color: #ffffff;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-maroon:hover {
      background-color: #6e102c;
    }

    .soft-delete-pill {
      background-color: #fffbeb;
      color: #7f1d1d;
      border: 1px solid #fcd34d;
      padding: 8px 14px;
      border-radius: 999px;
      font-size: 12.5px;
      font-weight: 700;
      white-space: nowrap;
    }

    /* Page Shell */
    .page-shell {
      display: flex;
      align-items: flex-start;
      gap: 24px;
      padding: 24px 28px;
      max-width: 1600px;
      margin: 0 auto;
    }

    /* Sidebar */
    .sidebar-wrap {
      width: 230px;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .sidebar {
      background-color: #240710;
      border-radius: 14px;
      padding: 22px 14px;
      min-height: 520px;
      color: #ffffff;
    }

    .sidebar-title {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 1px;
      color: #d1d5db;
      margin-bottom: 16px;
      padding-left: 12px;
      text-transform: uppercase;
    }

    .nav-item {
      display: block;
      width: 100%;
      text-align: left;
      text-decoration: none;
      padding: 13px 16px;
      border-radius: 10px;
      border: none;
      background: transparent;
      color: #f3f4f6;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      margin-bottom: 8px;
      transition: background 0.15s ease;
    }

    .nav-item.active {
      background-color: #ffcc33;
      color: #240710;
      font-weight: 700;
    }

    .nav-item:not(.active):hover {
      background-color: rgba(255, 255, 255, 0.08);
    }

    .palette-caption {
      font-size: 11.5px;
      color: #374151;
      padding-left: 4px;
      letter-spacing: 0.2px;
    }

    /* Main Content Card */
    .main-card {
      flex: 1;
      background-color: #ffffff;
      border-radius: 14px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
      overflow: hidden;
    }

    .card-header {
      background: linear-gradient(90deg, #59061c 0%, #8a1538 58%, #00573f 100%);
      padding: 20px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: #ffffff;
    }

    .card-header h1 {
      font-size: 20px;
      font-weight: 700;
      font-family: Georgia, serif;
    }

    .total-badge {
      border: 1px solid #ffcc33;
      background-color: rgba(255, 255, 255, 0.08);
      padding: 6px 16px;
      border-radius: 999px;
      font-size: 13px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .total-badge span {
      color: #ffcc33;
      font-weight: 700;
    }

    .card-body {
      padding: 24px 28px 36px;
    }

    /* Alerts & Search Location Notice */
    .alert-success {
      background-color: #ecfdf5;
      color: #065f46;
      border: 1px solid #a7f3d0;
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 13.5px;
      margin-bottom: 18px;
    }

    .alert-error {
      background-color: #fef2f2;
      color: #991b1b;
      border: 1px solid #fecaca;
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 13.5px;
      margin-bottom: 18px;
    }

    .search-location-banner {
      background-color: #fffbeb;
      color: #7f1d1d;
      border: 1px solid #fcd34d;
      padding: 12px 16px;
      border-radius: 8px;
      font-size: 13.5px;
      margin-bottom: 18px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .search-location-banner a {
      color: #00573f;
      font-weight: 700;
      text-decoration: underline;
    }

    /* Stacked Rows With Space Between */
    .toolbar-stack {
      display: flex;
      flex-direction: column;
      gap: 16px;
      margin-bottom: 24px;
    }

    .action-row,
    .filter-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .btn {
      height: 38px;
      padding: 0 16px;
      border-radius: 7px;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: background-color 0.15s ease;
    }

    .btn-green {
      background-color: #00573f;
      color: #ffffff;
      border: 1px solid #00573f;
    }

    .btn-green:hover {
      background-color: #004230;
    }

    .btn-amber {
      background-color: #fffbeb;
      color: #7f1d1d;
      border: 1px solid #fcd34d;
    }

    .btn-amber:hover {
      background-color: #fef3c7;
    }

    .btn-sm {
      height: 30px;
      padding: 0 10px;
      font-size: 12px;
      border-radius: 6px;
    }

    .actions-cell {
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .status-select {
      height: 38px;
      padding: 0 12px;
      border: 1px solid #d1d5db;
      border-radius: 7px;
      font-size: 13.5px;
      color: #374151;
      background-color: #ffffff;
      outline: none;
    }

    .status-select:focus {
      border-color: #00573f;
    }

    /* Table */
    .table-wrapper {
      width: 100%;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead th {
      background-color: #f9fafb;
      color: #6b7280;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      padding: 13px 16px;
      text-align: left;
      border-top: 1px solid #f1f5f9;
      border-bottom: 1px solid #e5e7eb;
    }

    tbody td {
      padding: 13px 16px;
      font-size: 13.5px;
      color: #374151;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
    }

    .status-pill {
      display: inline-block;
      padding: 3px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
    }

    .status-active {
      background-color: #ecfdf5;
      color: #065f46;
    }

    .status-inactive {
      background-color: #fef2f2;
      color: #991b1b;
    }

    .empty-cell {
      text-align: center;
      padding: 44px 16px;
      font-size: 14px;
      color: #4b5563;
    }

    /* Modal */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 50;
    }

    .modal-backdrop.open {
      display: flex;
    }

    .modal-box {
      background: #ffffff;
      border-radius: 12px;
      width: 100%;
      max-width: 440px;
      padding: 22px 24px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
    }

    .modal-box h2 {
      font-size: 18px;
      margin-bottom: 14px;
      color: #111827;
    }

    .form-group {
      margin-bottom: 14px;
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group label {
      font-size: 13px;
      font-weight: 600;
      color: #374151;
    }

    .form-group input,
    .form-group select {
      height: 38px;
      padding: 0 12px;
      border: 1px solid #d1d5db;
      border-radius: 7px;
      font-size: 13.5px;
      width: 100%;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 18px;
    }

    @media (max-width: 960px) {
      .topbar {
        flex-wrap: wrap;
      }

      .topbar-search {
        order: 3;
        max-width: 100%;
        width: 100%;
      }

      .page-shell {
        flex-direction: column;
      }

      .sidebar-wrap {
        width: 100%;
      }

      .sidebar {
        min-height: auto;
      }
    }
  </style>
</head>
<body>
  @php
    $isArchived = request()->routeIs('users.archived');
    $otherMatches = $otherMatches ?? collect();
  @endphp

  <!-- Top Navigation Bar -->
  <header class="topbar">
    <a href="{{ route('users.index') }}" class="brand">
      <span class="brand-badge">U</span>
      <span class="brand-name">User Directory</span>
    </a>

    <form class="topbar-search" method="GET" action="{{ $isArchived ? route('users.archived') : route('users.index') }}">
      <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search user by name, last name, email..."
      />
      @if(request('status'))
        <input type="hidden" name="status" value="{{ request('status') }}" />
      @endif
      <button type="submit" class="btn-maroon">Search</button>
    </form>

    <div class="soft-delete-pill">Soft-Delete Active</div>
  </header>

  <!-- Main Workspace -->
  <div class="page-shell">
    <div class="sidebar-wrap">
      <aside class="sidebar">
        <div class="sidebar-title">Directory Menu</div>
        <a href="{{ route('users.index') }}" class="nav-item {{ !$isArchived ? 'active' : '' }}">User Management</a>
        <a href="{{ route('users.archived') }}" class="nav-item {{ $isArchived ? 'active' : '' }}">Archive</a>
      </aside>
      <div class="palette-caption">#8A1538 &bull; #00573F &bull; #FFCC33</div>
    </div>

    <main class="main-card">
      <div class="card-header">
        <h1>{{ $isArchived ? 'Archived Users Management' : 'User Directory Management' }}</h1>
        <div class="total-badge">
          Total Users <span>{{ $users->count() }}</span>
        </div>
      </div>

      <div class="card-body">
        @if(session('success'))
          <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
          <div class="alert-error">
            <ul style="margin-left: 16px;">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if(request()->filled('search') && $otherMatches->isNotEmpty())
          @php
            $otherLabel = $isArchived ? 'User Management' : 'Archive';
            $otherRoute = $isArchived
              ? route('users.index', ['search' => request('search'), 'status' => request('status')])
              : route('users.archived', ['search' => request('search'), 'status' => request('status')]);
            $matchedNames = $otherMatches->map(fn ($u) => trim($u->name . ' ' . $u->last_name))->implode(', ');
          @endphp
          <div class="search-location-banner">
            <span>
              Found <strong>{{ $otherMatches->count() }}</strong> matching {{ \Illuminate\Support\Str::plural('record', $otherMatches->count()) }}
              (<strong>{{ $matchedNames }}</strong>) in <strong>{{ $otherLabel }}</strong>.
            </span>
            <a href="{{ $otherRoute }}">View in {{ $otherLabel }} &rarr;</a>
          </div>
        @endif

        <div class="toolbar-stack">
          <div class="action-row">
            @if(!$isArchived)
              <button type="button" class="btn btn-green" id="openAddModalBtn">+ Add New User</button>
              <a href="{{ route('users.archived') }}" class="btn btn-amber">Archived Users</a>
            @else
              <a href="{{ route('users.index') }}" class="btn btn-amber">Active Users</a>
            @endif
          </div>

          <form class="filter-row" method="GET" action="{{ $isArchived ? route('users.archived') : route('users.index') }}">
            @if(request('search'))
              <input type="hidden" name="search" value="{{ request('search') }}" />
            @endif
            <select name="status" class="status-select">
              <option value="">All Status</option>
              <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
              <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
=======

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
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
            </select>
            <button type="submit" class="btn btn-green">Filter</button>
            <a href="{{ $isArchived ? route('users.archived') : route('users.index') }}" class="btn btn-amber">Reset</a>
          </form>
        </div>

<<<<<<< HEAD
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>FIRST NAME</th>
                <th>LAST NAME</th>
                <th>EMAIL</th>
                <th>STATUS</th>
                @if($isArchived)
                  <th>DELETED AT</th>
                @endif
                <th>ACTIONS</th>
              </tr>
            </thead>
            <tbody>
              @forelse($users as $user)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $user->name }}</td>
                  <td>{{ $user->last_name }}</td>
                  <td>{{ $user->email }}</td>
                  <td>
                    <span class="status-pill {{ $user->status === 'Active' ? 'status-active' : 'status-inactive' }}">
                      {{ $user->status ?? 'Active' }}
                    </span>
                  </td>
                  @if($isArchived)
                    <td>{{ $user->deleted_at?->format('M d, Y h:i A') ?? '—' }}</td>
                  @endif
                  <td>
                    <div class="actions-cell">
                      @if(!$isArchived)
                        <button
                          type="button"
                          class="btn btn-green btn-sm edit-user-btn"
                          data-id="{{ $user->id }}"
                          data-name="{{ $user->name }}"
                          data-last-name="{{ $user->last_name }}"
                          data-email="{{ $user->email }}"
                          data-status="{{ $user->status ?? 'Active' }}"
                        >
                          Edit
                        </button>

                        <form method="POST" action="{{ route('users.archive', $user->id) }}" onsubmit="return confirm('Archive this user?');">
                          @csrf
                          <button type="submit" class="btn btn-amber btn-sm">Archive</button>
                        </form>
                      @else
                        <form method="POST" action="{{ route('users.restore', $user->id) }}">
                          @csrf
                          <button type="submit" class="btn btn-amber btn-sm">Restore</button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="{{ $isArchived ? 7 : 6 }}" class="empty-cell">
                    {{ $isArchived ? 'No archived users found.' : 'No users found.' }}
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- Add New User Modal -->
  <div class="modal-backdrop" id="addUserModal">
    <div class="modal-box">
      <h2>Add New User</h2>
      <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="form-group">
          <label for="newName">First Name</label>
          <input type="text" id="newName" name="name" required placeholder="e.g. Juan" />
        </div>
        <div class="form-group">
          <label for="newLastName">Last Name</label>
          <input type="text" id="newLastName" name="last_name" required placeholder="e.g. Dela Cruz" />
        </div>
        <div class="form-group">
          <label for="newEmail">Email</label>
          <input type="email" id="newEmail" name="email" required placeholder="e.g. juan@example.com" />
        </div>
        <div class="form-group">
          <label for="newStatus">Status</label>
          <select id="newStatus" name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn-amber" id="cancelAddModalBtn">Cancel</button>
          <button type="submit" class="btn btn-green">Save User</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Edit User Modal -->
  <div class="modal-backdrop" id="editUserModal">
    <div class="modal-box">
      <h2>Edit User</h2>
      <form method="POST" id="editUserForm">
        @csrf
        @method('PUT')
        <div class="form-group">
          <label for="editName">First Name</label>
          <input type="text" id="editName" name="name" required />
        </div>
        <div class="form-group">
          <label for="editLastName">Last Name</label>
          <input type="text" id="editLastName" name="last_name" required />
        </div>
        <div class="form-group">
          <label for="editEmail">Email</label>
          <input type="email" id="editEmail" name="email" required />
        </div>
        <div class="form-group">
          <label for="editStatus">Status</label>
          <select id="editStatus" name="status">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn-amber" id="cancelEditModalBtn">Cancel</button>
          <button type="submit" class="btn btn-green">Update User</button>
        </div>
      </form>
=======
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

>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
    </div>
  </div>

<<<<<<< HEAD
  <script>
    // Add Modal Controls
    const openAddModalBtn = document.getElementById('openAddModalBtn');
    const addUserModal = document.getElementById('addUserModal');
    const cancelAddModalBtn = document.getElementById('cancelAddModalBtn');

    if (openAddModalBtn) {
      openAddModalBtn.addEventListener('click', () => {
        addUserModal.classList.add('open');
        document.getElementById('newName').focus();
      });
    }

    if (cancelAddModalBtn) {
      cancelAddModalBtn.addEventListener('click', () => {
        addUserModal.classList.remove('open');
      });
    }

    addUserModal.addEventListener('click', (e) => {
      if (e.target === addUserModal) addUserModal.classList.remove('open');
    });

    // Edit Modal Controls
    const editUserModal = document.getElementById('editUserModal');
    const editUserForm = document.getElementById('editUserForm');
    const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');

    document.querySelectorAll('.edit-user-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        const id = btn.dataset.id;
        editUserForm.action = `/users/${id}`;
        document.getElementById('editName').value = btn.dataset.name;
        document.getElementById('editLastName').value = btn.dataset.lastName;
        document.getElementById('editEmail').value = btn.dataset.email;
        document.getElementById('editStatus').value = btn.dataset.status;
        editUserModal.classList.add('open');
      });
    });

    if (cancelEditModalBtn) {
      cancelEditModalBtn.addEventListener('click', () => {
        editUserModal.classList.remove('open');
      });
    }

    editUserModal.addEventListener('click', (e) => {
      if (e.target === editUserModal) editUserModal.classList.remove('open');
    });
  </script>
</body>
</html>
=======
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
>>>>>>> f66d85d8c42f24b58b9c9b50724134e3a34c1a8c
