@extends('layouts.main')

@section('title', 'Cases - WCPU Admin')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_barangay_cases.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush

        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <h2>Barangay Cases</h2>
            </div>
            <div class="header-right">
                @include('components.admin-notifications')
                <div class="user-menu">
                    <div class="user-info">
                        <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                        <span class="user-role">{{ Auth::user()->position }}</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
            <!-- Header Controls -->
            <div style="padding: 20px; background: white; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <div style="position: relative;">
                        <input type="text" id="barangay-search" placeholder="Search barangay..." style="padding: 10px 15px; border: 1px solid #ced4da; border-radius: 6px; width: 250px; font-size: 0.9rem;">
                        <i class="fas fa-search" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <button id="printButton" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 500; transition: background 0.2s;">
                        <i class="fas fa-print"></i>
                        Print All Cases
                    </button>
                    <button id="filter-toggle" style="display: flex; align-items: center; gap: 5px; padding: 10px 15px; background: white; border: 1px solid #ced4da; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-filter"></i>
                        <span>Filter</span>
                    </button>
                    <button id="sort-toggle" style="display: flex; align-items: center; gap: 5px; padding: 10px 15px; background: white; border: 1px solid #ced4da; border-radius: 6px; cursor: pointer; font-size: 0.9rem;">
                        <i class="fas fa-sort"></i>
                        <span>Sort By</span>
                    </button>
                </div>
            </div>
        
            <!-- Barangay Table -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; max-height: calc(100vh - 220px); margin: 0 20px 20px 20px;">
                <div style="overflow: auto; flex: 1; padding: 0;">
                    <table id="barangay-table" style="width: 100%; border-collapse: collapse; table-layout: fixed; min-width: 900px;">
                        <thead style="background-color: #6a1b9a; color: white;">
                            <tr>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 18%;">BARANGAY</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 14%;">CASE REPORTED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 14%;">CASE REFERRED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 14%;">CASE FILED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 14%;">TOTAL CASES</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 26%;">ACTIONS</th>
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
@endpush

@endsection
