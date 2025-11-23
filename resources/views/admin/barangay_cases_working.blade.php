@extends('layouts.main')

@section('title', 'Barangay Cases - Working Version')

@section('content')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_barangay_cases.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
    <style>
        /* Ensure consistent sidebar behavior */
        .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
            padding-top: 20px !important;
        }

        /* Ensure top header is below the fixed header */

        .top-header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: 60px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 0;
                padding-top: 90px !important;
            }
            
            .top-header {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
            }
        }
    </style>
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
        <div style="padding-top: 80px; margin-top: 0;">
            <!-- Header Controls -->
            <div style="padding: 20px; background: white; border-bottom: 1px solid #f0f0f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-top: 0;">
                <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
                    <div style="position: relative;">
                        <input type="text" id="barangay-search" placeholder="Search barangay..." style="padding: 10px 15px; border: 1px solid #ced4da; border-radius: 6px; width: 250px; font-size: 0.9rem;">
                        <i class="fas fa-search" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #6c757d;"></i>
                    </div>
                </div>
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <button onclick="window.open('{{ route('admin.barangay-cases.print') }}', '_blank')" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 500;">
                        <i class="fas fa-print"></i>
                        Print All Cases
                    </button>
                </div>
            </div>
        
            <!-- Barangay Table -->
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; max-height: calc(100vh - 220px); margin: 0 20px 20px 20px;">
                <div style="overflow: auto; flex: 1; padding: 0;">
                    <table style="width: 100%; border-collapse: collapse; table-layout: fixed; min-width: 900px;">
                        <thead style="background-color: #6a1b9a; color: white;">
                            <tr>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; font-size: 0.9rem; width: 20%;">BARANGAY</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 16%;">CASE REPORTED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 16%;">CASE REFERRED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 16%;">CASE FILED</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 16%;">TOTAL CASES</th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: 500; font-size: 0.9rem; width: 200px;">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data will be loaded dynamically via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

@endsection

@push('scripts')

<script>
// Load real-time data from API
document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('tbody');
    const searchInput = document.getElementById('barangay-search');
    let allBarangays = [];
    
    // Load data from API
    function loadBarangayData() {
        fetch('/api/barangay-cases')
            .then(response => response.json())
            .then(data => {
                allBarangays = data;
                renderTable(allBarangays);
                console.log('Barangay data loaded:', data);
            })
            .catch(error => {
                console.error('Error loading barangay data:', error);
            });
    }
    
    // Render table with data
    function renderTable(barangays) {
        if (!tableBody) return;
        
        tableBody.innerHTML = '';
        
        barangays.forEach(barangay => {
            const row = document.createElement('tr');
            row.style.borderBottom = '1px solid #f0f0f0';
            
            row.innerHTML = `
                <td style="padding: 15px 20px;">
                    <span style="font-weight:600; color:#4a148c;">${barangay.name}</span>
                </td>
                <td style="padding: 15px 20px; text-align: center; color: #ffc107; font-weight: 600;">${barangay.case_reported || 0}</td>
                <td style="padding: 15px 20px; text-align: center; color: #fd7e14; font-weight: 600;">${barangay.case_referred || 0}</td>
                <td style="padding: 15px 20px; text-align: center; color: #28a745; font-weight: 600;">${barangay.case_filed || 0}</td>
                <td style="padding: 15px 20px; text-align: center; font-weight: 700; color: #6a1b9a;">${barangay.total_cases || 0}</td>
                <td style="padding: 15px 20px; text-align: center;">
                    <button onclick="window.location.href='/admin-barangay-cases/${barangay.id}'" style="background-color: #6a1b9a; color: white; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 0.9rem;">
                        VIEW CASES
                    </button>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }
    
    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const filteredBarangays = allBarangays.filter(barangay => 
                barangay.name.toLowerCase().includes(searchTerm)
            );
            renderTable(filteredBarangays);
        });
    }
    
    // Initial load
    loadBarangayData();
    
    // Auto-refresh every 30 seconds to catch updates
    setInterval(loadBarangayData, 30000);
    
    // Refresh when window gains focus (user comes back to tab)
    window.addEventListener('focus', loadBarangayData);
});
</script>
@endpush
