@extends('layouts.app')

@section('content')
<style>
    .alert-duplicate {
        background-color: var(--gold-soft);
        border: 1px solid var(--gold);
        border-left: 4px solid var(--maroon);
        color: var(--maroon-dark);
        padding: 0.95rem 1.15rem;
        border-radius: 10px;
        margin-bottom: 1rem;
    }

    .duplicate-choices {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
    }
</style>

<div class="panel-card">
    <div class="panel-banner">
        <div>
            <h2 class="panel-banner-title">Edit User</h2>
        </div>
        <a href="{{ url('/users') }}" class="btn btn-outline">&larr; Back to Directory</a>
    </div>

    <div class="panel-body">
        @if(session('duplicate_warning'))
            <div id="duplicateBanner" class="alert-duplicate">
                <div style="font-weight: bold; margin-bottom: 0.25rem;">Duplicate Entry Detected</div>
                <div>{{ session('duplicate_warning') }}</div>

                <div class="duplicate-choices">
                    <button type="button" id="confirmUpdateBtn" class="btn btn-forest">
                        Yes, Save Anyway
                    </button>
                    <a href="{{ url('/users') }}" class="btn btn-soft-archive">
                        No, Don't Add (Back to List)
                    </a>
                </div>
            </div>
        @endif

        <form id="userEditForm" action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" id="confirm_duplicate" name="confirm_duplicate" value="{{ old('confirm_duplicate', 0) }}">

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">First Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                    @error('last_name') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Active" {{ old('status', $user->status) === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status', $user->status) === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top: 1.1rem; display: flex; gap: 0.65rem;">
                <button type="submit" class="btn btn-forest">Update User</button>
                <a href="{{ url('/users') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('userEditForm');
        const confirmInput = document.getElementById('confirm_duplicate');
        const confirmUpdateBtn = document.getElementById('confirmUpdateBtn');

        if (confirmUpdateBtn && form && confirmInput) {
            confirmUpdateBtn.addEventListener('click', function () {
                confirmInput.value = '1';
                form.submit();
            });
        }
    })();
</script>
@endsection