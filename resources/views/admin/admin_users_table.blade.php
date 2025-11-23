@extends('layouts.main')

@section('title', 'Users Table - WCPU Admin')

@section('content')
@push('styles')
<style>
    .search-box {
        position: relative;
    }
    #clear-search {
        display: none;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 4px 8px;
        transition: color 0.2s;
    }
    #clear-search:hover {
        color: #dc3545;
    }
    #user-search:not(:placeholder-shown) + #clear-search {
        display: block;
    }
</style>
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin_users_table.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
<link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
<style>
    /* Mobile Card View */
    @media (max-width: 768px) {
        #users-table {
            display: none; /* Hide table on mobile */
        }
        
        .user-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 15px;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .user-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .user-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .user-card-main {
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .user-avatar i {
            font-size: 22px;
            color: #6a1b9a;
        }
        
        .user-info {
            flex-grow: 1;
        }
        
        .user-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
            font-size: 1rem;
        }
        
        .user-email {
            font-size: 0.85rem;
            color: #6c757d;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .user-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 5px;
        }
        
        .status-active {
            background-color: #e6f7e6;
            color: #2e7d32;
        }
        
        .status-inactive {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .view-details-btn {
            background: none;
            border: none;
            color: #6a1b9a;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .view-details-btn:hover {
            background-color: rgba(106, 27, 154, 0.1);
        }
        
        .user-details {
            padding: 0 15px 15px 15px;
            display: none;
            border-top: 1px solid #f0f0f0;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
        
        .detail-label {
            font-weight: 500;
            color: #6c757d;
            width: 100px;
            flex-shrink: 0;
        }
        
        .detail-value {
            color: #333;
            flex-grow: 1;
        }
        
        .card-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #eee;
        }
        
        .action-btn {
            background: none;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        
        .action-btn.view {
            color: #6a1b9a;
            border-color: #d1c4e9;
        }
        
        .action-btn.view:hover {
            background-color: #f3e5f5;
        }
        
        .action-btn.delete {
            color: #d32f2f;
            border-color: #ffcdd2;
        }
        
        .action-btn.delete:hover {
            background-color: #ffebee;
        }
        
        .rotate-icon {
            transition: transform 0.3s ease;
        }
        
        .rotate-180 {
            transform: rotate(180deg);
        }
    }
    
    /* Desktop Table View */
    @media (min-width: 769px) {
        #users-mobile {
            display: none;
        }
    }
</style>
@endpush
    

<!-- Main Content -->
    <!-- Fixed Header -->
    <header class="top-header">
        <div class="header-left">
            <h2>Users Table</h2>
        </div>
        <div class="header-right">
            @include('components.admin-notifications')
            <div class="user-menu">
                <div class="user-info" style="margin-top: -8px;">
                    <span class="user-name" >{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>
    
    <div style="background: white; padding: 28px 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-top: 20px;">
        <!-- Search and Filter Section -->
        <form id="searchForm" method="GET" action="{{ route('admin.users.index') }}" class="search-filter-container" style="display: flex; gap: 10px; margin-bottom: 15px; flex-wrap: wrap; align-items: flex-start;">
                <!-- Search Box -->
                <div class="search-box" style="flex: 1 1 0px; min-width: 250px; position: relative;">
                    <input
                        type="text"
                        name="search"
                        id="user-search"
                        placeholder="Search by name or email..."
                        value="{{ request('search') }}"
                        style="width: 100%; padding: 12px 45px 12px 45px; border: 1px solid #ced4da; border-radius: 4px; font-size: 0.9rem; background-color: #fff; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 16 16\' fill=\'%236c757d\'%3e%3cpath d=\'M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z\'/%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: 15px center; background-size: 16px 16px;"
                        autocomplete="off"
                    >
                    @if(request('search'))
                    <button type="button" id="clear-search" style="display: block;">
                        <i class="fas fa-times"></i>
                    </button>
                    @else
                    <button type="button" id="clear-search" style="display: none;">
                        <i class="fas fa-times"></i>
                    </button>
                    @endif
                </div>
            </form>
    
    
    <!-- Scrollable Content -->
    <!-- Users Table -->
    <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; max-height: calc(100vh - 220px); margin: 0 20px 20px 20px;">
            <div style="overflow-y: auto; flex: 1; padding: 0;">
                <!-- Desktop Table View -->
                <table id="users-table" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
                    <thead style="background-color: #6a1b9a; color: white;">
                        <tr>
                            <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 25%;">User</th>
                            <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 25%;">Username</th>
                            <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 15%;">Position</th>
                            <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 15%;">Department</th>
                            <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 10%;">Status</th>
                            <th style="padding: 15px 20px; text-align: right; font-weight: 500; font-size: 0.9rem; width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body" style="font-size: 0.9rem; color: #333;">
                        @forelse($users as $user)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.backgroundColor='#fff'">
                            <td style="padding: 15px 20px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                        <i class="fas fa-user" style="font-size: 18px; color: #6a1b9a;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #333; font-size: 0.95rem;">{{ $user->first_name }} {{ $user->last_name }}</div>
                                        <div style="font-size: 0.8rem; color: #6c757d; margin-top: 2px;">ID: {{ strtoupper(substr($user->department, 0, 3)) }}-{{ $user->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 15px 20px; color: #495057;">{{ $user->email }}</td>
                            <td style="padding: 15px 20px; color: #495057;">
                                @if($user->position)
                                    <span style="font-weight: 500;">{{ $user->position }}</span>
                                @else
                                    <span style="color: #6c757d; font-style: italic;">Not specified</span>
                                @endif
                            </td>
                            <td style="padding: 15px 20px; color: #495057;">{{ $user->department ?? 'N/A' }}</td>
                            <td style="padding: 15px 20px; text-align: center;">
                                @if($user->is_active)
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 500; background-color: #e6f7e6; color: #2e7d32;">Active</span>
                                @else
                                    <span style="display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 500; background-color: #ffebee; color: #c62828;">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: flex-end;">
                                    <button type="button" class="action-btn view-btn" title="View Information" data-user-id="{{ $user->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <form id="archiveForm{{ $user->id }}" class="d-inline">
                                        @csrf
                                        <button type="button" class="action-btn delete-btn archive-user" title="Archive User" data-user-id="{{ $user->id }}">
                                            <i class="fas fa-archive"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <!-- Mobile Card View -->
                <div id="users-mobile">
                    @forelse($users as $user)
                    <div class="user-card">
                        <div class="user-card-header">
                            <div class="user-status {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </div>
                            <div class="user-id">ID: {{ strtoupper(substr($user->department, 0, 3)) }}-{{ $user->id }}</div>
                        </div>
                        <div class="user-card-main">
                            <div style="display: flex; align-items: center; flex-grow: 1; min-width: 0;">
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="user-info">
                                    <div class="user-name">{{ $user->first_name }} {{ $user->last_name }}</div>
                                    <span class="user-email" title="{{ $user->email }}">{{ $user->email }}</span>
                                </div>
                            </div>
                            <button class="view-details-btn" data-user-id="{{ $user->id }}">
                                <span>View</span>
                                <i class="fas fa-chevron-down rotate-icon"></i>
                            </button>
                        </div>
                        <div class="user-details" id="user-details-{{ $user->id }}">
                            <div class="detail-row">
                                <div class="detail-label">Position:</div>
                                <div class="detail-value">{{ $user->position ?? 'Not specified' }}</div>
                            </div>
                            <div class="detail-row">
                                <div class="detail-label">Department:</div>
                                <div class="detail-value">{{ $user->department ?? 'N/A' }}</div>
                            </div>
                            <div class="card-actions">
                                <button type="button" class="action-btn view" title="View Information" data-user-id="{{ $user->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="action-btn delete archive-user" title="Archive User" data-user-id="{{ $user->id }}">
                                    <i class="fas fa-archive"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div style="text-align: center; padding: 20px; color: #6c757d;">
                        No users found.
                    </div>
                    @endforelse
                </div>
            </div>
            <!-- Pagination -->
            <div class="pagination-container">
                <div>
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                </div>
                <div class="pagination">
                    @if ($users->onFirstPage())
                        <span style="padding: 6px 12px; background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; border-radius: 4px; cursor: not-allowed;">Previous</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" style="padding: 6px 12px; background: white; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 4px; text-decoration: none; transition: all 0.2s;">Previous</a>
                    @endif

                    @php
                        $start = max(1, $users->currentPage() - 2);
                        $end = min($users->lastPage(), $start + 4);
                        $start = max(1, $end - 4);
                    @endphp

                    @if($start > 1)
                        <a href="{{ $users->url(1) }}" style="padding: 6px 12px; background: white; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 4px; text-decoration: none; transition: all 0.2s;">1</a>
                        @if($start > 2)
                            <span style="padding: 6px 12px;">...</span>
                        @endif
                    @endif

                    @for ($i = $start; $i <= $end; $i++)
                        @if ($i == $users->currentPage())
                            <span style="padding: 6px 12px; background: #6a1b9a; color: white; border: 1px solid #6a1b9a; border-radius: 4px; display: inline-block;">{{ $i }}</span>
                        @else
                            <a href="{{ $users->url($i) }}" style="padding: 6px 12px; background: white; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 4px; text-decoration: none; transition: all 0.2s;">{{ $i }}</a>
                        @endif
                    @endfor

                    @if($end < $users->lastPage())
                        @if($end < $users->lastPage() - 1)
                            <span style="padding: 6px 12px;">...</span>
                        @endif
                        <a href="{{ $users->url($users->lastPage()) }}" style="padding: 6px 12px; background: white; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 4px; text-decoration: none; transition: all 0.2s;">{{ $users->lastPage() }}</a>
                    @endif

                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" style="padding: 6px 12px; background: white; color: #6a1b9a; border: 1px solid #6a1b9a; border-radius: 4px; text-decoration: none; transition: all 0.2s;">Next</a>
                    @else
                        <span style="padding: 6px 12px; background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; border-radius: 4px; cursor: not-allowed;">Next</span>
                    @endif
                </div>
            </div>
        </div>
        
      



<!-- User Info Modal -->
<div id="userInfoModal" class="modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px);">
    <div class="modal-content" style="background: white; margin: 5% auto; padding: 0; border-radius: 12px; max-width: 600px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.15); overflow: hidden; z-index: 10000;">
        <!-- Modal Header -->
        <div style="background: #6a1b9a; padding: 20px 30px; color: white;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-user-circle" style="font-size: 1.6rem;"></i>
                <span id="modalUserName">User Details</span>
            </h3>
            <span class="close-modal" style="position: absolute; top: 20px; right: 25px; font-size: 28px; font-weight: bold; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">&times;</span>
        </div>
        
        <!-- Loading State -->
        <div id="modalLoading" style="text-align: center; padding: 40px 0; display: none;">
            <div style="width: 40px; height: 40px; margin: 0 auto 15px; border: 4px solid #f3f3f3; border-top: 4px solid #6a1b9a; border-radius: 50%; animation: spin 1s linear infinite;"></div>
            <p style="color: #6a1b9a; font-weight: 500;">Loading user details...</p>
        </div>
        
        <!-- Content -->
        <div id="modalContent" style="padding: 25px 30px;">
            <form id="userEditForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="editUserId" name="id" value="">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">First Name</div>
                        <div id="modalFirstName" style="font-weight: 500; color: #343a40;"></div>
                        <input type="text" name="first_name" id="editFirstName" class="form-control edit-input" style="display: none;" disabled>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Last Name</div>
                        <div id="modalLastName" style="font-weight: 500; color: #343a40;"></div>
                        <input type="text" name="last_name" id="editLastName" class="form-control edit-input" style="display: none;" disabled>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Username</div>
                        <div id="modalEmail" style="font-weight: 500; color: #343a40; word-break: break-all;"></div>
                        <input name="username" id="editEmail" class="form-control edit-input" style="display: none;" disabled placeholder="Enter username or email">
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Position</div>
                        <div id="modalPosition" style="font-weight: 500; color: #343a40;"></div>
                        <input type="text" name="position" id="editPosition" class="form-control edit-input" style="display: none;" disabled>
                    </div>
                    <div>
                        <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Department</div>
                        <div id="modalDepartment" style="font-weight: 500; color: #343a40;"></div>
                        <input type="text" name="department" id="editDepartment" class="form-control edit-input" style="display: none;" disabled>
                    </div>
            </div>
            
            <!-- Activity Section -->
            <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; margin-top: 20px;">
                <h4 style="font-size: 0.95rem; color: #6c757d; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-history"></i>
                    <span>Activity</span>
                </h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <div style="font-size: 0.8rem; color: #6c757d; margin-bottom: 4px;">Last Login</div>
                        <div id="modalLastLogin" style="font-size: 0.9rem; font-weight: 500; color: #343a40;">-</div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: #6c757d; margin-bottom: 4px;">User ID</div>
                        <div id="modalUserId" style="font-size: 0.9rem; font-weight: 500; color: #343a40;">-</div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: #6c757d; margin-bottom: 4px;">Status</div>
                        <div id="modalStatus" style="font-size: 0.9rem; font-weight: 500;">
                            <span style="background: #e6f7e6; color: #2e7d32; padding: 2px 8px; border-radius: 12px; font-size: 0.8rem;">Active</span>
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: #6c757d; margin-bottom: 4px;">Member Since</div>
                        <div id="modalCreatedAt" style="font-size: 0.9rem; font-weight: 500; color: #343a40;">-</div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #eee;">
                <button type="button" class="close-btn" style="background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8f9fa'">
                    Close
                </button>
                <button type="button" id="cancelEditBtn" style="display: none; background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: all 0.2s;" onmouseover="this.style.background='#e9ecef'" onmouseout="this.style.background='#f8f9fa'">
                    Cancel
                </button>
                <button type="submit" id="saveUserBtn" style="display: none; background: #28a745; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#218838'" onmouseout="this.style.backgroundColor='#28a745'">
                    <i class="fas fa-save" style="margin-right: 6px;"></i> Save Changes
                </button>
                <button type="button" id="editUserBtn" style="background: #6a1b9a; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#5a1596'" onmouseout="this.style.backgroundColor='#6a1b9a'">
                    <i class="fas fa-edit" style="margin-right: 6px;"></i> Edit User
                </button>
                <!-- Change Password Button (only visible in edit mode) -->
                <button type="button" id="changePasswordBtn" style="display: none; background: #007bff; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#0069d9'" onmouseout="this.style.backgroundColor='#007bff'">
                    <i class="fas fa-lock" style="margin-right: 6px;"></i> Change Password
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div id="changePasswordModal" class="modal" style="display: none; position: fixed; z-index: 10001; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content" style="background: white; margin: 8% auto; padding: 0; border-radius: 12px; max-width: 400px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.18); overflow: hidden;">
        <!-- Match header color to user details modal -->
        <div style="background: #6a1b9a; padding: 20px 30px; color: white; border-radius: 12px 12px 0 0;">
            <h3 style="margin: 0; font-size: 1.2rem; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-lock"></i>
                <span>Change Password</span>
            </h3>
            <span class="close-modal" id="closeChangePasswordModal" style="position: absolute; top: 20px; right: 25px; font-size: 26px; font-weight: bold; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.2s;">&times;</span>
        </div>
        <!-- Add padding to the form container -->
        <div style="padding: 28px 30px 24px 30px;">
            <form id="changePasswordForm">
                @csrf
                <input type="hidden" id="changePasswordUserId" name="id" value="">
                <div style="margin-bottom: 18px; position: relative;">
                    <label for="newPassword" style="font-weight: 500; color: #6c757d; margin-bottom: 6px; display: block;">New Password</label>
                    <input type="password" id="newPassword" name="password" class="form-control" style="width: 100%; padding: 8px 38px 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1rem;" required>
                    <button type="button" id="toggleNewPassword" style="position: absolute; right: 8px; top: 38px; background: none; border: none; cursor: pointer; color: #6a1b9a; font-size: 1.1rem; padding: 0;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div style="margin-bottom: 18px; position: relative;">
                    <label for="confirmPassword" style="font-weight: 500; color: #6c757d; margin-bottom: 6px; display: block;">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="password_confirmation" class="form-control" style="width: 100%; padding: 8px 38px 8px 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1rem;" required>
                    <button type="button" id="toggleConfirmPassword" style="position: absolute; right: 8px; top: 38px; background: none; border: none; cursor: pointer; color: #6a1b9a; font-size: 1.1rem; padding: 0;">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div id="changePasswordError" style="color: #dc3545; font-size: 0.95rem; margin-bottom: 10px; display: none;"></div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" id="cancelChangePasswordBtn" style="background: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; padding: 8px 18px; border-radius: 6px; cursor: pointer; font-weight: 500;">Cancel</button>
                    <button type="submit" id="saveChangePasswordBtn" style="background: #6a1b9a; color: white; border: none; padding: 8px 18px; border-radius: 6px; cursor: pointer; font-weight: 500;">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .edit-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background-color: #fff;
        color: #1f2937;
        font-size: 0.9rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    .edit-input:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
    }
    
    .edit-input:disabled {
        background-color: #f3f4f6;
        cursor: not-allowed;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Responsive adjustments */
    @media (max-width: 640px) {
        .modal-content {
            margin: 10% 15px !important;
            width: auto !important;
        }
        #modalContent > div:first-child {
            grid-template-columns: 1fr !important;
        }
    }
</style>

@push('styles')
<style>
    .search-button:hover {
        background: #5a1585 !important;
    }
    .search-box {
        position: relative;
    }
    #clear-search {
        display: none;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #6c757d;
        cursor: pointer;
        padding: 4px 8px;
        transition: color 0.2s;
    }
    #clear-search:hover {
        color: #dc3545;
    }
    #user-search:not(:placeholder-shown) + #clear-search {
        display: block;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('user-search');
        const clearSearchBtn = document.getElementById('clear-search');
        
        // Toggle clear button based on input
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    if (clearSearchBtn) clearSearchBtn.style.display = 'block';
                } else {
                    if (clearSearchBtn) clearSearchBtn.style.display = 'none';
                }
            });
            
            // Clear search
            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    searchForm.submit();
                });
            }
        }
        
        // Toggle user details on mobile
        document.querySelectorAll('.view-details-btn').forEach(button => {
            button.addEventListener('click', function() {
                const userId = this.getAttribute('data-user-id');
                const details = document.getElementById(`user-details-${userId}`);
                const icon = this.querySelector('i');
                
                // Toggle the details
                if (details.style.display === 'block') {
                    details.style.display = 'none';
                    icon.classList.remove('rotate-180');
                    this.querySelector('span').textContent = 'View';
                } else {
                    // Close any other open details
                    document.querySelectorAll('.user-details').forEach(detail => {
                        if (detail.id !== `user-details-${userId}`) {
                            detail.style.display = 'none';
                            const btn = detail.previousElementSibling.querySelector('.view-details-btn');
                            if (btn) {
                                btn.querySelector('i').classList.remove('rotate-180');
                                btn.querySelector('span').textContent = 'View';
                            }
                        }
                    });
                    
                    details.style.display = 'block';
                    icon.classList.add('rotate-180');
                    this.querySelector('span').textContent = 'Hide';
                    
                    // Scroll to show the details if needed
                    details.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            });
        });

        // Handle view button in mobile card
        document.querySelectorAll('.card-actions .view').forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const userId = this.getAttribute('data-user-id');
                // Trigger the same modal as desktop view
                const viewBtn = document.querySelector(`.view-btn[data-user-id="${userId}"]`);
                if (viewBtn) viewBtn.click();
            });
        });

        // Handle archive button in mobile card
        document.querySelectorAll('.card-actions .archive-user').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const userId = this.getAttribute('data-user-id');
                // Trigger the same archive action as desktop view
                const archiveBtn = document.querySelector(`.archive-user[data-user-id="${userId}"]`);
                if (archiveBtn) archiveBtn.click();
            });
        });
    });
</script>
<script src="{{ asset('js/case-number.js') }}"></script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script src="{{ asset('js/admin_users_table.js') }}"></script>
@endpush

@push('scripts')
<script>
    // Custom confirmation modal for archive (delete) button
    window.showConfirm = function(title, message, type = 'confirm') {
        return new Promise((resolve) => {
            // If you have a custom modal in your layout, use it here
            let modal = document.getElementById('confirmModal');
            if (!modal) {
                // fallback to browser confirm
                resolve(window.confirm(message));
                return;
            }
            const confirmHeader = modal.querySelector('.modal-header');
            const confirmTitle = modal.querySelector('#confirmTitle');
            const confirmMessage = modal.querySelector('#confirmMessage');
            const confirmIcon = modal.querySelector('#confirmIcon');
            const confirmOk = modal.querySelector('#confirmOk');
            const confirmCancel = modal.querySelector('#confirmCancel');
            const confirmClose = modal.querySelector('.close-modal');

            confirmTitle.innerHTML = `<i class="fas fa-${type === 'delete' ? 'exclamation-triangle' : 'question-circle'}" style="margin-right: 8px;"></i>${title}`;
            confirmMessage.textContent = message;
            if (confirmIcon) confirmIcon.className = `fas fa-${type === 'delete' ? 'exclamation-triangle' : 'question-circle'}`;
            if (confirmHeader) confirmHeader.style.background = (type === 'delete') ? '#dc3545' : '#6a1b9a';
            confirmOk.textContent = (type === 'delete') ? 'Archive' : 'Confirm';
            confirmOk.style.background = (type === 'delete') ? '#dc3545' : '#4a148c';
            confirmOk.style.color = '#fff';

            modal.style.display = 'flex';
            void modal.offsetHeight;
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Remove previous handlers
            confirmOk.onclick = null;
            confirmCancel.onclick = null;
            confirmClose.onclick = null;
            modal.onclick = null;

            // Handlers
            const closeHandler = () => {
                modal.classList.remove('show');
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                    resolve(false);
                }, 200);
            };
            const okHandler = () => {
                modal.classList.remove('show');
                setTimeout(() => {
                    modal.style.display = 'none';
                    document.body.style.overflow = '';
                    resolve(true);
                }, 200);
            };
            confirmOk.onclick = okHandler;
            confirmCancel.onclick = closeHandler;
            confirmClose.onclick = closeHandler;
            modal.onclick = (e) => { if (e.target === modal) closeHandler(); };
            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    closeHandler();
                    document.removeEventListener('keydown', escHandler);
                }
            });
        });
    }

    // Archive (delete) confirmation for desktop and mobile
    document.addEventListener('click', async function(e) {
        const archiveBtn = e.target.closest('.archive-user');
        if (archiveBtn) {
            e.preventDefault();
            const userId = archiveBtn.dataset.userId;
            const row = archiveBtn.closest('tr');
            const userName = row ? row.querySelector('.user-name')?.textContent?.trim() : '';
            const confirmed = await showConfirm(
                'Archive User',
                `Are you sure you want to archive${userName ? ' ' + userName : ''}? This user will be moved to the archived users list.`,
                'delete'
            );
            if (!confirmed) return;

            // Submit the archive form via AJAX or fallback to form submit
            const form = archiveBtn.closest('form');
            if (form && form.action) {
                // AJAX request (optional, fallback to form.submit())
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (row) row.remove();
                        if (window.notify) window.notify.success('User archived successfully.', 2000);
                        else alert('User archived successfully.');
                        setTimeout(() => window.location.reload(), 800);
                    } else {
                        if (window.notify) window.notify.error(data.message || 'Failed to archive user.', 3000);
                        else alert(data.message || 'Failed to archive user.');
                    }
                })
                .catch(() => {
                    if (window.notify) window.notify.error('An error occurred while archiving the user.', 3000);
                    else alert('An error occurred while archiving the user.');
                });
            } else if (form) {
                form.submit();
            }
        }
    });

    // Remove any previous archive handler
    if (window._archiveUserHandler) {
        document.removeEventListener('click', window._archiveUserHandler, true);
    }

    // Only one custom confirmation modal function
    window.showConfirm = function(title, message, type = 'confirm') {
        return new Promise((resolve) => {
            const confirmModal = document.getElementById('confirmModal');
            if (!confirmModal) {
                resolve(true);
                return;
            }
            const confirmHeader = document.getElementById('confirmHeader');
            const confirmTitle = document.getElementById('confirmTitle');
            const confirmMessage = document.getElementById('confirmMessage');
            const confirmIcon = document.getElementById('confirmIcon');
            const confirmOk = document.getElementById('confirmOk');
            const confirmCancel = document.getElementById('confirmCancel');
            const confirmClose = document.getElementById('confirmClose');

            confirmTitle.innerHTML = `<i class="fas fa-${type === 'delete' ? 'exclamation-triangle' : 'question-circle'}" style="margin-right: 8px;"></i>${title}`;
            confirmMessage.textContent = message;
            if (confirmIcon) confirmIcon.className = `fas fa-${type === 'delete' ? 'exclamation-triangle' : 'question-circle'}`;
            if (confirmHeader) confirmHeader.style.background = (type === 'delete') ? '#dc3545' : '#6a1b9a';
            confirmOk.textContent = (type === 'delete') ? 'Archive' : 'Confirm';
            confirmOk.style.background = (type === 'delete') ? '#dc3545' : '#4a148c';
            confirmOk.style.color = '#fff';

            confirmModal.style.display = 'flex';
            void confirmModal.offsetHeight;
            confirmModal.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Remove previous handlers
            confirmOk.onclick = null;
            confirmCancel.onclick = null;
            confirmClose.onclick = null;
            confirmModal.onclick = null;

            // Handlers
            const closeHandler = () => {
                confirmModal.classList.remove('show');
                setTimeout(() => {
                    confirmModal.style.display = 'none';
                    document.body.style.overflow = '';
                    resolve(false);
                }, 200);
            };
            const okHandler = (e) => {
                if (e) e.stopPropagation();
                confirmModal.classList.remove('show');
                setTimeout(() => {
                    confirmModal.style.display = 'none';
                    document.body.style.overflow = '';
                    resolve(true);
                }, 200);
            };
            confirmOk.onclick = okHandler;
            confirmCancel.onclick = closeHandler;
            confirmClose.onclick = closeHandler;
            confirmModal.onclick = (e) => { if (e.target === confirmModal) closeHandler(); };
            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    closeHandler();
                    document.removeEventListener('keydown', escHandler);
                }
            }, { once: true });
        });
    };

    // Remove any previous archive handler
    if (window._archiveUserHandler) {
        document.removeEventListener('click', window._archiveUserHandler, true);
    }
    window._archiveUserHandler = async function(e) {
        const archiveBtn = e.target.closest('.archive-user');
        if (archiveBtn) {
            e.preventDefault();
            e.stopImmediatePropagation();

            const userId = archiveBtn.dataset.userId;
            // Find the correct row for both desktop and mobile
            let row = archiveBtn.closest('tr');
            if (!row) {
                // Try to find the user-card for mobile
                row = archiveBtn.closest('.user-card');
            }
            let userName = '';
            if (row) {
                const nameEl = row.querySelector('.user-name');
                userName = nameEl ? nameEl.textContent.trim() : '';
            }

            const confirmed = await window.showConfirm(
                'Archive User',
                `Are you sure you want to archive${userName ? ' ' + userName : ''}? This user will be moved to the archived users list.`,
                'delete'
            );
            if (!confirmed) return;

            // Find the form and ensure it has an action attribute
            const form = archiveBtn.closest('form');
            let actionUrl = '';
            if (form && form.action && !form.action.endsWith('/admin/users')) {
                actionUrl = form.action;
            } else if (userId) {
                // Use the correct endpoint for archiving
                actionUrl = `/admin/users/${userId}/archive`;
            }

            let response = null;
            let data = null;
            try {
                response = await fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'Accept': 'application/json'
                    },
                    body: form ? new FormData(form) : undefined
                });
                data = await response.json();
            } catch (err) {
                data = null;
            }

            if (data && data.success) {
                if (row) row.remove();
                if (window.notify) window.notify.success('User archived successfully.', 2000);
                else alert('User archived successfully.');
                setTimeout(() => window.location.reload(), 800);
            } else {
                let msg = (data && data.message) || 'Failed to archive user. Please check your backend route.';
                msg += '\nTried endpoint:\n' + actionUrl;
                if (window.notify) window.notify.error(msg, 5000);
                else alert(msg);
            }
        }
    };
    document.addEventListener('click', window._archiveUserHandler, true);

    // Show/hide Change Password button based on edit mode
    function toggleEditMode(edit) {
        const formControls = document.querySelectorAll('#modalContent .edit-input');
        const viewFields = document.querySelectorAll('#modalContent [id^="modal"]');
        const editUserBtn = document.getElementById('editUserBtn');
        const saveUserBtn = document.getElementById('saveUserBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const changePasswordBtn = document.getElementById('changePasswordBtn');

        formControls.forEach(control => {
            control.style.display = edit ? 'block' : 'none';
            control.disabled = !edit;
        });

        viewFields.forEach(field => {
            field.style.display = edit ? 'none' : 'block';
        });

        editUserBtn.style.display = edit ? 'none' : 'inline-block';
        saveUserBtn.style.display = edit ? 'inline-block' : 'none';
        cancelEditBtn.style.display = edit ? 'inline-block' : 'none';
        changePasswordBtn.style.display = edit ? 'inline-block' : 'none';
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initial setup - hide all edit inputs and show view fields
        toggleEditMode(false);

        // Edit user button click
        document.getElementById('editUserBtn').addEventListener('click', function() {
            toggleEditMode(true);
        });

        // Cancel edit button click
        document.getElementById('cancelEditBtn').addEventListener('click', function() {
            toggleEditMode(false);
        });

        // Save user button click - submit the form
        document.getElementById('saveUserBtn').addEventListener('click', function() {
            const form = document.getElementById('userEditForm');
            form.submit();
        });

        // Remove redirect, open modal instead
        document.getElementById('changePasswordBtn').addEventListener('click', function() {
            const userId = document.getElementById('editUserId').value;
            if (userId) {
                document.getElementById('changePasswordUserId').value = userId;
            }
            document.getElementById('changePasswordModal').style.display = 'block';
            document.getElementById('changePasswordError').style.display = 'none';
            var changePasswordForm = document.getElementById('changePasswordForm');
            if (changePasswordForm) changePasswordForm.reset();
        });

        // Change Password Modal logic
        var changePasswordBtn = document.getElementById('changePasswordBtn');
        var changePasswordModal = document.getElementById('changePasswordModal');
        var userInfoModal = document.getElementById('userInfoModal');
        var changePasswordUserId = document.getElementById('changePasswordUserId');
        var editUserId = document.getElementById('editUserId');
        var changePasswordError = document.getElementById('changePasswordError');
        var changePasswordForm = document.getElementById('changePasswordForm');
        var closeChangePasswordModal = document.getElementById('closeChangePasswordModal');
        var cancelChangePasswordBtn = document.getElementById('cancelChangePasswordBtn');
        var newPasswordInput = document.getElementById('newPassword');
        var confirmPasswordInput = document.getElementById('confirmPassword');

        // Show change password modal
        if (changePasswordBtn) {
            changePasswordBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                // Show the change password modal
                if (editUserId && changePasswordUserId) {
                    changePasswordUserId.value = editUserId.value;
                }
                if (changePasswordModal) {
                    changePasswordModal.style.display = 'flex'; // Use 'flex' for modal
                    changePasswordModal.classList.add('show');  // Add show class for animation
                }
                if (changePasswordError) changePasswordError.style.display = 'none';
                if (changePasswordForm) changePasswordForm.reset();
                // Optionally hide the user info modal if you want only one modal visible
                if (userInfoModal) userInfoModal.style.display = 'none';
            });
        }

        // Close change password modal
        if (closeChangePasswordModal) {
            closeChangePasswordModal.onclick = function() {
                changePasswordModal.style.display = 'none';
            };
        }
        
        if (cancelChangePasswordBtn) {
            cancelChangePasswordBtn.onclick = function() {
                changePasswordModal.style.display = 'none';
            };
        }
        
        window.addEventListener('click', function(event) {
            if (event.target === changePasswordModal) {
                changePasswordModal.style.display = 'none';
            }
        });

        // Password change with token validation flow
        var changePasswordForm = document.getElementById('changePasswordForm');
        if (changePasswordForm) {
            changePasswordForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                // Always clear and show the error label area
                changePasswordError.textContent = '';
                changePasswordError.style.display = 'block';

                const userId = changePasswordUserId.value;
                const password = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                // Validate fields before AJAX
                if (!validatePasswordFields()) return;

                // Check if new password is same as old password via AJAX
                let isSame = false;
                try {
                    const res = await fetch(`/admin/users/${userId}/check-password`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: userId, password: password })
                    });
                    const data = await res.json();
                    // The backend should return {valid: true} if password matches old password
                    isSame = (data && data.valid === true);
                } catch (err) {
                    isSame = false;
                }
                if (isSame) {
                    changePasswordError.textContent = "New password can't be the same as old password.";
                    changePasswordError.style.display = 'block';
                    return;
                }

                // Step 1: Request password reset token to be sent to email
                let email = '';
                try {
                    email = document.getElementById('modalEmail')?.textContent?.trim();
                    if (!email) {
                        changePasswordError.textContent = 'Could not find user email.';
                        changePasswordError.style.display = 'block';
                        return;
                    }
                    const tokenRes = await fetch('/admin/send-reset-link', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ email: email })
                    });
                    const tokenData = await tokenRes.json();
                    if (!tokenData.success) {
                        changePasswordError.textContent = tokenData.message || 'Failed to send reset token.';
                        changePasswordError.style.display = 'block';
                        return;
                    }
                } catch (err) {
                    changePasswordError.textContent = 'Failed to send reset token.';
                    changePasswordError.style.display = 'block';
                    return;
                }

                // Step 2: Prompt for token input
                let token = prompt('A password reset token has been sent to your email. Please enter the token to continue:');
                if (!token) {
                    changePasswordError.textContent = 'Password reset token is required.';
                    changePasswordError.style.display = 'block';
                    return;
                }

                // Step 3: Submit password change with token
                fetch(`/admin/users/${userId}/change-password`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: userId,
                        password: password,
                        password_confirmation: confirmPassword,
                        token: token
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        changePasswordModal.style.display = 'none';
                        alert('Password changed successfully.');
                    } else {
                        changePasswordError.textContent = data.message || 'Failed to change password.';
                        changePasswordError.style.display = 'block';
                    }
                })
                .catch(() => {
                    changePasswordError.textContent = 'An error occurred. Please try again.';
                    changePasswordError.style.display = 'block';
                });
            });
        }

        // Add real-time validation for password fields
        var changePasswordForm = document.getElementById('changePasswordForm');
        var changePasswordError = document.getElementById('changePasswordError');
        var changePasswordUserId = document.getElementById('changePasswordUserId');
        var newPasswordInput = document.getElementById('newPassword');
        var confirmPasswordInput = document.getElementById('confirmPassword');

        async function checkIfSamePassword() {
            const userId = changePasswordUserId.value;
            const password = newPasswordInput.value;
            if (!userId || !password) {
                changePasswordError.textContent = '';
                changePasswordError.style.display = 'none';
                return;
            }
            try {
                const res = await fetch(`/admin/users/${userId}/check-password`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: userId, password: password })
                });
                const data = await res.json();
                if (data && data.valid === true) {
                    changePasswordError.textContent = "New password can't be the same as old password.";
                    changePasswordError.style.display = 'block';
                } else {
                    changePasswordError.textContent = '';
                    changePasswordError.style.display = 'none';
                }
            } catch (err) {
                changePasswordError.textContent = '';
                changePasswordError.style.display = 'none';
            }
        }

        function validatePasswordFields() {
            // Only show error if not already showing same password error
            if (changePasswordError.textContent === "New password can't be the same as old password.") {
                changePasswordError.style.display = 'block';
                return false;
            }
            changePasswordError.textContent = '';
            changePasswordError.style.display = 'none';

            const password = newPasswordInput.value;
            const confirmPassword = confirmPasswordInput.value;

            if (!password || !confirmPassword) {
                changePasswordError.textContent = 'Please fill in both password fields.';
                changePasswordError.style.display = 'block';
                return false;
            }
            if (password !== confirmPassword) {
                changePasswordError.textContent = 'Passwords do not match.';
                changePasswordError.style.display = 'block';
                return false;
            }
            changePasswordError.style.display = 'none';
            return true;
        }

        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function() {
                checkIfSamePassword();
                validatePasswordFields();
            });
        }
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                validatePasswordFields();
            });
        }
    });
    
    // Password toggle logic
    var newPasswordInput = document.getElementById('newPassword');
    var confirmPasswordInput = document.getElementById('confirmPassword');
    var toggleNewPassword = document.getElementById('toggleNewPassword');
    var toggleConfirmPassword = document.getElementById('toggleConfirmPassword');

    function togglePasswordVisibility(input, toggleBtn) {
        if (!input || !toggleBtn) return;
        toggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (input.type === 'password') {
                input.type = 'text';
                toggleBtn.querySelector('i').classList.remove('fa-eye');
                toggleBtn.querySelector('i').classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                toggleBtn.querySelector('i').classList.remove('fa-eye-slash');
                toggleBtn.querySelector('i').classList.add('fa-eye');
            }
            input.focus();
        });
    }
    togglePasswordVisibility(newPasswordInput, toggleNewPassword);
    togglePasswordVisibility(confirmPasswordInput, toggleConfirmPassword);
</script>
@endpush

<div id="confirmModal" class="modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5);">
    <div class="modal-content" style="background: white; margin: 15% auto; padding: 0; border-radius: 8px; max-width: 500px; position: relative; box-shadow: 0 4px 20px rgba(0,0,0,0.2);">
        <div id="confirmHeader" class="modal-header" style="padding: 20px; background: #6a1b9a; color: white; border-radius: 8px 8px 0 0; transition: background-color 0.3s;">
            <h3 id="confirmTitle" style="margin: 0; font-size: 1.25rem; display: flex; align-items: center; gap: 10px;">
                <i id="confirmIcon" class="fas"></i>
                <span>Confirm Action</span>
            </h3>
            <span id="confirmClose" class="close-modal" style="position: absolute; right: 20px; top: 15px; font-size: 24px; cursor: pointer;" title="Close">&times;</span>
        </div>
        <div class="modal-body" style="padding: 25px 20px;">
            <p id="confirmMessage" style="margin: 0; font-size: 1rem; line-height: 1.6; color: #333;">Are you sure you want to perform this action?</p>
        </div>
        <div class="modal-footer" style="padding: 15px 20px; text-align: right; border-top: 1px solid #eee;">
            <button id="confirmCancel" class="btn btn-secondary" style="padding: 8px 20px; margin-right: 10px;">Cancel</button>
            <button id="confirmOk" class="btn btn-primary" style="padding: 8px 20px;">Confirm</button>
        </div>
    </div>
</div>

@if(session('success'))

<script>
    alert('{{ session('success') }}');
</script>
@endif
    
@if(session('error'))
<script>
    alert('{{ session('error') }}');
</script>
@endif
@endsection