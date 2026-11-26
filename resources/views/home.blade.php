@extends('layouts.app')

@section('title', 'Home')

@section('content')

<style>
    .welcome-section {
        background: linear-gradient(120deg, #202944, #4169e1);
        color: white;
        padding: 45px;
        border-radius: 14px;
        margin-bottom: 30px;
        box-shadow: 0 5px 18px rgba(32,41,68,0.15);
    }

    .welcome-section h1 {
        color: white;
        font-size: 32px;
        margin-bottom: 12px;
    }

    .welcome-section p {
        color: #e1e8ff;
        margin: 0;
    }

    .section-title {
        font-size: 21px;
        margin-bottom: 20px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .dashboard-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(32,41,68,0.06);
        border: 1px solid #edf0f5;
        transition: 0.2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 22px rgba(32,41,68,0.12);
    }

    .card-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #edf2ff;
        border-radius: 10px;
        font-size: 24px;
        margin-bottom: 18px;
    }

    .dashboard-card h3 {
        margin: 0 0 10px;
        font-size: 18px;
    }

    .dashboard-card p {
        font-size: 14px;
        margin: 0 0 18px;
    }

    .card-link {
        color: #4169e1;
        font-weight: bold;
        font-size: 14px;
    }

    @media (max-width: 750px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .welcome-section {
            padding: 30px 24px;
        }
    }
</style>

<div class="welcome-section">
    <h1>Welcome to POS System!</h1>
    <p>
        Manage your customers and user accounts in one place.
        Access your account management tools below.
    </p>
</div>

<h2 class="section-title">Quick Navigation</h2>

<div class="dashboard-grid">

    <a href="{{ route('customers.index') }}" class="dashboard-card">
        <div class="card-icon">👥</div>
        <h3>Customer Accounts</h3>
        <p>View and manage registered customer information.</p>
        <span class="card-link">View Customers →</span>
    </a>

    <a href="{{ route('users.index') }}" class="dashboard-card">
        <div class="card-icon">👤</div>
        <h3>User Accounts</h3>
        <p>Manage system users and their account details.</p>
        <span class="card-link">View Users →</span>
    </a>

    <a href="{{ route('about') }}" class="dashboard-card">
        <div class="card-icon">ℹ️</div>
        <h3>About Us</h3>
        <p>Learn more about this Point of Sale application.</p>
        <span class="card-link">Learn More →</span>
    </a>

</div>

@endsection