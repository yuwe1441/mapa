@extends('layouts.main')

@section('title', 'Cases - WCPU Admin')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_barangay_cases.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
    <style>
        /* Ensure consistent sidebar behavior */
        /* .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
        } */
        .sidebar.collapsed ~ .main-content {
            margin-left: 0;
        }
        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }
            .top-header {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
            }
        }
        @media (max-width: 1366px) {
            .main-content {
                padding-top: 80px;
            }
            .top-header {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
            }
        }
        
        /* Force notification dropdown to appear above everything */
        .notification-dropdown {
            z-index: 999999 !important;
            position: fixed !important;
            top: 60px !important;
            right: 20px !important;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3) !important;
        }
        
        /* Ensure header-right has proper stacking context */
        .header-right {
            position: relative;
            z-index: 999999 !important;
        }
        
        /* Lower z-index of filter buttons to prevent overlap */
        .filter-buttons,
        .filter-buttons *,
        .search-filter-container,
        .search-filter-container * {
            z-index: 1 !important;
            position: relative;
        }
        
        /* Ensure dropdowns from filter buttons stay below notification */
        #filter-dropdown,
        #sort-dropdown {
            z-index: 1000 !important;
        }
        
        /* Override any high z-index values from the main CSS */
        .filter-container,
        .sort-container {
            z-index: 1 !important;
        }
        
        /* Ensure filter dropdown is properly sized */
        #filter-dropdown {
            min-width: 380px !important;
            width: 380px !important;
        }
        
        /* Style date inputs to fit properly */
        #filter-dropdown input[type="date"] {
            min-width: 140px !important;
            max-width: 160px !important;
        }
        
        /* Print All Cases Button Hover Effect */
        .print-all-button:hover {
            background: #5a1585 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(106, 27, 154, 0.3);
        }
    </style>
@endpush

    <!-- Main Content -->
        <!-- Fixed Header -->
        <header class="top-header">
            <div class="header-left">
                <h2>Barangay Cases</h2>
            </div>
            <div class="header-right">
                @include('components.admin-notifications')
                <div class="user-menu" style="margin-top: -8px;">
                    {{-- <img src="{{ asset('images/owes.jpg') }}" alt="Admin Avatar"> --}}
                    <div class="user-info">
                        <span class="user-name" >{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                        <span class="user-role">{{ Auth::user()->position }}</span>
                    </div>
                </div>
            </div>
        </header>
            
            <div style="margin-top: 20px;">
                
            <br>
            <!-- Search and Filter Section -->
            <div class="search-filter-container" style="display: flex; gap: 10px; margin-top: 10px; flex-wrap: wrap; align-items: center;">
                <div class="search-box" style="flex: 1 1 10px; min-width: 250px; position: relative;">
                    <input type="text" id="barangay-search" placeholder="Search barangay..." style="width: 100%; padding: 10px 15px 10px 40px; border: 1px solid #ced4da; border-radius: 4px; font-size: 0.9rem;">
                </div>

                <div class="filter-buttons" style="display: flex; gap: 10px; flex-wrap: nowrap; margin-left: 50px; position: relative;">
                    <button type="button" id="printButton" class="btn btn-primary d-flex align-items-center gap-2" style="background: #6a1b9a; border: none; padding: 10px 15px; border-radius: 4px; transition: all 0.3s ease;">
                        <i class="fas fa-print"></i>
                        <span>Print All Cases</span>
                    </button>
                    <style>
                        #printButton:hover {
                            background: #5a1585 !important;
                            transform: translateY(-1px);
                            box-shadow: 0 4px 8px rgba(106, 27, 154, 0.3);
                        }
                        #printButton:active {
                            transform: translateY(0);
                            box-shadow: 0 2px 4px rgba(106, 27, 154, 0.3);
                        }
                    </style>
                    
                    <style>
                        .swal2-container {
                            z-index: 2000 !important;
                        }
                        .swal2-popup {
                            border-radius: 12px !important;
                            padding: 2rem !important;
                            max-width: 420px !important;
                        }
                        .swal2-title {
                            margin-bottom: 1.5rem !important;
                        }
                        .swal2-actions {
                            margin-top: 1.5rem !important;
                            gap: 12px !important;
                        }
                        .swal2-styled.swal2-confirm {
                            background-color: #6a1b9a !important;
                            border: none !important;
                            border-radius: 6px !important;
                            padding: 10px 20px !important;
                            font-weight: 500 !important;
                            transition: all 0.2s ease !important;
                        }
                        .swal2-styled.swal2-cancel {
                            background-color: #fff !important;
                            color: #dc3545 !important;
                            border: 1px solid #dc3545 !important;
                            border-radius: 6px !important;
                            padding: 10px 20px !important;
                            font-weight: 500 !important;
                            transition: all 0.2s ease !important;
                        }
                        .swal2-styled.swal2-cancel:hover {
                            background-color: #dc3545 !important;
                            color: #fff !important;
                        }
                        .swal2-styled.swal2-confirm:hover {
                            background-color: #5a1585 !important;
                            transform: translateY(-1px);
                        }
                        .swal2-styled:focus {
                            box-shadow: none !important;
                        }
                    </style>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const printButton = document.getElementById('printButton');
                            
                            if (printButton) {
                                printButton.addEventListener('click', function() {
                                    Swal.fire({
                                        title: '<span style="color: #6a1b9a; font-size: 1.25rem; font-weight: 600;">Print Confirmation</span>',
                                        html: `
                                            <div style="text-align: center; padding: 0 1rem;">
                                                <i class="fas fa-print" style="font-size: 2.5rem; color: #6a1b9a; margin-bottom: 1rem; opacity: 0.9;"></i>
                                                <p style="font-size: 1rem; color: #495057; margin: 0.75rem 0; line-height: 1.5;">
                                                    Are you sure you want to print all cases?
                                                </p>
                                                <p style="font-size: 0.875rem; color: #6c757d; margin: 0.5rem 0 0;">
                                                    This will open the print preview in a new window.
                                                </p>
                                            </div>
                                        `,
                                        showConfirmButton: true,
                                        showCancelButton: true,
                                        confirmButtonText: 'Print',
                                        cancelButtonText: 'Cancel',
                                        confirmButtonColor: '#6a1b9a',
                                        cancelButtonColor: '#6c757d',
                                        reverseButtons: true,
                                        focusConfirm: false,
                                        focusCancel: false,
                                        buttonsStyling: true,
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.open('{{ route('admin.barangay-cases.print') }}', '_blank');
                                        }
                                    });
                                });
                            }
                        });
                    </script>
                    <div class="filter-container" style="position: relative;">
                        <button id="filter-toggle" style="display: flex; align-items: center; gap: 5px; padding: 10px 15px; background: white; border: 1px solid #ced4da; border-radius: 4px; cursor: pointer; font-size: 0.9rem; white-space: nowrap;">
                            <i class="fas fa-filter"></i>
                            <span>Filter</span>
                        </button>
                        <div id="filter-dropdown" style="display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; border-radius: 4px; padding: 15px; width: 380px; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                            <div style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Status</label>
                                <select id="status-filter" class="form-select" style="width: 100%; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Closed">Closed</option>
                                </select>
                            </div>
                            <div style="margin-bottom: 15px;">
                                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Date Range</label>
                                <div style="display: flex; gap: 8px; align-items: center;">
                                    <input type="date" id="date-from" style="flex: 1; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 0.85rem;">
                                    <span style="color: #666; font-size: 0.9rem;">to</span>
                                    <input type="date" id="date-to" style="flex: 1; padding: 8px; border: 1px solid #ced4da; border-radius: 4px; font-size: 0.85rem;">
                                </div>
                            </div>
                            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                <button id="reset-filters" style="padding: 6px 12px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; cursor: pointer;">Reset</button>
                                <button id="apply-filters" style="padding: 6px 12px; background: #6a1b9a; color: white; border: none; border-radius: 4px; cursor: pointer;">Apply</button>
                            </div>
                        </div>
                    </div>
                    <div class="sort-container" style="position: relative;">
                        <button id="sort-toggle" style="display: flex; align-items: center; gap: 5px; padding: 10px 15px; background: white; border: 1px solid #ced4da; border-radius: 4px; cursor: pointer; font-size: 0.9rem; white-space: nowrap;">
                            <i class="fas fa-sort-amount-down"></i>
                            <span>Sort By</span>
                        </button>
                        <div id="sort-dropdown" style="display: none; position: absolute; top: 100%; right: 0; background: white; border: 1px solid #ddd; border-radius: 4px; padding: 10px; width: 200px; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                            <div style="margin-bottom: 8px;">
                                <label style="display: block; margin-bottom: 5px; font-weight: 500; color: #333;">Sort By</label>
                                <select id="sort-by" class="form-select" style="width: 100%; padding: 6px; border: 1px solid #ced4da; border-radius: 4px; margin-bottom: 10px;">
                                    <option value="name">Barangay Name</option>
                                    <option value="total_cases">Total Cases</option>
                                    <option value="active_cases">Active Cases</option>
                                    <option value="resolved_cases">Resolved Cases</option>
                                </select>
                            </div>
                            <div style="display: flex; gap: 10px;">
                                <button id="sort-asc" class="sort-btn" data-order="asc" style="flex: 1; padding: 5px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                    <i class="fas fa-arrow-up"></i> Asc
                                </button>
                                <button id="sort-desc" class="sort-btn" data-order="desc" style="flex: 1; padding: 5px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px; cursor: pointer; font-size: 0.8rem;">
                                    <i class="fas fa-arrow-down"></i> Desc
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const isMobile = () => window.matchMedia('(max-width: 768px)').matches;
                    const filterBtn = document.getElementById('filter-toggle');
                    const sortBtn = document.getElementById('sort-toggle');
                    const statusEl = document.getElementById('status-filter');
                    const dateFromEl = document.getElementById('date-from');
                    const dateToEl = document.getElementById('date-to');
                    const applyFiltersBtn = document.getElementById('apply-filters');
                    const resetFiltersBtn = document.getElementById('reset-filters');

                    const sortByEl = document.getElementById('sort-by');
                    const sortAscBtn = document.getElementById('sort-asc');
                    const sortDescBtn = document.getElementById('sort-desc');

                    if (filterBtn) {
                        filterBtn.addEventListener('click', function(e) {
                            if (!isMobile()) return;
                            e.preventDefault();
                            const currentStatus = statusEl ? statusEl.value : '';
                            const currentFrom = dateFromEl ? dateFromEl.value : '';
                            const currentTo = dateToEl ? dateToEl.value : '';

                            Swal.fire({
                                title: 'Filter',
                                html: `
                                    <div style="text-align:left;display:flex;flex-direction:column;gap:12px">
                                        <div>
                                            <label style="display:block;margin-bottom:6px;font-weight:500">Status</label>
                                            <select id="swal-status" class="form-select" style="width:100%;padding:8px;border:1px solid #ced4da;border-radius:4px">
                                                <option value="">All Status</option>
                                                <option value="Active">Active</option>
                                                <option value="Resolved">Resolved</option>
                                                <option value="Pending">Pending</option>
                                                <option value="Closed">Closed</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label style="display:block;margin-bottom:6px;font-weight:500">Date Range</label>
                                            <div style="display:flex;gap:10px">
                                                <input type="date" id="swal-date-from" class="form-control" style="flex:1;padding:8px;border:1px solid #ced4da;border-radius:4px">
                                                <span style="display:flex;align-items:center">to</span>
                                                <input type="date" id="swal-date-to" class="form-control" style="flex:1;padding:8px;border:1px solid #ced4da;border-radius:4px">
                                            </div>
                                        </div>
                                    </div>
                                `,
                                focusConfirm: false,
                                showCancelButton: true,
                                confirmButtonText: 'Apply',
                                didOpen: () => {
                                    const s = document.getElementById('swal-status');
                                    const df = document.getElementById('swal-date-from');
                                    const dt = document.getElementById('swal-date-to');
                                    if (s && currentStatus !== undefined) s.value = currentStatus;
                                    if (df && currentFrom) df.value = currentFrom;
                                    if (dt && currentTo) dt.value = currentTo;
                                },
                                preConfirm: () => {
                                    const s = document.getElementById('swal-status');
                                    const df = document.getElementById('swal-date-from');
                                    const dt = document.getElementById('swal-date-to');
                                    if (statusEl && s) statusEl.value = s.value;
                                    if (dateFromEl && df) dateFromEl.value = df.value;
                                    if (dateToEl && dt) dateToEl.value = dt.value;
                                }
                            }).then((res) => {
                                if (res.isConfirmed) {
                                    if (applyFiltersBtn) { applyFiltersBtn.click(); }
                                }
                            });
                        });
                    }

                    if (sortBtn) {
                        sortBtn.addEventListener('click', function(e) {
                            if (!isMobile()) return;
                            e.preventDefault();
                            const currentSortBy = sortByEl ? sortByEl.value : 'name';

                            Swal.fire({
                                title: 'Sort',
                                html: `
                                    <div style="text-align:left;display:flex;flex-direction:column;gap:12px">
                                        <div>
                                            <label style="display:block;margin-bottom:6px;font-weight:500">Sort By</label>
                                            <select id="swal-sort-by" class="form-select" style="width:100%;padding:8px;border:1px solid #ced4da;border-radius:4px">
                                                <option value="name">Barangay Name</option>
                                                <option value="total_cases">Total Cases</option>
                                                <option value="active_cases">Active Cases</option>
                                                <option value="resolved_cases">Resolved Cases</option>
                                            </select>
                                        </div>
                                        <div style="display:flex;gap:10px">
                                            <button id="swal-sort-asc" class="btn btn-light" style="flex:1;border:1px solid #ddd">Asc</button>
                                            <button id="swal-sort-desc" class="btn btn-light" style="flex:1;border:1px solid #ddd">Desc</button>
                                        </div>
                                    </div>
                                `,
                                showCancelButton: true,
                                showConfirmButton: false,
                                didOpen: () => {
                                    const sb = document.getElementById('swal-sort-by');
                                    if (sb && currentSortBy) sb.value = currentSortBy;
                                    const a = document.getElementById('swal-sort-asc');
                                    const d = document.getElementById('swal-sort-desc');
                                    if (a) a.addEventListener('click', () => {
                                        if (sortByEl && sb) sortByEl.value = sb.value;
                                        if (sortAscBtn) sortAscBtn.click();
                                        Swal.close();
                                    });
                                    if (d) d.addEventListener('click', () => {
                                        if (sortByEl && sb) sortByEl.value = sb.value;
                    					if (sortDescBtn) sortDescBtn.click();
                                        Swal.close();
                                    });
                                }
                            });
                        });
                    }
                });
            </script>
        
        <!-- Scrollable Content -->
            <!-- Barangay Table -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow-x: auto; overflow-y: auto; display: flex; flex-direction: column; max-height: calc(100vh - 220px); margin: 0 0 20px 0; width: 100%; min-width: 0;">
                <div style="overflow-x: auto; overflow-y: auto; flex: 1; padding: 0; width: 100%;">
                    <table id="barangay-table" style="width: 100%; border-collapse: collapse; table-layout: auto; min-width: 1200px;">
                        <thead style="background-color: #6a1b9a; color: white;">
                            <tr>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 200px;">BARANGAY</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 150px;">CASE REPORTED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 150px;">CASE REFERRED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 150px;">CASE FILED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 150px;">TOTAL CASES</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 200px;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="barangay-table-body" style="font-size: 0.9rem; color: #333;">
                            <!-- Rows will be populated by JavaScript -->
                        </tbody>
                    </table>
                    </div>
                    <div style="background: white; border-top: 1px solid #f0f0f0; padding: 15px; display: flex; justify-content: center;">
                        <button id="load-more-btn" style="background: #6a1b9a; color: white; border: none; padding: 8px 20px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: background 0.2s;">
                            <i class="fas fa-chevron-down"></i> Load More
                        </button>
                    </div>
                </div>
                
    

        
        
    @push('scripts')
    <script>
        window.BarangayShowUrlTemplate = "{{ route('admin.barangay-cases.show', ['barangay' => '__ID__']) }}";
    </script>
    <script src="{{ asset('js/case-number.js') }}"></script>
    <script src="{{ asset('js/case-form.js') }}"></script>
    <script src="{{ asset('js/admin_barangay_cases.js') }}?v={{ time() }}"></script>
    <script>
        // Force reload the page data after DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, forcing data refresh...');
            if (typeof loadBarangayData === 'function') {
                loadBarangayData();
            }
        });
    </script>
    @endpush
    
@endsection
