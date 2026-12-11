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
            <h2 class="panel-banner-title">Add New User</h2>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-outline">&larr; Back to Directory</a>
    </div>

    <div class="panel-body">
        @if(session('duplicate_warning'))
            <div id="duplicateBanner" class="alert-duplicate">
                <div style="font-weight: bold; margin-bottom: 0.25rem;">Duplicate Entry Detected</div>
                <div>{{ session('duplicate_warning') }}</div>

                <div class="duplicate-choices">
                    <button type="button" id="confirmSaveBtn" class="btn btn-forest">
                        Yes, Save Anyway
                    </button>
                    <button type="button" id="declineAddBtn" class="btn btn-soft-archive">
                        No, Don't Add
                    </button>
                </div>
            </div>
        @endif

        <form id="userCreateForm" action="{{ route('users.store') }}" method="POST">
            @csrf

            <input type="hidden" id="confirm_duplicate" name="confirm_duplicate" value="{{ old('confirm_duplicate', 0) }}">

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">First Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                    @error('last_name') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email') <div class="error-text">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Active" {{ old('status') === 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status') <div class="error-text">{{ $message }}</div> @enderror
                </div>
            </div>

            <div style="margin-top: 1.1rem; display: flex; gap: 0.65rem;">
                <button type="submit" class="btn btn-forest">Save User</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const form = document.getElementById('userCreateForm');
        const confirmInput = document.getElementById('confirm_duplicate');
        const confirmSaveBtn = document.getElementById('confirmSaveBtn');
        const declineAddBtn = document.getElementById('declineAddBtn');
        const duplicateBanner = document.getElementById('duplicateBanner');
        const nameInput = document.getElementById('name');

        if (confirmSaveBtn && form && confirmInput) {
            confirmSaveBtn.addEventListener('click', function () {
                confirmInput.value = '1';
                form.submit();
            });
        }

        if (declineAddBtn) {
            declineAddBtn.addEventListener('click', function () {
                if (confirmInput) {
                    confirmInput.value = '0';
                }
                if (duplicateBanner) {
                    duplicateBanner.style.display = 'none';
                }
                if (nameInput) {
                    nameInput.focus();
                }
            });
        }
    })();
</script>
@endsection