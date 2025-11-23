{{-- filepath: c:\Users\USER\WCPU_WEB\resources\views\admin\referrals.blade.php --}}
@extends('layouts.main')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0">REFERRAL REGISTRY</h5>
            <a href="{{ route('admin.referrals.print-all') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-download"></i> Download PDF
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name of client</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Service/s needed</th>
                            <th>Referring/Receiving agency</th>
                            <th>From/to whom</th>
                            <th>Date of referral</th>
                            <th>Date received/sent</th>
                            <th>Action taken</th>
                            <th>By whom</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($referrals as $referral)
                        <tr>
                            <td>{{ $referral->client_name }}</td>
                            <td>{{ $referral->client_age }}</td>
                            <td>{{ $referral->client_sex }}</td>
                            <td><small>{{ Str::limit($referral->specific_services_requested, 50) }}</small></td>
                            <td>{{ $referral->recipient_name }}</td>
                            <td>{{ $referral->referred_by_name }}</td>
                            <td>{{ \Carbon\Carbon::parse($referral->date_of_referral)->format('M d, Y') }}</td>
                            <td>{{ $referral->feedback_received_at ? \Carbon\Carbon::parse($referral->feedback_received_at)->format('M d, Y') : '-' }}</td>
                            <td>{{ $referral->feedback ?? '-' }}</td>
                            <td>{{ $referral->referredBy->first_name ?? '-' }}</td>
                            <td><small>{{ $referral->additional_notes ?? '-' }}</small></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.referrals.show', $referral->id) }}" class="btn btn-outline-primary btn-sm" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.referrals.print', $referral->id) }}" class="btn btn-outline-secondary btn-sm" target="_blank" title="Print">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted py-4">No referrals found</td>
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
@endsection