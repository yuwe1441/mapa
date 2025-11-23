@extends('layouts.main')

@section('title', 'Archived Users - WCPU Admin')

@section('content')

@push("styles")
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_archived_users.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_archived_users_mobile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush
    <header class="top-header">
        <div class="header-left">
            <h2>Archived Users</h2>
        </div>
        <div class="header-right">
            @include('components.admin-notifications')
            <div class="user-menu">
                {{-- <img src="{{ asset('images/owes.jpg') }}" alt="Admin Avatar"> --}}
                <div class="user-info" style="margin-top: -25px; ">
                    <span class="user-name" style="margin-left: 25px;">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container">
        <!-- Mobile/Tablet Page Title -->
        <h2 class="page-title-mobile">Archived Users</h2>
        <h2 class="dashboard-title">Archived Users List</h2>
            
        
        
        <div class="info-banner">
            <p style="background-color: white;"><i class="fas fa-info-circle" style="margin-right: 8px;"></i> Archived users are inactive accounts that have been removed from the active users list. These accounts can be restored or permanently deleted.</p>
        </div>

        
        
        <div class="search-filter-container">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="user-search" placeholder="Search archived users...">
            </div>
        </div>
        
        <!-- Users Table -->
        <div class="users-table-container">
            <div class="table-responsive">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th class="desktop-only">Email</th>
                            <th class="desktop-only">Former Role</th>
                            <th class="desktop-only">Barangay</th>
                            <th class="desktop-only">Archive Reason</th>
                            <th class="desktop-only">Archived Date</th>
                            <th class="desktop-only">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="users-table-body">
                        @forelse($users as $user)
                        <tr data-user-id="{{ $user->id }}">
                            <td class="user-cell-clickable" style="cursor:pointer;">
                                <div class="user-name">
                                    <img src="{{ asset('images/wcpu.png') }}" alt="User Avatar" class="user-avatar" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                    <div>
                                        <div class="user-name-text">{{ $user->first_name }} {{ $user->last_name }}</div>
                                        <div class="user-email">ID: {{ strtoupper(substr($user->first_name, 0, 1)) . strtoupper(substr($user->last_name, 0, 1)) }}-{{ $user->original_user_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="desktop-only">{{ $user->email }}</td>
                            <td class="desktop-only">{{ $user->position ?? 'N/A' }}</td>
                            <td class="desktop-only">{{ $user->barangay ?? 'N/A' }}</td>
                            <td class="desktop-only archive-reason">
                                {{ $user->archive_reason ?? 'No reason provided' }}
                            </td>
                            <td class="desktop-only">{{ $user->archived_at ? $user->archived_at->format('M d, Y') : 'N/A' }}</td>
                            <td class="desktop-only">
                                <div class="action-buttons">
                                    <a href="#" class="action-button view-button" title="View Details" data-user-id="{{ $user->id }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button class="restore-button" data-user-id="{{ $user->id }}" data-user-name="{{ $user->first_name }} {{ $user->last_name }}">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    <a href="#" class="action-button delete-button" title="Delete Permanently" data-user-id="{{ $user->id }}" data-user-name="{{ $user->first_name }} {{ $user->last_name }}">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No archived users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="pagination">
                <div class="pagination-info">
                    Showing {{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }} of {{ $users->total() }} archived users
                </div>
                <div class="pagination-buttons">
                    @if ($users->onFirstPage())
                        <button class="pagination-button" disabled>
                            <i class="fas fa-chevron-left"></i>
                        </button>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="pagination-button">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    @endif
                    
                    @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="pagination-button {{ $page == $users->currentPage() ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach
                    
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="pagination-button">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    @else
                        <button class="pagination-button" disabled>
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    @endif
                </div>
            </div>
            
            <!-- Empty State (Hidden by default, shown when no archived users) -->
            <div class="empty-state" style="display: none;">
                <div class="empty-state-icon">
                    <i class="fas fa-user-slash"></i>
                </div>
                <h3 class="empty-state-title">No Archived Users</h3>
                <p class="empty-state-text">There are currently no archived users in the system. When users are archived, they will appear here.</p>
            </div>
        </div>
    </div>
</div>

<!-- User Details Modal -->
<div id="userDetailsModal" class="modal" style="display: none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px);">
    <div class="modal-content" style="background: white; margin: 5% auto; padding: 0; border-radius: 12px; max-width: 600px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.15); overflow: hidden; z-index: 10000;">
        <!-- Modal Header -->
        <div style="background: #6a1b9a; padding: 20px 30px; color: white;">
            <h3 style="margin: 0; font-size: 1.4rem; font-weight: 600; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-user-circle" style="font-size: 1.6rem;"></i>
                <span id="modalUserName">Archived User Details</span>
            </h3>
            <span class="close-modal" style="position: absolute; top: 20px; right: 25px; font-size: 28px; font-weight: bold; cursor: pointer; color: white; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">&times;</span>
        </div>
        
        <!-- Content -->
        <div id="modalContent" style="padding: 25px 30px;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Full Name</div>
                    <div id="detail-name" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">User ID</div>
                    <div id="detail-id" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Email Address</div>
                    <div id="detail-email" style="font-weight: 500; color: #343a40; word-break: break-all;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Role</div>
                    <div id="detail-role" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Barangay</div>
                    <div id="detail-barangay" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Archive Reason</div>
                    <div id="detail-reason" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Archived Date</div>
                    <div id="detail-archived-date" style="font-weight: 500; color: #343a40;">-</div>
                </div>
                <div>
                    <div style="font-size: 0.85rem; color: #6c757d; margin-bottom: 5px; font-weight: 500;">Additional Notes</div>
                    <div id="detail-notes" style="font-weight: 500; color: #343a40;">No additional notes available</div>
                </div>
            </div>
        </div>
        <div class="modal-footer" style="padding: 15px 30px; border-top: 1px solid #eee; display: flex; justify-content: flex-end;">
            <button class="btn btn-secondary close-modal-btn" style="padding: 8px 20px; background-color: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#5a6268'" onmouseout="this.style.backgroundColor='#6c757d'">Close</button>
        </div>
    </div>
</div>
</div>

<!-- Only ONE confirmation modal markup -->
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

<style>
    /* Enhanced Modal Styles */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(4px);
        z-index: 2000;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 20px;
        box-sizing: border-box;
    }

    .modal.show {
        display: flex;
        opacity: 1;
        visibility: visible;
    }
    
    .modal.show .modal-content {
        transform: translateY(0);
        opacity: 1;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 5px 30px rgba(0, 0, 0, 0.3);
        transform: translateY(-20px);
        transition: transform 0.3s ease;
    }

    .modal.show .modal-content {
        transform: translateY(0);
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        border-radius: 12px 12px 0 0;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .close-modal {
        font-size: 1.8rem;
        cursor: pointer;
        line-height: 1;
        transition: color 0.2s;
    }

    .close-modal:hover {
        color: #ffeb3b;
    }

    .modal-body {
        padding: 24px;
        background: #f9fafb;
    }

    .user-details-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    @media (min-width: 480px) {
        .user-details-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    .detail-group {
        margin-bottom: 0;
    }
    
    .detail-group label {
        display: block;
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 4px;
        font-weight: 500;
    }
    
    .detail-group p {
        margin: 0;
        padding: 8px 12px;
        background: white;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
        font-size: 0.95rem;
        min-height: 40px;
        display: flex;
        align-items: center;
    }
    
    .detail-group.full-width p {
        min-height: 80px;
    }

    .detail-group.full-width {
        grid-column: 1 / -1;
    }

    .detail-group label {
        display: block;
        font-weight: 600;
        color: var(--primary-admin);
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    .detail-group p {
        margin: 0;
        padding: 8px 12px;
        background-color: #f8f9fa;
        border-radius: 6px;
        border-left: 3px solid var(--accent-admin);
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #eee;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .btn {
        padding: 8px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        background-color: #5a6268;
    }

    .custom-notif {
        pointer-events: none;
        font-size: 1rem;
        min-width: 220px;
        text-align: center;
        margin-bottom: 8px;
        animation: notif-pop 0.25s;
    }
    @keyframes notif-pop {
        from { transform: translateY(-20px); opacity: 0; }
        to   { transform: translateY(0); opacity: 0.97; }
    }

    @media (max-width: 768px) {
        .user-details-grid {
            grid-template-columns: 1fr;
        }
        
        .modal-content {
            width: 95%;
        }
    }
</style>

{{-- Only one @push('scripts') block should be present and closed. Remove any duplicate or trailing @endpush --}}
@push('scripts')
<script src="{{ asset('js/scroll-behavior.js') }}"></script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // FIX: define showNotification once (idempotent) before any handler uses it
    if (typeof window.showNotification !== 'function') {
        window.showNotification = function(type, message, duration = 3000) {
            if (window.notify && typeof window.notify[type] === 'function') {
                window.notify[type](message, duration);
            } else if (window.notify && typeof window.notify.show === 'function') {
                window.notify.show(message, type, duration);
            } else {
                // Fallback
                console[type === 'error' ? 'error' : 'log'](message);
                alert(message);
            }
        };
    }

    // Optional: quick visual check if notifications script loaded
    // console.log('notify loaded?', !!window.notify);

    // cached DOM
    const usersTableBody = document.getElementById('users-table-body');
    const userSearch = document.getElementById('user-search');
    const tableResponsive = document.querySelector('.table-responsive');
    const paginationEl = document.querySelector('.pagination');
    const emptyState = document.querySelector('.empty-state');

    const userDetailsModal = document.getElementById('userDetailsModal');
    const userDetailsCloseSelectors = '#userDetailsModal .close-modal, #userDetailsModal .close-modal-btn';

    const confirmModal = document.getElementById('confirmModal');
    const confirmHeader = document.getElementById('confirmHeader');
    const confirmTitle = document.getElementById('confirmTitle');
    const confirmMessage = document.getElementById('confirmMessage');
    const confirmIcon = document.getElementById('confirmIcon');
    const confirmOk = document.getElementById('confirmOk');
    const confirmCancel = document.getElementById('confirmCancel');
    const confirmClose = document.getElementById('confirmClose');

    // utility: show/hide generic modal element
    function showModal(modal) {
        if (!modal) return;
        modal.style.display = 'flex';
        // force reflow
        void modal.offsetHeight;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function hideModal(modal) {
        if (!modal) return;
        modal.classList.remove('show');
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 250);
    }

    // DETAILS: open modal populated from row using event delegation
    document.addEventListener('click', function (e) {
        const viewBtn = e.target.closest('.view-button');
        if (!viewBtn) return;
        e.preventDefault();
        const row = viewBtn.closest('tr');
        if (!row) return;

        const userData = {
            name: row.querySelector('.user-name-text')?.textContent?.trim() ?? 'N/A',
            id: row.querySelector('.user-email')?.textContent?.replace('ID: ', '')?.trim() ?? 'N/A',
            email: row.cells[1]?.textContent?.trim() ?? 'N/A',
            role: row.cells[2]?.textContent?.trim() ?? 'N/A',
            barangay: row.cells[3]?.textContent?.trim() ?? 'N/A',
            reason: row.cells[4]?.textContent?.trim() ?? 'N/A',
            archivedDate: row.cells[5]?.textContent?.trim() ?? 'N/A'
        };

        document.getElementById('modalUserName').textContent = userData.name + ' Details';
        document.getElementById('detail-name').textContent = userData.name;
        document.getElementById('detail-id').textContent = userData.id;
        document.getElementById('detail-email').textContent = userData.email;
        document.getElementById('detail-role').textContent = userData.role;
        document.getElementById('detail-barangay').textContent = userData.barangay;
        document.getElementById('detail-reason').textContent = userData.reason;
        document.getElementById('detail-archived-date').textContent = userData.archivedDate;

        showModal(userDetailsModal);
    });

    // close user details
    document.querySelectorAll(userDetailsCloseSelectors).forEach(btn => {
        btn.addEventListener('click', function (e) { e.preventDefault(); hideModal(userDetailsModal); });
    });
    if (userDetailsModal) {
        userDetailsModal.addEventListener('click', function (e) { if (e.target === userDetailsModal) hideModal(userDetailsModal); });
    }

    // SEARCH: simple text search across row content
    function updateEmptyStateAndPagination() {
        const rows = Array.from(usersTableBody.querySelectorAll('tr'));
        const visibleCount = rows.filter(r => r.style.display !== 'none').length;
        if (visibleCount === 0) {
            if (tableResponsive) tableResponsive.style.display = 'none';
            if (paginationEl) paginationEl.style.display = 'none';
            if (emptyState) {
                emptyState.style.display = 'block';
                emptyState.querySelector('.empty-state-title').textContent = 'No Matching Results';
                emptyState.querySelector('.empty-state-text').textContent = 'No archived users match your search criteria. Try a different search term.';
            }
        } else {
            if (tableResponsive) tableResponsive.style.display = 'block';
            if (paginationEl) paginationEl.style.display = 'flex';
            if (emptyState) emptyState.style.display = 'none';
        }
    }

    if (userSearch) {
        userSearch.addEventListener('input', function () {
            const term = this.value.trim().toLowerCase();
            const rows = usersTableBody.querySelectorAll('tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(term) ? '' : 'none';
            });
            updateEmptyStateAndPagination();
        });
    }

    // Remove all previous click handlers for delete-button and restore-button
    if (window._archivedUserHandler) {
        document.removeEventListener('click', window._archivedUserHandler, true);
    }

    // Only one showConfirm definition
    window.showConfirm = function(title, message, type = 'confirm') {
        return new Promise((resolve) => {
            const confirmModal = document.getElementById('confirmModal');
            if (!confirmModal) {
                resolve(window.confirm(message));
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
            confirmOk.textContent = (type === 'delete') ? 'Delete' : 'Confirm';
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
            const okHandler = () => {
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

    window._archivedUserHandler = async function (e) {
        const deleteBtn = e.target.closest('.delete-button');
        if (deleteBtn) {
            e.preventDefault();
            const userId = deleteBtn.dataset.userId;
            const userName = deleteBtn.dataset.userName || 'this user';
            const confirmed = await window.showConfirm(
                'Permanently Delete User',
                `WARNING: This will permanently delete ${userName} and all their data.\n\nThis action cannot be undone.`,
                'delete'
            );
            if (!confirmed) return;
            try {
                const res = await fetch(`/admin/users/api/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ _method: 'DELETE' })
                });
                const data = await res.json();
                if (data.success) {
                    deleteBtn.closest('tr')?.remove();
                    window.showNotification('success', `${userName} has been permanently deleted.`);
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    throw new Error(data.message || 'Failed to delete user');
                }
            } catch (err) {
                window.showNotification('error', 'An error occurred while deleting the user.');
            }
            return;
        }
        const restoreBtn = e.target.closest('.restore-button');
        if (restoreBtn) {
            e.preventDefault();
            const userId = restoreBtn.dataset.userId;
            const userName = restoreBtn.dataset.userName || 'this user';
            const confirmed = await window.showConfirm('Restore User', `Are you sure you want to restore ${userName}?`, 'confirm');
            if (!confirmed) return;
            try {
                const res = await fetch(`/admin/users/api/${userId}/restore`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    restoreBtn.closest('tr')?.remove();
                    window.showNotification('success', `${userName} has been restored successfully.`);
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    throw new Error(data.message || 'Failed to restore user');
                }
            } catch (err) {
                window.showNotification('error', 'An error occurred while restoring the user.');
            }
            return;
        }
    };
    document.addEventListener('click', window._archivedUserHandler, true);

    // init state
    updateEmptyStateAndPagination();
});
</script>
@endpush
@endsection