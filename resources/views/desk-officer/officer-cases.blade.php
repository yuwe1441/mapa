@extends('layouts.desk-officer')

@section('title', 'Cases - WCPU Desk Officer')

@push('modals')
<!-- Alpine modal (hidden by default). We'll toggle via Alpine `openModal` state. -->
<div x-data="{ open: false, content: '', caseNumber: '', caseId: '', printUrl: '', editUrl: '', referUrl: '', victimEmail: '' }" 
     x-cloak 
     @open-case-modal.window="open = true; content = $event.detail.content; caseNumber = $event.detail.caseNumber || ''; caseId = $event.detail.caseId || ''; printUrl = $event.detail.printUrl || '#'; editUrl = $event.detail.editUrl || '#'; referUrl = $event.detail.referUrl || '#'; victimEmail = $event.detail.victimEmail || '';"
     id="caseModal">
  <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-hidden flex flex-col">
      <!-- Header with title and action buttons -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between p-4 border-b gap-3">
        <div>
          <h5 class="text-lg font-semibold" x-text="'Case #' + caseNumber">Case Details</h5>
          <small class="text-gray-500">Viewing case details</small>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
          <a :href="referUrl" class="btn btn-success btn-sm">
            <i class="fas fa-share-square me-1"></i> Refer Case
          </a>
          <a :href="printUrl" target="_blank" rel="noopener" class="btn btn-primary btn-sm">
            <i class="fas fa-print me-1"></i> Print
          </a>
          <button @click="open = false" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
          </button>
        </div>
      </div>
      
      <!-- Content area -->
      <div class="p-4 overflow-auto flex-1" x-html="content">
        <!-- content loaded dynamically via fetch when opening -->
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

<!-- Refer Case Modal -->
<div x-data="{ 
       open: false, 
       caseId: '', 
       recipients: [], 
       selectedRecipients: [],
       loading: true,
       selectAll: false,
       async loadRecipients() {
         this.loading = true;
         try {
           const response = await fetch('{{ route('api.recipients') }}');
           const data = await response.json();
           if (data.success) {
             this.recipients = data.recipients;
           }
         } catch (error) {
           console.error('Error loading recipients:', error);
         } finally {
           this.loading = false;
         }
       },
       toggleSelectAll() {
         if (this.selectAll) {
           this.selectedRecipients = this.recipients.map(r => r.email);
         } else {
           this.selectedRecipients = [];
         }
       }
     }" 
     x-cloak
     @open-refer-modal.window="open = true; caseId = $event.detail.caseId; loadRecipients();"
     @close-refer-modal.window="open = false; selectedRecipients = []; selectAll = false;"
     id="referModal">
  <div x-show="open" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6">
      <div class="mb-4">
        <h5 class="text-lg font-semibold"><i class="fas fa-share-square me-2"></i>Refer Case</h5>
      </div>
      <p class="text-sm mb-3">Select recipient(s) to send this case report:</p>
      
      <div class="bg-gray-50 border border-gray-200 rounded p-3 max-h-48 overflow-auto mb-3">
        <div class="mb-2" x-show="!loading && recipients.length > 0">
          <input type="checkbox" id="selectAllRecipients" class="me-2" x-model="selectAll" @change="toggleSelectAll()">
          <label for="selectAllRecipients" class="text-sm cursor-pointer">Select All</label>
        </div>
        <div class="recipient-list">
          <template x-if="loading">
            <p class="text-sm text-gray-500">Loading recipients...</p>
          </template>
          <template x-if="!loading && recipients.length === 0">
            <p class="text-sm text-gray-500">No recipients found</p>
          </template>
          <template x-if="!loading && recipients.length > 0">
            <div>
              <template x-for="recipient in recipients" :key="recipient.id">
                <div class="mb-2">
                  <input type="checkbox" :id="'recipient-' + recipient.id" :value="recipient.email" x-model="selectedRecipients" class="me-2">
                  <label :for="'recipient-' + recipient.id" class="text-sm cursor-pointer">
                    <span x-text="recipient.name"></span>
                    <small class="text-gray-500">
                      <span x-show="recipient.role" x-text="' - ' + recipient.role"></span>
                      <span x-show="recipient.email" x-text="' (' + recipient.email + ')'"></span>
                    </small>
                  </label>
                </div>
              </template>
            </div>
          </template>
        </div>
      </div>
      
      <small class="text-gray-600 text-xs">A PDF copy of the case report will be attached.</small>
      
      <div class="flex gap-2 mt-4">
        <button @click="open = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
          <i class="fas fa-times me-1"></i> Cancel
        </button>
        <button @click="submitRefer(caseId, selectedRecipients)" :disabled="selectedRecipients.length === 0" class="px-4 py-2 rounded text-white hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed" style="background: linear-gradient(135deg,#7c3299,#6a1b9a);">
          <i class="fas fa-paper-plane me-1"></i> Send Now
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Send Copy Modal -->
<div x-data="{ open: false, caseId: '', emailAddress: '' }" 
     x-cloak
     @open-send-copy-modal.window="open = true; caseId = $event.detail.caseId; emailAddress = $event.detail.victimEmail || '';"
     @close-send-copy-modal.window="open = false; emailAddress = '';"
     id="sendCopyModal">
  <div x-show="open" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 p-6">
      <div class="mb-4">
        <h5 class="text-lg font-semibold"><i class="fas fa-envelope me-2"></i>Send Case Copy</h5>
      </div>
      <p class="text-sm mb-3">A PDF copy of this case report will be sent to the victim's email address:</p>
      
      <div class="mb-4">
        <label for="emailInput" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
        <div class="w-full px-3 py-2 border border-gray-200 rounded-md bg-gray-50 text-gray-700 font-medium">
          <span x-text="emailAddress || 'No email address available'"></span>
        </div>
        <input type="hidden" x-model="emailAddress" required>
      </div>
      
      <small class="text-gray-600 text-xs block">A PDF snapshot of current case details will be attached.</small>
      
      <div class="flex gap-2 mt-4">
        <button @click="open = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
          <i class="fas fa-times me-1"></i> Cancel
        </button>
        <button @click="submitSendCopy(caseId, emailAddress)" :disabled="!emailAddress || emailAddress.trim() === ''" class="px-4 py-2 rounded text-white hover:opacity-90 disabled:opacity-50 disabled:cursor-not-allowed" style="background: linear-gradient(135deg,#7c3299,#6a1b9a);">
          <i class="fas fa-paper-plane me-1"></i> Send Now
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Case Modal -->
<div x-data="{ open: false, content: '', caseNumber: '' }" 
     x-cloak
     @open-edit-modal.window="open = true; content = $event.detail.content; caseNumber = $event.detail.caseNumber || '';"
     @close-edit-modal.window="open = false"
     id="editCaseModal">
  <div x-show="open" x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl max-h-[90vh] overflow-hidden flex flex-col">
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
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/desk-officer.css') }}">
    <style>
        /* Print-specific content will be controlled later via JS; keep original print CSS embedded for generated print window */
        [x-cloak] { display: none !important; }
        
        /* Modal content styles */
        #caseModal .case-details dt { 
            font-weight: 600; 
            margin-top: 0.75rem; 
            margin-bottom: 0.25rem;
            color: #4b5563;
        }
        #caseModal .case-details dd { 
            margin-bottom: 0.5rem; 
            margin-left: 0;
            color: #1f2937;
        }
        #caseModal .case-details .card {
            border: 1px solid #e5e7eb;
        }
        #caseModal .case-details .card-header {
            background-color: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: 0.75rem 1rem;
        }
        #caseModal .case-details .card-body {
            padding: 1rem;
        }
        
        /* Edit modal form styles */
        #editCaseModal .case-form-container {
            max-width: 100%;
        }
        #editCaseModal .form-card {
            box-shadow: none;
            border: none;
        }
        #editCaseModal .required-field {
            color: #dc3545;
        }
    </style>
@endpush

@section('content')
<!-- Print Content (hidden on screen, visible on print popup) -->
<div class="print-content hidden">
    <div class="print-header">
        <h1>Women and Children Protection Unit</h1>
        <h2>{{ $barangayName }} Barangay Cases Report</h2>
        <div class="print-info">
            Generated on: {{ now()->format('F j, Y \a\t g:i A') }} ({{ now()->format('T') }})<br>
            Total Cases: {{ $stats['total_cases'] ?? 0 }}
        </div>
    </div>

    <div class="print-summary-section">
        <div class="print-summary-title">{{ $barangayName }} Cases Summary</div>
        <div class="print-summary-stats">
            <div class="print-summary-stat">
                <span class="print-number">{{ $stats['total_cases'] ?? 0 }}</span>
                <div class="print-label">Total Cases</div>
            </div>
            <div class="print-summary-stat">
                <span class="print-number">{{ $stats['pending_cases'] ?? 0 }}</span>
                <div class="print-label">Pending Cases</div>
            </div>
            <div class="print-summary-stat">
                <span class="print-number">{{ $stats['resolved_cases'] ?? 0 }}</span>
                <div class="print-label">Case Filed</div>
            </div>
        </div>
    </div>

    @if($cases->count() > 0)
        <table class="print-cases-table">
            <thead>
                <tr>
                    <th style="width: 16%;">Case Number</th>
                    <th style="width: 16%;">Date Reported</th>
                    <th style="width: 24%;">Victim Name</th>
                    <th style="width: 20%;">Type of Abuse</th>
                    <th style="width: 12%;">Status</th>
                    <th style="width: 12%;">Date Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cases as $case)
                    <tr>
                        <td class="print-case-number">{{ $case->case_number ?? 'N/A' }}</td>
                        <td>{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('M d, Y') : 'N/A' }}</td>
                        <td>{{ $case->victim_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($case->abuse_type ?? 'N/A') }}</td>
                        <td class="print-status">{{ $case->status ?? 'Pending' }}</td>
                        <td>{{ $case->created_at ? $case->created_at->format('M d, Y') : 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="print-no-cases">
            <h3>No Cases Found</h3>
            <p>There are no cases recorded for {{ $barangayName }} barangay at this time.</p>
        </div>
    @endif

    <div class="print-footer">
        <p>This report was generated automatically by the WCPU Case Management System.</p>
        <p>{{ $barangayName }} Barangay Cases Report - {{ now()->format('F j, Y \a\t g:i A') }} ({{ now()->format('T') }})</p>
    </div>
</div>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div class="w-full sm:w-auto text-center sm:text-left">
        <h2 class="text-2xl font-semibold whitespace-nowrap">Cases Management</h2>
        <p class="text-sm text-gray-500">Viewing cases for {{ $barangayName }}</p>
    </div>

    <div class="flex items-center gap-3 w-full sm:w-auto justify-center sm:justify-end">
        <button onclick="printAllCases()" class="inline-flex items-center gap-2 px-3 py-2 rounded bg-green-600 text-white hover:bg-green-700">
            <i class="fas fa-print"></i> <span>Print All Cases</span>
        </button>
        <a href="{{ route('desk-officer.cases.create') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded bg-purple-700 text-white hover:bg-purple-800">
            <i class="fas fa-plus"></i> <span>New Case</span>
        </a>
    </div>
</div>

<!-- Search + Filter -->
<div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-4">
    <div class="relative w-full sm:max-w-md">
        <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        <input id="case-search" type="text" placeholder="Search cases..." class="w-full pl-10 pr-4 py-2 border rounded-md text-sm focus:ring-2 focus:ring-indigo-200 focus:border-indigo-300">
    </div>

    <div class="flex items-center gap-2">
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="inline-flex items-center gap-2 px-3 py-2 border rounded-md bg-white text-sm hover:bg-gray-50">
                <i class="fas fa-filter"></i> Filter
                <svg :class="{ 'rotate-180': open }" class="h-4 w-4 transition-transform" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-56 bg-white border rounded-md shadow-lg z-40" style="max-height: 300px; overflow-y: auto;">
                <a href="#" data-status="" class="block px-4 py-2 text-sm filter-option" data-status="">All Cases ({{ $stats['total_cases'] ?? 0 }})</a>
                <a href="#" data-status="Case Reported" class="block px-4 py-2 text-sm filter-option">
                    Case Reported ({{ $stats['case_reported'] ?? 0 }})
                </a>
                <a href="#" data-status="Case Referred" class="block px-4 py-2 text-sm filter-option">
                    Case Referred ({{ $stats['case_referred'] ?? 0 }})
                </a>
                <a href="#" data-status="Case Filed" class="block px-4 py-2 text-sm filter-option">
                    Case Filed ({{ $stats['case_filed'] ?? 0 }})
                </a>
                <div class="border-t my-1"></div>
                @foreach($caseTypes->sortByDesc('cases_count') as $type)
                    <a href="#" data-type="{{ $type->id }}" class="block px-4 py-2 text-sm filter-option">{{ $type->republic_act }} ({{ $type->cases_count }})</a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Cases Table -->
<div class="overflow-x-auto">
    <table class="min-w-full bg-white rounded-lg overflow-hidden shadow-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Case #</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Date Reported</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Victim Name</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Type of Case</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Status</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600">Last Updated</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-600 no-print">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cases as $case)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-3 font-semibold">#{{ $case->case_number }}</td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ $case->created_at->format('M d, Y') }}</td>
                <td class="px-4 py-3">{{ $case->victim_name }}</td>
                <td class="px-4 py-3">{{ $case->abuse_type }}</td>
                <td class="px-4 py-3">
                    @php
                        // get hex from controller helper (expects no '#')
                        $hex = \App\Http\Controllers\DeskOfficerController::getStatusColor($case->status);
                        // fallback and normalization to 6-digit hex
                        $hex = preg_match('/^[0-9a-fA-F]{6}$/', $hex) ? $hex : '6c757d';
                        $bgColor = '#' . $hex;
                        // convert to RGB
                        $r = hexdec(substr($hex, 0, 2));
                        $g = hexdec(substr($hex, 2, 2));
                        $b = hexdec(substr($hex, 4, 2));
                        // compute luminance to choose black or white text for contrast
                        $luminance = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
                        $textColor = $luminance > 186 ? '#111' : '#fff';
                    @endphp
                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
                        {{ $case->status === 'Resolved' ? 'Case Filed' : $case->status }}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-600">{{ $case->updated_at->format('M d, Y') }}</td>
                <td class="px-4 py-3 no-print">
                    <div class="inline-flex gap-2">
                        <!-- View Details: opens Alpine modal and loads content via fetch if data-ajax attr provided -->
                        <a href="{{ route('desk-officer.cases.show', ['hash' => encrypt($case->id)]) }}"
                           class="view-case inline-flex items-center justify-center px-3 py-1.5 border rounded text-sm text-indigo-600 hover:bg-indigo-50"
                           data-ajax-url="{{ route('desk-officer.cases.show', ['hash' => encrypt($case->id)]) }}"
                           title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('desk-officer.cases.edit', ['hash' => encrypt($case->id)]) }}"
                           class="edit-case inline-flex items-center justify-center px-3 py-1.5 border rounded text-sm text-gray-600 hover:bg-gray-50"
                           data-ajax-url="{{ route('desk-officer.cases.edit', ['hash' => encrypt($case->id)]) }}"
                           data-case-number="{{ $case->case_number }}"
                           title="Edit Case">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center px-4 py-8 text-gray-500">No cases found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('case-search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                // ignore rows that are "no results" sentinel
                if (row.querySelector('td') === null) return;
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // Filter functionality (links with .filter-option)
    const filterOptions = document.querySelectorAll('.filter-option');
    filterOptions.forEach(option => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.dataset.status || '';
            const type = this.dataset.type || '';

            // update active state (visual)
            filterOptions.forEach(opt => opt.classList.remove('bg-indigo-50', 'text-indigo-700'));
            this.classList.add('bg-indigo-50', 'text-indigo-700');

            // Update URL and navigate (reset to page=1)
            const url = new URL(window.location.href);
            if (status) {
                url.searchParams.set('status', status);
                url.searchParams.delete('type');
            } else if (type) {
                url.searchParams.set('type', type);
                url.searchParams.delete('status');
            } else {
                url.searchParams.delete('status');
                url.searchParams.delete('type');
            }
            url.searchParams.set('page', '1');
            window.location.href = url.toString();
        });
    });

    // Highlight active filter option from URL
    (function highlightActiveFilter() {
        const urlParams = new URLSearchParams(window.location.search);
        const statusFilter = urlParams.get('status');
        const typeFilter = urlParams.get('type');

        if (statusFilter) {
            const el = document.querySelector(`.filter-option[data-status="${statusFilter}"]`);
            if (el) el.classList.add('bg-indigo-50', 'text-indigo-700');
        } else if (typeFilter) {
            const el = document.querySelector(`.filter-option[data-type="${typeFilter}"]`);
            if (el) el.classList.add('bg-indigo-50', 'text-indigo-700');
        } else {
            const el = document.querySelector('.filter-option[data-status=""]');
            if (el) el.classList.add('bg-indigo-50', 'text-indigo-700');
        }
    })();

    // Modal behavior: AJAX loader when clicking ".view-case"
    // Intercept clicks and open content in modal instead of navigating to new page
    document.querySelectorAll('.view-case').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ajaxUrl = this.dataset.ajaxUrl;
            console.log('View case clicked:', ajaxUrl);
            if (!ajaxUrl) return; // do normal navigation

            // Always prevent default navigation and show modal
            e.preventDefault();

            // Show loading state immediately by dispatching event with loading content
            const loadingHtml = `
                <div class="text-center py-8">
                    <svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <p class="mt-3 text-sm text-gray-600">Loading case details...</p>
                </div>
            `;
            
            window.dispatchEvent(new CustomEvent('open-case-modal', {
                detail: { content: loadingHtml, editUrl: '#' }
            }));

            // Fetch the actual content
            fetch(ajaxUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                .then(r => r.text())
                .then(html => {
                    // Parse the HTML to extract metadata
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Extract URLs and data from hidden elements in the HTML
                    const editLink = doc.querySelector('a.modal-edit-link, a[href*="/edit"]');
                    const editUrl = editLink ? editLink.getAttribute('href') : '#';
                    
                    const printLink = doc.querySelector('a.modal-print-link, a[href*="/print"]');
                    const printUrl = printLink ? printLink.getAttribute('href') : '#';
                    
                    const referLink = doc.querySelector('a.modal-refer-link, a[href*="/refer"]');
                    const referUrl = referLink ? referLink.getAttribute('href') : '#';
                    
                    const caseNumber = doc.querySelector('[data-case-number]')?.dataset.caseNumber || '';
                    const caseId = doc.querySelector('[data-case-id]')?.dataset.caseId || '';
                    const victimEmail = doc.querySelector('[data-victim-email]')?.dataset.victimEmail || '';

                    // Dispatch event to update modal content with all data
                    window.dispatchEvent(new CustomEvent('open-case-modal', {
                        detail: { 
                            content: html, 
                            editUrl: editUrl,
                            printUrl: printUrl,
                            referUrl: referUrl,
                            caseNumber: caseNumber,
                            caseId: caseId,
                            victimEmail: victimEmail
                        }
                    }));
                })
                .catch(err => {
                    console.error('Failed to load case details:', err);
                    const errorHtml = `
                        <div class="text-center py-8">
                            <svg class="h-12 w-12 text-red-400 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-gray-600">Failed to load case details.</p>
                            <button onclick="window.location.href='${this.href}'" class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Open in new page</button>
                        </div>
                    `;
                    window.dispatchEvent(new CustomEvent('open-case-modal', {
                        detail: { content: errorHtml, editUrl: '#' }
                    }));
                });
        });
    });

    // Edit Case Modal behavior
    document.querySelectorAll('.edit-case').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ajaxUrl = this.dataset.ajaxUrl;
            const caseNumber = this.dataset.caseNumber || '';
            console.log('Edit case clicked:', ajaxUrl);
            
            if (!ajaxUrl) return; // do normal navigation

            // Prevent default navigation and show modal
            e.preventDefault();

            // Show loading state
            const loadingHtml = `
                <div class="text-center py-8">
                    <svg class="animate-spin h-8 w-8 text-gray-400 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    <p class="mt-3 text-sm text-gray-600">Loading edit form...</p>
                </div>
            `;
            
            window.dispatchEvent(new CustomEvent('open-edit-modal', {
                detail: { content: loadingHtml, caseNumber: caseNumber }
            }));

            // Fetch the edit form
            fetch(ajaxUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                .then(r => r.text())
                .then(html => {
                    // Dispatch event to update modal content
                    window.dispatchEvent(new CustomEvent('open-edit-modal', {
                        detail: { content: html, caseNumber: caseNumber }
                    }));
                    
                    // Attach form submit handler after content is loaded
                    setTimeout(() => attachEditFormHandler(), 100);
                })
                .catch(err => {
                    console.error('Failed to load edit form:', err);
                    const errorHtml = `
                        <div class="text-center py-8">
                            <svg class="h-12 w-12 text-red-400 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-sm text-gray-600">Failed to load edit form.</p>
                            <button onclick="window.location.href='${this.href}'" class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Open in new page</button>
                        </div>
                    `;
                    window.dispatchEvent(new CustomEvent('open-edit-modal', {
                        detail: { content: errorHtml, caseNumber: caseNumber }
                    }));
                });
        });
    });

    // Delegated handler: close edit modal when injected form's Cancel button is clicked
    document.addEventListener('click', function(e) {
        const btn = e.target.closest && e.target.closest('#cancel-edit-button');
        if (!btn) return;
        // Dispatch custom event (keeps existing handlers consistent)
        window.dispatchEvent(new CustomEvent('close-edit-modal'));
        // Also try to directly close Alpine modal if available
        const editModal = document.getElementById('editCaseModal');
        if (editModal && editModal.__x && editModal.__x.$data && typeof editModal.__x.$data.open !== 'undefined') {
            editModal.__x.$data.open = false;
        }
    });

}); // DOMContentLoaded

// Function to close edit modal
function closeEditModal() {
    const editModal = document.getElementById('editCaseModal');
    if (editModal && editModal.__x) {
        editModal.__x.$data.open = false;
    }
}

// Function to attach form submit handler
function attachEditFormHandler() {
    const form = document.getElementById('edit-case-form-modal');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const actionUrl = this.action;
        
        // Show loading state
        Swal.fire({
            title: 'Updating Case',
            html: '<div class="text-center"><i class="fas fa-spinner fa-spin text-4xl text-purple-500 mb-3"></i><p class="text-gray-700">Please wait...</p></div>',
            showConfirmButton: false,
            allowOutsideClick: false
        });
        
        fetch(actionUrl, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (response.redirected) {
                // If redirected, follow the redirect
                window.location.href = response.url;
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data) {
                Swal.fire({
                    title: 'Success!',
                    text: 'Case updated successfully',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    closeEditModal();
                    window.location.reload();
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                title: 'Error!',
                text: 'Failed to update case. Please try again.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
    });
}

// Functions for Refer Case and Send Copy modals
async function submitRefer(caseId, selectedRecipients) {
    if (!caseId) {
        Swal.fire('Error', 'Case ID not found', 'error');
        return;
    }
    
    if (!selectedRecipients || selectedRecipients.length === 0) {
        Swal.fire('Error', 'Please select at least one recipient', 'warning');
        return;
    }
    
    // Show loading state
    Swal.fire({
        title: 'Referring Case',
        html: '<div class="text-center"><i class="fas fa-spinner fa-spin text-4xl text-purple-500 mb-3"></i><p class="text-gray-700">Sending emails...</p></div>',
        showConfirmButton: false,
        allowOutsideClick: false
    });
    
    try {
        const response = await fetch(`/admin/cases/${caseId}/refer`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                recipients: selectedRecipients
            })
        });
        
        // Try to parse JSON regardless of status to get error message
        let data;
        try {
            data = await response.json();
        } catch (parseError) {
            console.error('Failed to parse JSON:', parseError);
            throw new Error('Invalid server response');
        }
        
        if (response.ok && data.success) {
            // Close the refer modal by dispatching a custom event
            window.dispatchEvent(new CustomEvent('close-refer-modal'));
            
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Reload the page to update case status and dashboard counts
                window.location.reload();
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message || 'Failed to refer case',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        console.error('Error referring case:', error);
        Swal.fire({
            title: 'Error',
            text: error.message || 'An error occurred while referring the case',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

async function submitSendCopy(caseId, emailAddress) {
    if (!caseId) {
        Swal.fire('Error', 'Case ID not found', 'error');
        return;
    }
    
    if (!emailAddress || emailAddress.trim() === '') {
        Swal.fire('Error', 'Please enter an email address', 'warning');
        return;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailAddress)) {
        Swal.fire('Error', 'Please enter a valid email address', 'warning');
        return;
    }
    
    // Show loading state
    Swal.fire({
        title: 'Sending Copy',
        html: '<div class="text-center"><i class="fas fa-spinner fa-spin text-4xl text-purple-500 mb-3"></i><p class="text-gray-700">Sending email...</p></div>',
        showConfirmButton: false,
        allowOutsideClick: false
    });
    
    try {
        const formData = new FormData();
        formData.append('victim_email', emailAddress);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
        
        const response = await fetch(`/admin/cases/${caseId}/send-copy`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        // Check if response is ok
        if (response.ok) {
            // Close the send copy modal by dispatching event
            window.dispatchEvent(new CustomEvent('close-send-copy-modal'));
            
            Swal.fire({
                title: 'Success!',
                text: 'Case copy sent successfully',
                icon: 'success',
                confirmButtonText: 'OK'
            });
        } else {
            const errorText = await response.text();
            Swal.fire({
                title: 'Error',
                text: 'Failed to send case copy',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    } catch (error) {
        console.error('Error sending case copy:', error);
        Swal.fire({
            title: 'Error',
            text: 'An error occurred while sending the case copy',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    }
}

// Print All Cases Function (keeps SweetAlert, then builds print window)
function printAllCases() {
    Swal.fire({
        title: 'Print All Cases',
        text: 'Are you sure you want to print all cases for {{ $barangayName }}?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, print them!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            const printContent = document.querySelector('.print-content').innerHTML;
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>VAWC Cases Report</title>
                    <style>
                        @page { margin: 0.5in; size: A4; }
                        * { margin: 0; padding: 0; box-sizing: border-box; }
                        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; background: white; -webkit-print-color-adjust: exact; color-adjust: exact; }
                        .print-header { text-align: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #6a1b9a; }
                        .print-header h1 { font-size: 24px; color: #6a1b9a; margin-bottom: 5px; font-weight: bold; }
                        .print-header h2 { font-size: 18px; color: #333; margin-bottom: 10px; word-wrap: break-word; max-width: 80%; margin-left: auto; margin-right: auto; }
                        .print-header .print-info { font-size: 11px; color: #666; margin-top: 10px; }
                        .print-summary-section { margin-bottom: 30px; background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #dee2e6; }
                        .print-summary-title { font-size: 16px; font-weight: bold; color: #6a1b9a; margin-bottom: 15px; }
                        .print-summary-stats { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px; }
                        .print-summary-stat { text-align: center; flex: 1; min-width: 150px; }
                        .print-summary-stat .print-number { font-size: 24px; font-weight: bold; color: #6a1b9a; display: block; }
                        .print-summary-stat .print-label { font-size: 12px; color: #666; margin-top: 5px; }
                        .print-cases-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
                        .print-cases-table th { background: #6a1b9a; color: white; padding: 10px 8px; text-align: center; font-weight: 500; font-size: 11px; border: 1px solid #5a1585; }
                        .print-cases-table td { padding: 8px; border: 1px solid #dee2e6; vertical-align: top; text-align: center; }
                        .print-cases-table tr:nth-child(even) { background: #f8f9fa; }
                        .print-case-number { font-weight: 600; color: #6a1b9a; }
                        .print-status { font-weight: 500; text-align: center; }
                        .print-no-cases { text-align: center; padding: 40px 20px; color: #666; font-style: italic; }
                        .print-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #dee2e6; text-align: center; font-size: 10px; color: #666; }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        }
    });
}
</script>
@endpush


@endsection
