@extends('layouts.main')

@section('title', 'User Logs - WCPU Admin')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_user_logs_optimized.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush

    <header class="top-header">
        <div class="header-left">
            <h2>User Activity Logs</h2>
        </div>
        <div class="header-right">
            @include('components.admin-notifications')
            <div class="user-menu">
                <div class="user-info" style="margin-top: -30px; ">
                    <span class="user-name" style="margin-left: 25px; ">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role" style="margin-top: -8px;">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>
    <h2 class="page-title-mobile">User Activity Logs</h2>
    <div class="container">
        <!-- Header Card -->
        <div class="card-container">
            <div class="page-title">
                <h2><i class="fas fa-history"></i>System Activity Logs</h2>
            </div>
            
            <!-- Search and Filter -->
            <div class="search-filter-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="log-search" placeholder="Search by username or date...">
                    <button type="button" id="search-button" class="search-button">Search</button>
                    <button type="button" class="clear-search" style="display: none;">&times;</button>
                </div>
                
              
                <div class="filter-buttons">
                    <div class="dropdown">
                        <button class="filter-button" id="actionFilterBtn">
                            <i class="fas fa-filter"></i>
                            Filter by Action
                            <i class="fas fa-chevron-down" style="margin-left: 5px; font-size: 0.8em;"></i>
                        </button>
                        <div class="dropdown-content" id="actionFilterDropdown">
                            <label><input type="checkbox" name="action" value="login" checked> Login</label>
                            <label><input type="checkbox" name="action" value="create" checked> Create</label>
                            <label><input type="checkbox" name="action" value="update" checked> Update</label>
                            <label><input type="checkbox" name="action" value="delete" checked> Delete</label>
                            <label><input type="checkbox" name="action" value="export" checked> Export</label>
                        </div>
                    </div>
                    <button class="export-button" id="exportButton">
                        <i class="fas fa-file-export"></i>
                        Export Logs
                    </button>
                </div>
            </div>
        </div>
            
            <!-- Logs Table -->
            <div class="table-responsive">
            <table class="logs-table">
            <thead style="background-color: #6a1b9a; color: white;">
                <tr style="color: white;">
                    <th class="desktop-only" style="color: white;">Date</th>
                    <th class="desktop-only" style="color: white;">Time</th>
                    <th class="desktop-only" style="color: white;">Action</th>
                    <th style="color: white;">User</th>
                    <th class="desktop-only" style="color: white; width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @php
                    // Debug information
                    $debugInfo = [
                        'activities_exists' => isset($activities) ? 'yes' : 'no',
                        'activities_type' => isset($activities) ? gettype($activities) : 'not set',
                        'activities_count' => isset($activities) ? (is_countable($activities) ? count($activities) : 'not countable') : 'not set',
                        'pagination_exists' => isset($pagination) ? 'yes' : 'no',
                        'pagination_type' => isset($pagination) ? get_class($pagination) : 'not set',
                        'error' => $error ?? null
                    ];
                    // Log debug info to console
                    echo "<script>console.log('Debug Info: ', " . json_encode($debugInfo) . ");</script>";
                @endphp

                @if(isset($error))
                    <tr>
                        <td colspan="5" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle"></i> Error: {{ $error }}
                        </td>
                    </tr>
                @endif

                @forelse($activities ?? [] as $log)
                <tr class="log-item">
                    <td class="desktop-only" data-label="Date">{{ data_get($log, 'date', 'N/A') }}</td>
                    <td class="desktop-only" data-label="Time">{{ data_get($log, 'time', 'N/A') }}</td>
                    <td class="desktop-only" data-label="Action">
                        <i class="fas {{ data_get($log, 'icon', 'fa-info-circle') }}" style="margin-right: 5px;"></i>
                        {{ data_get($log, 'action', 'Unknown Action') }}
                    </td>
                    <td data-label="User" class="user-cell-clickable" data-details='@json(data_get($log, "full_details", []))'>
                        <div class="user-info">
                            @php
                                // Use data_get to avoid "Trying to access array offset on value of type null"
                                $userDisplay = data_get($log, 'user', 'System');
                                $role = data_get($log, 'role', 'System');
                                $causerId = data_get($log, 'causer.id'); // works for arrays/objects
                                $prefix = $causerId ? ($causerId . ' - ') : '';
                                // remove prefix safely
                                $avatarName = str_replace($prefix, '', $userDisplay);
                                $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($avatarName) . '&background=6a1b9a&color=fff';
                            @endphp
                            <img src="{{ $avatarUrl }}" alt="User" class="user-avatar">
                            <span>{{ $userDisplay }} <small>({{ ucfirst($role) }})</small></span>
                        </div>
                    </td>
                    <td class="text-center desktop-only">
                        <button class="view-details-btn" data-details='@json(data_get($log, "full_details", []))'>
                            <i class="fas fa-eye"></i> View Details
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No activity logs found</td>
                </tr>
                @endforelse
            </tbody>
            </table>
            </div>
            
           
            
            </div>
            


@push('styles')
<style>
    /* View Details Button */
    .view-details-btn {
        background-color: #6a1b9a;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 12px;
        transition: background-color 0.3s;
    }
    
    .view-details-btn:hover {
        background-color: #5a147a;
    }
    
    .view-details-btn i {
        margin-right: 5px;
    }

    /* Responsive: Hide all but user and details on mobile */
    @media (max-width: 768px) {
        .logs-table th.desktop-only,
        .logs-table td.desktop-only,
        .logs-table th[style*="Actions"],
        .logs-table td[style*="Actions"] {
            display: none !important;
        }
        .logs-table td[data-label="User"] {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            cursor: pointer;
            background: #f7f7fa;
            border-radius: 6px;
            transition: background 0.2s;
            border: 2px solid #eee;
        }
        .logs-table td[data-label="User"]:active,
        .logs-table td[data-label="User"]:hover {
            background: #ede7f6;
        }
        .logs-table td[data-label="User"] .user-info {
            margin-bottom: 0;
        }
    }
    .mobile-view-details {
        display: none;
    }
    
    /* Modal Styles */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    
    .modal-content {
        background: white;
        padding: 25px;
        border-radius: 8px;
        width: 90%;
        max-width: 700px;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
    }
    
    .modal-close {
        position: absolute;
        top: 15px;
        right: 20px;
        font-size: 24px;
        cursor: pointer;
        color: #6a1b9a;
    }
    
    .modal-header {
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    
    .modal-header h3 {
        margin: 0;
        color: #6a1b9a;
    }
    
    .detail-row {
        display: flex;
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f5f5f5;
    }
    
    .detail-label {
        font-weight: bold;
        width: 150px;
        color: #555;
    }
    
    .detail-value {
        flex: 1;
        word-break: break-word;
    }
    
    .additional-data {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 5px;
        margin-top: 15px;
    }
    
    .additional-data h4 {
        margin-top: 0;
        color: #6a1b9a;
    }
    
    pre {
        white-space: pre-wrap;
        word-wrap: break-word;
        margin: 0;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.5;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/scroll-behavior.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/admin_user_logs_new.js') }}"></script>

<!-- Activity Details Modal -->
<div id="activityDetailsModal" class="modal-overlay">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-header">
            <h3><i class="fas fa-info-circle"></i> Activity Details</h3>
        </div>
        <div id="activityDetails">
            <!-- Details will be populated by JavaScript -->
        </div>
    </div>
</div>
<script>
    // Handle View Details button click
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('activityDetailsModal');
        const closeBtn = document.querySelector('.modal-close');
        const modalContent = document.getElementById('activityDetails');
        
        // Open modal when clicking View Details button or user cell (mobile)
        document.addEventListener('click', function(e) {
            if (e.target.closest('.view-details-btn')) {
                const btn = e.target.closest('.view-details-btn');
                try {
                    const details = JSON.parse(btn.getAttribute('data-details'));
                    showActivityDetails(details);
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error parsing activity details:', error);
                    modalContent.innerHTML = '<p>Error loading activity details. Please try again.</p>';
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            } else if (window.innerWidth <= 768 && e.target.closest('.user-cell-clickable')) {
                const cell = e.target.closest('.user-cell-clickable');
                try {
                    const details = JSON.parse(cell.getAttribute('data-details'));
                    showActivityDetails(details);
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                } catch (error) {
                    console.error('Error parsing activity details:', error);
                    modalContent.innerHTML = '<p>Error loading activity details. Please try again.</p>';
                    modal.style.display = 'flex';
                    document.body.style.overflow = 'hidden';
                }
            }
        });
        
        // Close modal when clicking X or outside modal
        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
        
        // Close with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
        
        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        function showActivityDetails(details) {
            if (!details || Object.keys(details).length === 0) {
                modalContent.innerHTML = '<p>No details available for this activity.</p>';
                return;
            }
            
            let html = `
                <div class="detail-row">
                    <div class="detail-label">Action:</div>
                    <div class="detail-value">${escapeHtml(details.action || 'N/A')}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">User:</div>
                    <div class="detail-value">${escapeHtml(details.user_id || 'System')} (${escapeHtml(details.position || 'System')})</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Date & Time:</div>
                    <div class="detail-value">${escapeHtml(details.date || 'N/A')} at ${escapeHtml(details.time || 'N/A')}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">IP Address:</div>
                    <div class="detail-value">${escapeHtml(details.ip_address || 'N/A')}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Browser:</div>
                    <div class="detail-value">${escapeHtml(details.browser || 'N/A')}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Platform:</div>
                    <div class="detail-value">${escapeHtml(details.platform || 'N/A')}</div>
                </div>`;
                
            // Add additional data if available
            if (details.additional_data && Object.keys(details.additional_data).length > 0) {
                html += `
                <div class="additional-data">
                    <h4>Additional Information</h4>`;
                    
                for (let [key, value] of Object.entries(details.additional_data)) {
                    const formattedKey = key.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    let displayValue = value;
                    
                    // Handle user-related fields
                    if ((key.endsWith('_id') || key === 'user_id' || key === 'causer_id') && 
                        typeof value === 'object' && value !== null) {
                        // If it's an object with user data, format it as "ID - Full Name"
                        if (value.id && (value.first_name || value.last_name)) {
                            const fullName = [value.first_name, value.last_name].filter(Boolean).join(' ');
                            displayValue = `${value.id} - ${fullName}`;
                        }
                    } 
                    // Handle JSON strings
                    else if (typeof value === 'string' && (value.startsWith('{') || value.startsWith('['))) {
                        try {
                            const parsed = JSON.parse(value);
                            // If the parsed value is a user object, format it
                            if (parsed && typeof parsed === 'object' && (parsed.first_name || parsed.last_name)) {
                                const fullName = [parsed.first_name, parsed.last_name].filter(Boolean).join(' ');
                                displayValue = parsed.id ? `${parsed.id} - ${fullName}` : fullName;
                            } else {
                                displayValue = JSON.stringify(parsed, null, 2);
                            }
                        } catch (e) {
                            // If parsing fails, use the original value
                            displayValue = value;
                        }
                    }
                    
                    html += `
                    <div class="detail-row">
                        <div class="detail-label">${escapeHtml(formattedKey)}:</div>
                        <div class="detail-value"><pre>${escapeHtml(displayValue)}</pre></div>
                    </div>`;
                }
                
                html += '</div>';
            }
            
            modalContent.innerHTML = html;
        }
        
        function escapeHtml(unsafe) {
            if (typeof unsafe !== 'string') return unsafe;
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    });
    
        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            actionFilterDropdown.classList.remove('show');
        });
        
        // Mobile menu handled globally by main/public/js/main.js


</script>
@endpush
@endsection