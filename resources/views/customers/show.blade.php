@extends('layouts.app')

@section('title', 'Customer Details')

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

    .details-card {
        background: white;
        max-width: 850px;
        margin: 0 auto;
        padding: 30px;
        border-radius: 12px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(32,41,68,0.05);
    }

    .details-card h2 {
        color: #202944;
        font-size: 21px;
        margin: 0 0 20px;
    }

    .details-table {
        width: 100%;
        border-collapse: collapse;
    }

    .details-table th {
        width: 35%;
        background: #f3f5fb;
        color: #37415b;
        padding: 16px;
        text-align: left;
    }

    .details-table td {
        padding: 16px;
        color: #59647c;
        border-bottom: 1px solid #edf0f5;
    }

    .details-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .edit-button {
        background: #4169e1;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
    }

    .back-button {
        background: #64748b;
        color: white;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
    }

    @media(max-width: 600px) {
        .details-card {
            padding: 18px;
        }

        .details-table th,
        .details-table td {
            padding: 12px 9px;
            font-size: 13px;
        }
    }
</style>

<a href="{{ route('customers.index') }}" class="btn back-link">
    ← Back to Customers
</a>

<div class="page-header">
    <h1>Customer Details</h1>
    <p>View the registered customer's information.</p>
</div>

<div class="details-card">

    <h2>Customer Information</h2>

    <table class="details-table">
        <tbody>
            <tr>
                <th>Customer ID</th>
                <td>{{ $customer->id }}</td>
            </tr>

            <tr>
                <th>Full Name</th>
                <td>{{ $customer->full_name }}</td>
            </tr>

            <tr>
                <th>Email Address</th>
                <td>{{ $customer->email ?? 'N/A' }}</td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td>{{ $customer->phone ?? 'N/A' }}</td>
            </tr>
        </tbody>
    </table>

    <div class="details-actions">
        <a href="{{ route('customers.edit', $customer->id) }}" class="edit-button">
            Edit Customer
        </a>

        <a href="{{ route('customers.index') }}" class="back-button">
            Back to Customers
        </a>
    </div>

</div>

@endsection