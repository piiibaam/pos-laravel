@extends('layouts.app')

@section('title', 'User Accounts')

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

    .table-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #edf0f5;
        box-shadow: 0 4px 15px rgba(32,41,68,0.05);
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .table-heading h2 {
        margin: 0;
        font-size: 21px;
    }

    .add-button {
        background: #4169e1;
        color: white;
        padding: 11px 18px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .user-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 750px;
    }

    .user-table th {
        background: #202944;
        color: white;
        padding: 16px;
        text-align: left;
    }

    .user-table td {
        padding: 16px;
        border-bottom: 1px solid #edf0f5;
        vertical-align: middle;
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        display: block;
    }

    .actions {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .action-button {
        display: inline-block;
        padding: 8px 13px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 13px;
    }

    .view-button {
        background: #4169e1;
    }

    .edit-button {
        background: #64748b;
    }

    .delete-button {
        background: #dc4c4c;
    }

    .alert-success {
        background: #e5f7ec;
        color: #176b3a;
        padding: 14px 18px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .empty-state {
        text-align: center;
        color: #68738b;
        padding: 30px;
    }

    /* Delete Modal */

    .delete-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(20, 29, 51, 0.65);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .delete-modal.active {
        display: flex;
    }

    .delete-modal-content {
        background: white;
        width: 100%;
        max-width: 430px;
        padding: 32px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
        animation: modalAppear 0.2s ease;
    }

    @keyframes modalAppear {
        from {
            opacity: 0;
            transform: translateY(15px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .delete-icon {
        width: 65px;
        height: 65px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #fff0f0;
        color: #dc4c4c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
    }

    .delete-modal-content h2 {
        color: #202944;
        font-size: 23px;
        margin: 0 0 12px;
    }

    .delete-modal-content p {
        color: #68738b;
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .delete-modal-actions {
        display: flex;
        justify-content: center;
        gap: 12px;
    }

    .modal-cancel,
    .modal-delete {
        padding: 11px 22px;
        border: none;
        border-radius: 7px;
        font-size: 14px;
        cursor: pointer;
    }

    .modal-cancel {
        background: #edf0f5;
        color: #37415b;
    }

    .modal-delete {
        background: #dc4c4c;
        color: white;
    }

    .modal-cancel:hover {
        background: #dfe4ed;
    }

    .modal-delete:hover {
        background: #c93636;
    }

    @media(max-width: 650px) {
        .table-card {
            padding: 18px;
        }

        .page-header {
            padding: 25px;
        }

        .delete-modal-content {
            padding: 25px 20px;
        }
    }
</style>

<a href="{{ route('home') }}" class="btn back-link">
    ← Back to Home
</a>

<div class="page-header">
    <h1>User Accounts</h1>
    <p>Manage the registered users of the POS System.</p>
</div>

<div class="table-card">

    <div class="table-heading">
        <h2>User List</h2>

        <a href="{{ route('users.create') }}" class="add-button">
            + Add New User
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table class="user-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Avatar</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>

                        <td>
                            <img
                                src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/avatar-placeholder.svg') }}"
                                alt="{{ $user->full_name }}"
                                class="user-avatar"
                            >
                        </td>

                        <td>{{ $user->username }}</td>
                        <td>{{ $user->full_name }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('users.show', $user->id) }}"
                                   class="action-button view-button">
                                    View
                                </a>

                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="action-button edit-button">
                                    Edit
                                </a>

                                <button
                                    type="button"
                                    class="action-button delete-button"
                                    data-delete-url="{{ route('users.destroy', $user->id) }}"
                                    data-item-name="{{ $user->username }}"
                                    onclick="openDeleteModal(this)">
                                    Delete
                                </button>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<!-- Delete Confirmation Modal -->

<div class="delete-modal" id="deleteModal">
    <div class="delete-modal-content">

        <div class="delete-icon">
            🗑
        </div>

        <h2>Delete Confirmation</h2>

        <p>
            Are you sure you want to delete
            <strong id="deleteItemName"></strong>?
            This action cannot be undone.
        </p>

        <div class="delete-modal-actions">

            <button
                type="button"
                class="modal-cancel"
                onclick="closeDeleteModal()">
                Cancel
            </button>

            <button
                type="button"
                class="modal-delete"
                onclick="confirmDelete()">
                Yes, Delete
            </button>

        </div>

    </div>
</div>

<form id="deleteForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

<script>
    function openDeleteModal(button) {
        const modal = document.getElementById('deleteModal');
        const deleteForm = document.getElementById('deleteForm');
        const itemName = document.getElementById('deleteItemName');

        deleteForm.action = button.dataset.deleteUrl;
        itemName.textContent = button.dataset.itemName;

        modal.classList.add('active');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal')
            .classList.remove('active');
    }

    function confirmDelete() {
        document.getElementById('deleteForm').submit();
    }

    document.getElementById('deleteModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeDeleteModal();
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>

@endsection