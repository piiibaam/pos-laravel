@extends('layouts.app')

@section('title', 'Edit Customer')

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
        margin-top: 0;
        margin-bottom: 25px;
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
        gap: 10px;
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

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
    }
</style>

<a href="{{ route('customers.index') }}" class="btn back-link">
    ← Back to Customers
</a>

<div class="page-header">
    <h1>Edit Customer</h1>
    <p>Update the registered customer's information.</p>
</div>

<div class="form-card">

    <h2>Customer Information</h2>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name', $customer->full_name) }}"
                placeholder="Enter full name"
                required
            >

            @error('full_name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $customer->email) }}"
                placeholder="Enter email address"
                required
            >

            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $customer->phone) }}"
                placeholder="Enter phone number"
            >

            @error('phone')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="save-button">
                Update Customer
            </button>

            <a href="{{ route('customers.index') }}" class="cancel-button">
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection