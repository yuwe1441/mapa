{{-- filepath: c:\Users\USER\WCPU_WEB\resources\views\desk-officer\referrals.blade.php --}}
@extends('layouts.desk-officer')

@section('content')
<div class="container-fluid">
    <!-- Referral Registry Table -->
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">REFERRAL REGISTRY</h5>
            <a href="{{ route('desk-officer.referrals.print-all') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-download"></i> Download PDF
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" id="printableTable">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 150px;">Name of client</th>
                            <th style="width: 50px;">Age</th>
                            <th style="width: 50px;">Sex</th>
                            <th style="width: 120px;">Service/s needed</th>
                            <th style="width: 150px;">Referring/Receiving agency</th>
                            <th style="width: 100px;">From/to whom</th>
                            <th style="width: 100px;">Date of referral</th>
                            <th style="width: 100px;">Date referral received/sent</th>
                            <th style="width: 150px;">Action taken by receiving organization</th>
                            <th style="width: 100px;">By whom</th>
                            <th style="width: 120px;">Remarks</th>
                            <th style="width: 80px;" class="actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($referrals as $referral)
                        <tr>
                            <td>
                                <a href="{{ route('desk-officer.referrals.show', $referral->id) }}" class="text-decoration-none">
                                    {{ $referral->client_name }}
                                </a>
                                <br>
                                <small class="text-muted">{{ $referral->referral_number }}</small>
                            </td>
                            <td>{{ $referral->client_age }}</td>
                            <td>{{ $referral->client_sex }}</td>
                            <td><small>{{ Str::limit($referral->specific_services_requested, 50) }}</small></td>
                            <td>
                                {{ $referral->recipient_name }}
                                <br>
                                <small class="text-muted">{{ $referral->recipient_email }}</small>
                            </td>
                            <td>{{ $referral->referred_by_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($referral->date_of_referral)->format('M d, Y') }}</td>
                            <td>
                                @if($referral->feedback_received_at)
                                    {{ \Carbon\Carbon::parse($referral->feedback_received_at)->format('M d, Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($referral->feedback)
                                    <small>{{ Str::limit($referral->feedback, 60) }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $referral->referredBy->first_name ?? '-' }}</td>
                            <td>
                                <small>{{ $referral->additional_notes ?? '-' }}</small>
                            </td>
                            <td class="actions-column">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button"
                                        class="btn btn-outline-primary btn-sm view-referral-btn"
                                        data-id="{{ $referral->id }}"
                                        title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('desk-officer.referrals.print', $referral->id) }}" class="btn btn-outline-secondary btn-sm" target="_blank" title="Print">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No referrals found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($referrals->hasPages())
        <div class="card-footer">
            {{ $referrals->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Referral Details Modal -->
<div class="modal fade" id="referralDetailsModal" tabindex="-1" aria-labelledby="referralDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="referralDetailsModalLabel">Referral Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="referralDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <div>Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = new bootstrap.Modal(document.getElementById('referralDetailsModal'));
    document.querySelectorAll('.view-referral-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const referralId = this.getAttribute('data-id');
            const content = document.getElementById('referralDetailsContent');
            content.innerHTML = `<div class="text-center py-5">
                <div class="spinner-border text-primary" role="status"></div>
                <div>Loading...</div>
            </div>`;
            modal.show();
            fetch(`/desk-officer/referrals/${referralId}/details`)
                .then(response => response.text())
                .then(html => {
                    content.innerHTML = html;
                })
                .catch(() => {
                    content.innerHTML = '<div class="alert alert-danger">Failed to load details.</div>';
                });
        });
    });
});

function printTable() {
    window.print();
}
</script>
@endpush

<style>
    .table-responsive {
        max-height: 70vh;
        overflow-y: auto;
    }
    
    .table thead th {
        position: sticky;
        top: 0;
        background-color: #f8f9fa;
        z-index: 10;
        font-size: 0.85rem;
        vertical-align: middle;
    }
    
    .table td {
        font-size: 0.875rem;
        vertical-align: middle;
    }
    
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    @media print {
        @page {
            size: landscape;
            margin: 1cm;
        }
        
        body * {
            visibility: hidden;
        }
        #printableTable, #printableTable * {
            visibility: visible;
        }
        #printableTable {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        #printableTable .actions-column {
            display: none;
        }
        
        .table {
            font-size: 10px;
        }
        
        .table th, .table td {
            padding: 4px;
        }
    }
</style>
@endsection