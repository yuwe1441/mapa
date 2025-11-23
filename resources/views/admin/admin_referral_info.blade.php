@extends('layouts.main')

@section('title', 'Referral Info - WCPU Admin')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_referral_info.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush

    <!-- Top Header -->
    <header class="top-header">
        <div class="header-left">
            <h2>Referral Info</h2>
        </div>
        <div class="header-right">
            @include('components.admin-notifications')
            <div class="user-menu">
                <div class="user-info" style="margin-top: -25px;">
                    <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile/Tablet Page Title -->
    <h2 class="page-title-mobile">Referral Info</h2>
    
    <div class="container">
        <!-- Header Card -->
        <div class="card-container">
            <div class="page-title">
                <h2><i class="fas fa-envelope"></i>Email Recipients Management</h2>
                <p class="subtitle">Manage referral email recipients for case reports</p>
            </div>
            
            <!-- Add New Recipient Button -->
            <div class="action-buttons">
                <button id="addRecipientBtn" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add New Recipient
                </button>
            </div>
        </div>

        <!-- Recipients Table -->
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fas fa-users"></i>Recipients List</h3>
                <div class="table-controls">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search recipients...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table id="recipientsTable" class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recipients as $recipient)
                        <tr data-id="{{ $recipient->id }}">
                            <td>{{ $recipient->name }}</td>
                            <td>{{ $recipient->email }}</td>
                            <td>{{ $recipient->role ?? 'N/A' }}</td>
                            <td>
                                <span class="status-badge {{ $recipient->active ? 'active' : 'inactive' }}">
                                    {{ $recipient->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>{{ $recipient->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action edit-btn" data-id="{{ $recipient->id }}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action toggle-btn" data-id="{{ $recipient->id }}" title="Toggle Status">
                                        <i class="fas fa-{{ $recipient->active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>
                                    <button class="btn-action delete-btn" data-id="{{ $recipient->id }}" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="no-data">
                                <i class="fas fa-inbox"></i>
                                <p>No recipients found</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="recipientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Recipient</h3>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form id="recipientForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="recipientName">Name <span class="required">*</span></label>
                        <input type="text" id="recipientName" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="recipientEmail">Email <span class="required">*</span></label>
                        <input type="email" id="recipientEmail" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="recipientRole">Role</label>
                        <input type="text" id="recipientRole" name="role" class="form-control" placeholder="e.g., Manager, Officer, etc.">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Recipient</button>
                </div>
            </form>
        </div>
    </div>

@push('scripts')
<script src="{{ asset('js/admin_referral_info.js') }}"></script>
@endpush

@endsection
