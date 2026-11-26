@extends('layouts.app')

@section('title', 'Edit User')

@section('content')

<style>
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
    }

    .page-header {
        background: linear-gradient(120deg, #202944, #4169e1);
        padding: 30px 35px;
        border-radius: 14px;
        margin-bottom: 25px;
    }

    .page-header h1 {
        color: white;
        font-size: 28px;
        margin: 0 0 8px;
    }

    .page-header p {
        color: #e1e8ff;
        margin: 0;
    }

    .form-card {
        background: white;
        max-width: 750px;
        margin: 0 auto;
        padding: 35px;
        border-radius: 12px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(32,41,68,0.05);
    }

    .form-card h2 {
        font-size: 21px;
        margin: 0 0 25px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: bold;
        color: #37415b;
        font-size: 14px;
    }

    .form-group input {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d9deea;
        border-radius: 7px;
        font-size: 14px;
    }

    .form-group input:focus {
        outline: none;
        border-color: #4169e1;
        box-shadow: 0 0 0 3px rgba(65,105,225,0.12);
    }

    .form-note {
        font-size: 13px;
        color: #68738b;
        margin-top: 7px;
    }

    .error-message {
        color: #dc4c4c;
        font-size: 13px;
        margin: 6px 0 0;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .save-button {
        background: #4169e1;
        color: white;
        padding: 11px 20px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-size: 14px;
    }

    .cancel-button {
        background: #64748b;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }
</style>

<a href="{{ route('users.index') }}" class="btn back-link">
    ← Back to Users
</a>

<div class="page-header">
    <h1>Edit User</h1>
    <p>Update the registered user's account information.</p>
</div>

<div class="form-card">

    <h2>User Account Information</h2>

    <form
        action="{{ route('users.update', $user->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username', $user->username) }}"
                placeholder="Enter username"
                required
            >

            @error('username')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name', $user->full_name) }}"
                placeholder="Enter full name"
                required
            >

            @error('full_name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Current Profile Picture</label>

            <div style="margin-bottom: 12px;">
                <img
                    src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/avatar-placeholder.svg') }}"
                    alt="User Avatar"
                    width="120"
                    height="120"
                    style="object-fit: cover; border-radius: 50%;"
                >
            </div>

            <label for="avatar">Upload New Profile Picture</label>

            <input
                type="file"
                id="avatar"
                name="avatar"
                accept="image/jpeg,image/png,image/webp"
            >

            <p class="form-note">
                Accepted formats: JPG, JPEG, PNG, and WebP.
                Maximum file size: 2 MB.
            </p>

            @error('avatar')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">New Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Leave blank to keep current password"
            >

            <p class="form-note">
                Only enter a password if you want to change the current one.
            </p>

            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm New Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm new password"
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="save-button">
                Update User
            </button>

            <a href="{{ route('users.index') }}" class="cancel-button">
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection