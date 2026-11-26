@extends('layouts.app')

@section('title', 'About Us')

@section('content')

<style>
    .page-header {
        background: linear-gradient(120deg, #202944, #4169e1);
        padding: 35px;
        border-radius: 14px;
        margin-bottom: 25px;
        color: white;
    }

    .page-header h1 {
        color: white;
        font-size: 30px;
        margin: 0 0 10px;
    }

    .page-header p {
        color: #e1e8ff;
        margin: 0;
    }

    .about-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 22px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(32,41,68,0.05);
    }

    .about-card h2 {
        margin-top: 0;
        font-size: 21px;
    }

    .about-card p {
        line-height: 1.8;
    }

    .feature-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .feature-item {
        background: #f4f6fb;
        padding: 18px;
        border-radius: 9px;
        color: #37415b;
        font-size: 14px;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
    }

    @media(max-width: 650px) {
        .feature-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<a href="{{ route('home') }}" class="btn back-link">← Back to Home</a>

<div class="page-header">
    <h1>About Our POS System</h1>
    <p>A simple and organized way to manage customer and user accounts.</p>
</div>

<div class="about-card">
    <h2>Who We Are</h2>

    <p>
        Our Point of Sale (POS) System is designed to make
        managing customer and user account information easier.
    </p>

    <p>
        This application provides a simple and organized
        interface for viewing and managing account records.
    </p>
</div>

<div class="about-card">
    <h2>Our Features</h2>

    <div class="feature-grid">
        <div class="feature-item">👥 &nbsp; View customer account information</div>
        <div class="feature-item">👤 &nbsp; View user account information</div>
        <div class="feature-item">🔗 &nbsp; Navigate between different pages</div>
        <div class="feature-item">📋 &nbsp; Organized account management</div>
    </div>
</div>

@endsection