@extends('layouts.main')

@section('title', 'Cases - ' . ($barangay->name ?? 'N/A') . ' - WCPU Admin')

@section('content')

<!-- View Case Modal -->
<div x-data="{ open: false, content: '', caseNumber: '', caseId: '', printUrl: '' }" 
     x-cloak 
     @open-case-modal.window="open = true; content = $event.detail.content; caseNumber = $event.detail.caseNumber || ''; caseId = $event.detail.caseId || ''; printUrl = $event.detail.printUrl || '#';"
     id="caseModal"
     x-effect="open ? document.body.classList.add('modal-open') : document.body.classList.remove('modal-open')">
  <div x-show="open" @click.self="open = false" x-transition.opacity.duration.200ms class="modal-overlay" aria-hidden="true">
    <div class="modal-container" @click.stop>
      <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 max-h-[85vh] overflow-hidden flex flex-col modal-content">
        <div class="flex items-center justify-between p-4 border-b">
          <div>
            <h5 class="text-lg font-semibold" x-text="'Case #' + caseNumber">Case Details</h5>
            <small class="text-gray-500">Viewing case details</small>
          </div>
          <div class="flex items-center gap-2">
            <a :href="printUrl" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
              <i class="fas fa-print me-1"></i> Print
            </a>
            <a :href="'/admin/cases/' + caseId + '/refer'" class="btn btn-sm" style="background: linear-gradient(135deg,#7c3299,#6a1b9a); color: white;">
              <i class="fas fa-share-square me-1"></i> Refer Case
            </a>
            <button @click="open = false" class="text-gray-500 hover:text-gray-700 ml-2">
              <i class="fas fa-times text-xl"></i>
            </button>
          </div>
        </div>
        
        <div class="p-4 overflow-auto flex-1" x-html="content">
          <div class="text-center py-8">
            <svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <p class="mt-3 text-sm text-gray-600">Loading case details...</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Edit Case Modal -->
<div x-data="{ open: false, content: '', caseNumber: '' }" 
     x-cloak
     @open-edit-modal.window="open = true; content = $event.detail.content; caseNumber = $event.detail.caseNumber || '';"
     id="editCaseModal"
     x-effect="open ? document.body.classList.add('modal-open') : document.body.classList.remove('modal-open')">
  <!-- changed: capture clicks outside to close, add x-transition -->
  <div x-show="open" @click.self="open = false" x-transition.opacity.duration.200ms class="modal-overlay" aria-hidden="true">
    <div class="modal-container" @click.stop>
      <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden flex flex-col modal-content">
        <div class="flex items-center justify-between p-4 border-b">
          <h5 class="text-lg font-semibold" x-text="'Edit Case #' + caseNumber">Edit Case</h5>
          <button @click="open = false" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <div class="overflow-auto flex-1 p-4" x-html="content">
          <div class="text-center py-8">
            <svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
            </svg>
            <p class="mt-3 text-sm text-gray-600">Loading edit form...</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            screens: {
              'xs': '480px',
              'sm': '640px',
              'md': '768px',
              'lg': '1024px',
              'xl': '1280px',
              '2xl': '1536px',
            },
            maxWidth: {
              'modal': '900px',
              'modal-md': '640px',
              'modal-sm': '98vw',
            },
            spacing: {
              'modal-p': '1rem',
            },
            borderRadius: {
              'modal': '0.75rem',
            }
          }
        }
      }
    </script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_barangay_cases.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
    <style>
        [x-cloak] { display: none !important; }

        /* Force overlay to cover whole viewport and center content */
        .modal-overlay {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.45);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 200ms ease;
            box-sizing: border-box;
            padding: 1.25rem;
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            pointer-events: auto;

            /* IMPORTANT: prevent overlay itself from scrolling */
            overflow: hidden;
        }

        /* container centers modal card; avoid adding scrollbars here */
        .modal-container {
            width: 100%;
            /* keep container within viewport */
            max-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            box-sizing: border-box;
            /* container should not capture scroll; inner area will */
            overflow: visible;
            pointer-events: none;
        }

        /* Make the modal card fill most of the page, centered, with internal scroll */
        .modal-content {
            pointer-events: auto;
            width: 100%;
            max-width: 1100px;
            /* ensure the card fits inside viewport and doesn't force page/overlay scrolling */
            max-height: calc(100vh - 3rem);
            height: auto;
            border-radius: 10px;
            overflow: hidden; /* hide outer overflow so only inner area scrolls */
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
            background: #fff;
        }

        /* Ensure modal body scrolls when content exceeds height (single scrollbar) */
        .modal-content .overflow-auto {
            overflow: auto;
            /* limit to available space inside modal card (header/footer considered) */
            max-height: calc(100vh - 180px);
            -webkit-overflow-scrolling: touch;
        }

        /* Mobile: full-screen sheet feel */
        @media (max-width: 768px) {
            .modal-overlay { padding: 0.5rem; backdrop-filter: blur(4px); }
            .modal-content {
                max-width: 100%;
                max-height: calc(100vh - 1.5rem);
                border-radius: 8px;
            }
            .modal-content .overflow-auto { max-height: calc(100vh - 120px); }
        }

        /* Simple Clean Design */
        #caseModal .case-details {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            padding: 1.5rem;
        }
        
        #caseModal .grid-case-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        #caseModal .section-block {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
            height: fit-content;
        }
        
        @media (max-width: 768px) {
            #caseModal .grid-case-layout {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
        
        #caseModal .section-heading {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            padding: 1rem 1.25rem;
            background: #f8f9fa;
            border-bottom: 1px solid #e2e8f0;
        }
        
        #caseModal .info-table {
            padding: 0;
        }
        
        #caseModal .info-row {
            display: flex;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid #f1f3f4;
        }
        
        #caseModal .info-row:last-child {
            border-bottom: none;
        }
        
        #caseModal .info-label {
            font-weight: 600;
            color: #4a5568;
            min-width: 140px;
            flex-shrink: 0;
        }
        
        #caseModal .info-value {
            color: #2d3748;
            flex: 1;
            word-wrap: break-word;
        }
        
        /* Modal responsiveness fixes */
        @media (max-width: 768px) {
            .fixed.inset-0 .bg-white {
                max-width: 95% !important;
                margin: 1rem !important;
            }
            
            .flex.items-center.gap-2.flex-wrap {
                justify-content: flex-start !important;
            }
            
            .flex.items-center.gap-2.flex-wrap > button,
            .flex.items-center.gap-2.flex-wrap > a {
                font-size: 0.75rem !important;
                padding: 0.375rem 0.75rem !important;
            }
        }
        
        /* Ensure consistent sidebar behavior */
        .main-content {
            transition: margin-left 0.3s ease, width 0.3s ease;
        }
        
        /* Make sure the table respects the sidebar */
        .cases-table-card {
            width: 100%;
            overflow-x: auto;
        }
        
        /* Print Individual Button Hover Effect */
        .print-individual-button:hover {
            background: #218838 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
        }
        
        /* Action Buttons Styling */
        .btn-group .btn {
            border-radius: 4px !important;
        }
        
        .view-case:hover {
            background-color: #eef2ff !important;
            border-color: #4f46e5 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.3);
        }
        
        .edit-case:hover {
            background-color: #f9fafb !important;
            border-color: #6b7280 !important;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(107, 114, 128, 0.3);
        }
        
        /* Responsive adjustments */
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
        /* Barangay cases table: mobile-friendly defaults */
        @media (max-width: 768px) {
            #barangay-cases-table th:not(:first-child):not(.actions-col),
            #barangay-cases-table td:not(:first-child):not(.actions-col) {
                display: none !important;
            }
            #barangay-cases-table th,
            #barangay-cases-table td {
                padding: 10px 12px !important;
                font-size: 0.9rem !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            #barangay-cases-table thead th:first-child { text-align: left; }
            #barangay-cases-table td.actions-col { text-align: right !important; }
            .case-subline { display: inline !important; }
        }

        /* prevent page from scrolling when a modal is open */
        .modal-open,
        .modal-open html,
        .modal-open body {
            overflow: hidden !important;
            height: 100vh !important;
        }

        /* Ensure overlay doesn't produce its own scrollbar */
        .modal-overlay { overflow: hidden; }

        /* Ensure only inner modal body scrolls */
        .modal-content { overflow: hidden; }
        .modal-content .overflow-auto { overflow: auto; -webkit-overflow-scrolling: touch; }

        /* Uniform button sizes */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 140px;          /* uniform width for text buttons */
            height: 44px;
            padding: 8px 16px !important; /* override inline padding */
            font-size: 0.95rem;
            border-radius: 8px !important;
            box-sizing: border-box;
        }

        /* Smaller fixed square icon buttons (table actions) */
        .btn-group .btn,
        a.view-case.inline-flex,
        a.edit-case.inline-flex {
            min-width: 40px !important;
            width: 40px !important;
            height: 36px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 0 !important;
            border-radius: 6px !important;
            box-sizing: border-box;
        }

        /* Ensure icons are centered and not offset by margins */
        .btn i, .btn .fas, .btn .far {
            margin: 0 !important;
            line-height: 1 !important;
        }

        /* Special: printed/secondary small buttons keep label but match width */
        .print-individual-button {
            min-width: 140px;
            padding: 8px 16px !important;
        }

        /* Make sure grouped text buttons (if any) keep consistent height */
        .btn.btn-sm {
            min-width: 110px;
            height: 36px;
            padding: 6px 12px !important;
            font-size: 0.88rem;
        }

        /* Responsive: reduce widths on narrow screens */
        @media (max-width: 640px) {
            .btn { min-width: 110px; height: 40px; padding: 8px 12px !important; font-size: 0.9rem; }
            .btn-group .btn,
            a.view-case.inline-flex,
            a.edit-case.inline-flex { width: 36px !important; height: 34px !important; min-width: 36px !important; }
        }

        /* single-pill badges that can wrap to multiple lines but stay one rounded container */
        .status-badge,
        .abuse-badge {
            display: inline-block;
            vertical-align: middle;
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.15;
            white-space: normal;      /* allow wrapping */
            word-break: break-word;
            text-align: center;
            max-width: 240px;         /* prevent extremely long one-line pills */
            box-sizing: border-box;
        }

        .abuse-badge {
            border: 1px solid transparent; /* color provided inline */
            background-clip: padding-box;
        }
    </style>
@endpush
    <!-- Fixed Header -->
    <header class="top-header">
        <div class="header-left">
            <h2>{{ $barangay->name }} Cases</h2>
        </div>
        <div class="header-right">
            @include('components.admin-notifications')
            <div class="user-menu">
                <div class="user-info" style="margin-top: -20px;">
                    <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>
    
    <div style="margin-top: 20px;">
        <!-- Back to List Button and Print Button -->
        <div style="margin-bottom: 20px; margin-left: 20px; display: flex; gap: 15px; align-items: center;">
            <a href="{{ route('admin-barangay-cases') }}" class="btn" style="background-color: #6a1b9a; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: background 0.2s;">
                <i class="fas fa-arrow-left"></i>
                <span>Back to Barangay List</span>
            </a>
            <a href="{{ route('admin.barangay-cases.print-individual', $barangay->id) }}" target="_blank" class="btn print-individual-button" style="background-color: #28a745; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: background 0.2s;">
                <i class="fas fa-print"></i>
                <span>Print All Cases</span>
            </a>
        </div>
        
        <!-- Cases Summary -->
        <div style="margin: 0 20px 20px 20px;">
            <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 20px;">
                <h3 style="margin: 0 0 15px 0; color: #6a1b9a; font-size: 1.2rem; font-weight: 600;">
                    <i class="fas fa-chart-bar" style="margin-right: 10px;"></i>
                    Cases Summary for {{ $barangay->name }}
                </h3>
                <div style="display: flex; gap: 30px; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 12px; height: 12px; background-color: #ffc107; border-radius: 50%;"></div>
                        <span style="font-weight: 600; color: #333;">Case Reported: {{ $cases->where('status', 'Case Reported')->count() }}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 12px; height: 12px; background-color: #fd7e14; border-radius: 50%;"></div>
                        <span style="font-weight: 600; color: #333;">Case Referred: {{ $cases->where('status', 'Case Referred')->count() }}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 12px; height: 12px; background-color: #28a745; border-radius: 50%;"></div>
                        <span style="font-weight: 600; color: #333;">Case Filed: {{ $cases->where('status', 'Case Filed')->count() }}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 12px; height: 12px; background-color: #6a1b9a; border-radius: 50%;"></div>
                        <span style="font-weight: 600; color: #333;">Total Cases: {{ $cases->total() }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Cases Table -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; display: flex; flex-direction: column; max-height: calc(100vh - 300px); margin: 0 20px 20px 20px;">
            <div style="padding: 20px; border-bottom: 1px solid #f0f0f0; background-color: #6a1b9a; color: white;">
                <h3 style="margin: 0; font-size: 1.1rem; font-weight: 500;">
                    <i class="fas fa-folder-open" style="margin-right: 10px;"></i>
                    Cases List ({{ $cases->total() }} total)
                </h3>
            </div>
            
            <div style="overflow-y: auto; flex: 1; padding: 0;">
                @if($cases->count() > 0)
                    <table id="barangay-cases-table" style="width: 100%; border-collapse: collapse; table-layout: fixed;">
                        <thead style="background-color: #f8f9fa; position: sticky; top: 0; z-index: 10;">
                            <tr>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; color: #6a1b9a; width: 15%; border-bottom: 2px solid #6a1b9a;">Case #</th>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; color: #6a1b9a; width: 15%; border-bottom: 2px solid #6a1b9a;">Date Reported</th>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; color: #6a1b9a; width: 20%; border-bottom: 2px solid #6a1b9a;">Victim Name</th>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; color: #6a1b9a; width: 20%; border-bottom: 2px solid #6a1b9a;">Type of Abuse</th>
                                <th style="padding: 15px 20px; text-align: left; font-weight: 500; color: #6a1b9a; width: 15%; border-bottom: 2px solid #6a1b9a;">Status</th>
                                <th class="actions-col" style="padding: 15px 20px; text-align: right; font-weight: 500; color: #6a1b9a; width: 15%; border-bottom: 2px solid #6a1b9a;">Actions</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.9rem;">
                            @foreach($cases as $case)
                                <tr style="border-bottom: 1px solid #f0f0f0; transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.backgroundColor=''">
                                    <td style="padding: 15px 20px;">
                                        <div style="display:flex; flex-direction:column; gap:4px;">
                                            <a href="{{ route('cases.show', $case->id) }}" 
                                               class="view-case"
                                               data-ajax-url="{{ route('cases.show', $case->id) }}"
                                               data-case-number="{{ $case->case_number }}"
                                               data-case-id="{{ $case->id }}"
                                               style="color: #6a1b9a; text-decoration: underline; cursor: pointer; font-weight:600;">{{ $case->case_number ?? 'N/A' }}</a>
                                            <span class="case-subline" style="display:none; color:#333; font-size:0.85rem;">{{ $case->victim_name ?? 'N/A' }}</span>
                                        </div>
                                    </td>
                                    <td style="padding: 15px 20px; color: #333;">
                                        {{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td style="padding: 15px 20px; color: #333;">
                                        {{ $case->victim_name ?? 'N/A' }}
                                    </td>
                                    <td style="padding: 15px 20px; color: #333;">
                                        @if($case->abuse_type)
                                            @php
                                                $abuseType = strtolower($case->abuse_type);
                                                $typeColor = '#' . \App\Http\Controllers\AdminController::getAbuseTypeColor($abuseType);
                                            @endphp
                                            <span class="abuse-badge" style="background-color: {{ $typeColor }}20; color: {{ $typeColor }}; border-color: {{ $typeColor }}40;">
                                                {{ ucfirst($case->abuse_type) }}
                                            </span>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td style="padding: 15px 20px;">
                                        @if($case->status)
                                            @php
                                                $statusColor = '#' . \App\Http\Controllers\AdminController::getStatusColor($case->status);
                                            @endphp
                                            <span class="status-badge" style="background-color: {{ $statusColor }}; color: #fff;">
                                                {{ $case->status }}
                                            </span>
                                        @else
                                            <span class="status-badge" style="background-color: #6c757d; color: #fff;">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="actions-col" style="padding: 15px 20px; text-align: right;">
                                        <div class="btn-group" role="group" style="display: inline-flex; gap: 4px;">
                                            <a href="{{ route('cases.show', $case->id) }}" 
                                               class="view-case inline-flex items-center justify-center px-3 py-1.5 border rounded text-sm text-indigo-600 hover:bg-indigo-50"
                                               data-ajax-url="{{ route('cases.show', $case->id) }}"
                                               data-case-number="{{ $case->case_number }}"
                                               data-case-id="{{ $case->id }}"
                                               title="View Details"
                                               style="display: inline-flex; align-items: center; justify-content: center; padding: 6px 12px; border: 1px solid #4f46e5; border-radius: 4px; font-size: 0.8rem; color: #4f46e5; transition: all 0.2s; text-decoration: none;">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('cases.edit', $case->id) }}" 
                                               class="edit-case inline-flex items-center justify-center px-3 py-1.5 border rounded text-sm text-gray-600 hover:bg-gray-50"
                                               data-ajax-url="{{ route('cases.edit', $case->id) }}"
                                               data-case-number="{{ $case->case_number }}"
                                               title="Edit Case"
                                               style="display: inline-flex; align-items: center; justify-content: center; padding: 6px 12px; border: 1px solid #6b7280; border-radius: 4px; font-size: 0.8rem; color: #6b7280; transition: all 0.2s; text-decoration: none;">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div style="padding: 60px 20px; text-align: center; color: #6c757d;">
                        <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.5; margin-bottom: 20px;"></i>
                        <h4 style="margin: 0 0 10px 0; font-weight: 500;">No Cases Found</h4>
                        <p style="margin: 0; font-size: 0.9rem;">There are no cases recorded for {{ $barangay->name }} yet.</p>
                    </div>
                @endif
            </div>
            
            @if($cases->hasPages())
                <!-- Pagination -->
                <div style="padding: 20px; border-top: 1px solid #f0f0f0; background-color: #f8f9fa;">
                    {{ $cases->links() }}
                </div>
            @endif
        </div>
    </div>

@push('scripts')
    {{-- Ensure Alpine is available for x-data / x-show / @event.window directives --}}
    <script src="https://unpkg.com/alpinejs@3.12.0/dist/cdn.min.js" defer></script>
    {{-- Optionally include SweetAlert globally if not already included by layout --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/scroll-behavior.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Only remove inline styles so CSS media queries always control modal position
        function updateModalPositioning() {
            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.style.left = '';
                overlay.style.width = '';
            });
        }
        document.addEventListener('sidebar-toggled', function() {
            setTimeout(updateModalPositioning, 50);
        });
        window.addEventListener('resize', updateModalPositioning);
        updateModalPositioning();
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                    updateModalPositioning();
                }
            });
        });
        observer.observe(document.body, {
            attributes: true,
            attributeFilter: ['class']
        });

        document.querySelectorAll('.view-case').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ajaxUrl = this.dataset.ajaxUrl;
                if (!ajaxUrl) return;
                e.preventDefault();

                const loadingHtml = `<div class="text-center py-8"><svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg><p class="mt-3 text-sm text-gray-600">Loading case details...</p></div>`;
                
                window.dispatchEvent(new CustomEvent('open-case-modal', { detail: { content: loadingHtml } }));

                fetch(ajaxUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }})
                    .then(r => r.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const printUrl = doc.querySelector('a.modal-print-link, a[href*="/print"]')?.getAttribute('href') || '#';
                        const caseNumber = doc.querySelector('[data-case-number]')?.dataset.caseNumber || '';
                        const caseId = doc.querySelector('[data-case-id]')?.dataset.caseId || '';

                        window.dispatchEvent(new CustomEvent('open-case-modal', {
                            detail: { content: html, printUrl: printUrl, caseNumber: caseNumber, caseId: caseId }
                        }));
                    })
                    .catch(err => {
                        console.error('Failed to load case details:', err);
                        window.dispatchEvent(new CustomEvent('open-case-modal', {
                            detail: { content: '<div class="text-center py-8"><p class="text-sm text-gray-600">Failed to load case details.</p></div>' }
                        }));
                    });
            });
        });

        document.querySelectorAll('.edit-case').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ajaxUrl = this.dataset.ajaxUrl;
                const caseNumber = this.dataset.caseNumber || '';
                if (!ajaxUrl) return;
                e.preventDefault();

                const loadingHtml = `<div class="text-center py-8"><svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg><p class="mt-3 text-sm text-gray-600">Loading edit form...</p></div>`;
                
                window.dispatchEvent(new CustomEvent('open-edit-modal', { detail: { content: loadingHtml, caseNumber: caseNumber } }));

                fetch(ajaxUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                    .then(r => r.text())
                    .then(html => {
                        window.dispatchEvent(new CustomEvent('open-edit-modal', { detail: { content: html, caseNumber: caseNumber } }));
                        setTimeout(() => attachEditFormHandler(), 100);
                    })
                    .catch(err => {
                        console.error('Failed to load edit form:', err);
                        window.dispatchEvent(new CustomEvent('open-edit-modal', {
                            detail: { content: '<div class="text-center py-8"><p class="text-sm text-gray-600">Failed to load edit form.</p></div>', caseNumber: caseNumber }
                        }));
                    });
        });
    });

    // --- START: sidebar width CSS variable helper ---
    function getSidebarElement() {
        return document.querySelector('.sidebar, #sidebar, .main-sidebar, .app-sidebar, .layout-sidebar');
    }

    function computeSidebarWidth() {
        // Mobile: treat sidebar as 0
        if (window.innerWidth <= 768) return 0;

        const el = getSidebarElement();
        if (el) {
            const style = getComputedStyle(el);
            if (style.display !== 'none' && style.visibility !== 'hidden') {
                const rect = el.getBoundingClientRect();
                if (rect.width > 0) return Math.round(rect.width);
            }
        }

        // Fallback to body class if your app toggles it
        if (document.body.classList.contains('sidebar-collapsed')) return 80;
        // default expanded width
        return 250;
    }

    function setSidebarCssVar() {
        const w = computeSidebarWidth();
        document.documentElement.style.setProperty('--sidebar-width', w + 'px');
        // ensure CSS-driven overlay recalculates
        document.querySelectorAll('.modal-overlay').forEach(ov => {
            // force reflow for smooth transition
            ov.style.willChange = 'left, width';
            ov.getBoundingClientRect();
            // remove inline override if present (keep CSS controlling)
            ov.style.left = '';
            ov.style.width = '';
            // clear will-change after short delay
            setTimeout(() => ov.style.willChange = '', 300);
        });
    }

    // Run on load
    setSidebarCssVar();

    // Run on window resize
    window.addEventListener('resize', function() {
        setSidebarCssVar();
    });

    // If your sidebar emits a custom event when toggled, listen to it
    document.addEventListener('sidebar-toggled', function() {
        // small delay if sidebar transition exists
        setTimeout(setSidebarCssVar, 120);
    });

    // Watch for body class changes (in case some script toggles body.sidebar-collapsed)
    const bodyObserver = new MutationObserver(function(mutations) {
        for (const m of mutations) {
            if (m.type === 'attributes' && m.attributeName === 'class') {
                setSidebarCssVar();
            }
        }
    });
    bodyObserver.observe(document.body, { attributes: true });

    // Also update when modal opens via the custom events you dispatch
    window.addEventListener('open-case-modal', setSidebarCssVar);
    window.addEventListener('open-edit-modal', setSidebarCssVar);
    // --- END: sidebar width CSS variable helper ---
    });

    function closeEditModal() {
        const editModal = document.getElementById('editCaseModal');
        if (editModal && editModal.__x) editModal.__x.$data.open = false;
    }

    function attachEditFormHandler() {
        const form = document.getElementById('edit-case-form-modal');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const actionUrl = this.action;
            
            Swal.fire({ title: 'Updating Case', html: '<div class="text-center"><i class="fas fa-spinner fa-spin text-4xl text-purple-500 mb-3"></i><p class="text-gray-700">Please wait...</p></div>', showConfirmButton: false, allowOutsideClick: false });
            
            fetch(actionUrl, { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }})
            .then(response => response.redirected ? window.location.href = response.url : response.json())
            .then(data => {
                if (data && data.success) {
                    Swal.fire({ title: 'Success!', text: data.message || 'Case updated successfully', icon: 'success', confirmButtonText: 'OK' })
                    .then(() => { closeEditModal(); window.location.reload(); });
                } else if (data && !data.success) {
                    let errorMessage = data.message || 'Update failed';
                    if (data.errors) errorMessage += '\n\nErrors:\n' + Object.values(data.errors).flat().join('\n');
                    Swal.fire({ title: 'Validation Error!', text: errorMessage, icon: 'error', confirmButtonText: 'OK' });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({ title: 'Error!', text: error.message || 'Failed to update case. Please try again.', icon: 'error', confirmButtonText: 'OK' });
            });
        });
    }
    </script>
@endpush

@endsection
