@extends('layouts.app')

@section('title', 'Add User')

@section('content')

<style>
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

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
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
    <h1>Add New User</h1>
    <p>Create a new account for the POS System.</p>
</div>

<div class="form-card">

    <h2>User Account Information</h2>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username') }}"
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
                value="{{ old('full_name') }}"
                placeholder="Enter full name"
                required
            >

            @error('full_name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                required
            >

            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Confirm password"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="save-button">
                Save User
            </button>

            <a href="{{ route('users.index') }}" class="cancel-button">
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection