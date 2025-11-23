{{-- filepath: c:\Users\USER\WCPU_WEB\resources\views\admin\referral-form.blade.php --}}
@extends('layouts.main')

@section('title', 'Refer Case - WCPU Admin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
<style>
    .main-content {
        transition: margin-left 0.3s ease, width 0.3s ease;
    }
    
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #6a1b9a;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-label {
        display: block;
        font-weight: 500;
        color: #333;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #6a1b9a;
        box-shadow: 0 0 0 3px rgba(106, 27, 154, 0.1);
    }
    
    .info-box {
        background: #f8f9fa;
        border-left: 4px solid #6a1b9a;
        padding: 16px;
        border-radius: 6px;
        margin-bottom: 20px;
    }
    
    .info-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }
    
    .info-value {
        font-weight: 600;
        color: #333;
        font-size: 0.95rem;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #7c3299, #6a1b9a);
        color: white;
        padding: 12px 32px;
        border-radius: 6px;
        border: none;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(106, 27, 154, 0.3);
    }
    
    .btn-cancel {
        background: white;
        color: #6c757d;
        padding: 12px 32px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-cancel:hover {
        background: #f8f9fa;
        border-color: #6c757d;
    }
    
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    
    @media (max-width: 768px) {
        .grid-2, .grid-3 {
            grid-template-columns: 1fr;
        }
    }
    
    .required {
        color: #dc3545;
    }
</style>
@endpush

@section('content')
<!-- Fixed Header -->
<header class="top-header">
    <div class="header-left">
        <h2>Case Referral Form</h2>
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

<div style="margin-top: 20px; padding: 0 20px;">
    <!-- Back Button -->
    <div style="margin-bottom: 20px;">
        <a href="{{ route('admin-barangay-cases') }}" class="btn" style="background-color: #6a1b9a; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; font-size: 0.9rem; transition: background 0.2s;">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Cases</span>
        </a>
    </div>

    <!-- Page Title -->
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 1.75rem; font-weight: 700; color: #6a1b9a; margin-bottom: 4px;">Case Referral Form</h1>
        <p style="color: #6c757d; font-size: 0.9rem;">VAW Form 2 - Referral for Service</p>
    </div>

    <form id="referral-form" action="{{ route('cases.refer.store', $case->id) }}" method="POST">
        @csrf

        <!-- Case Information Section -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-info-circle" style="margin-right: 8px;"></i>Case Information</h3>
            <div class="grid-2">
                <div class="info-box">
                    <div class="info-label">Case Number</div>
                    <div class="info-value">{{ $case->case_number }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Date Reported</div>
                    <div class="info-value">{{ $case->created_at->format('F d, Y') }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Status</div>
                    <div class="info-value"><span style="background: #ffc107; color: white; padding: 4px 12px; border-radius: 15px; font-size: 0.85rem;">{{ $case->status }}</span></div>
                </div>
                <div class="info-box">
                    <div class="info-label">Type of Abuse</div>
                    <div class="info-value">{{ $case->abuse_type }}</div>
                </div>
            </div>
        </div>

        <!-- Referral Details -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-calendar-alt" style="margin-right: 8px;"></i>Referral Details</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Date of Referral <span class="required">*</span></label>
                    <input type="date" name="date_of_referral" value="{{ old('date_of_referral', now()->format('Y-m-d')) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Recipient <span class="required">*</span></label>
                    <select name="recipient_id" class="form-control" required>
                        <option value="">Select Recipient</option>
                        @foreach($recipients as $recipient)
                            <option value="{{ $recipient->id }}">{{ $recipient->name }} @if($recipient->role)({{ $recipient->role }})@endif</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Referring Party Information -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-user-tie" style="margin-right: 8px;"></i>Referring Party Information</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Name <span class="required">*</span></label>
                    <input type="text" name="referred_by_name" value="{{ old('referred_by_name', Auth::user()->first_name . ' ' . Auth::user()->last_name) }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Designation <span class="required">*</span></label>
                    <input type="text" name="referred_by_designation" value="{{ old('referred_by_designation', Auth::user()->position) }}" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Address <span class="required">*</span></label>
                <input type="text" name="referred_by_address" value="{{ old('referred_by_address', 'WCPU Office') }}" class="form-control" required>
            </div>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Contact Number</label>
                    <input type="text" name="referred_by_contact" value="{{ old('referred_by_contact') }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="referred_by_email" value="{{ old('referred_by_email', Auth::user()->email) }}" class="form-control">
                </div>
            </div>
        </div>

        <!-- Client/Victim Information -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-user" style="margin-right: 8px;"></i>Client/Victim Information (Auto-filled)</h3>
            <div class="grid-3">
                <div class="info-box">
                    <div class="info-label">Name</div>
                    <div class="info-value">{{ $case->victim_name }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Age</div>
                    <div class="info-value">{{ $case->victim_age }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Sex</div>
                    <div class="info-value">{{ $case->victim_gender }}</div>
                </div>
                <div class="info-box" style="grid-column: span 2;">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $case->victim_address }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Contact</div>
                    <div class="info-value">{{ $case->victim_contact ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <!-- Guardian Information -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-user-shield" style="margin-right: 8px;"></i>Guardian Information (Optional)</h3>
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name', $case->guardian) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Contact</label>
                    <input type="text" name="guardian_contact" value="{{ old('guardian_contact', $case->guardian_contact) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text" name="guardian_address" value="{{ old('guardian_address', $case->guardian_address) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Relationship to Victim</label>
                    <input type="text" name="relationship_to_victim" value="{{ old('relationship_to_victim', $case->relationship_to_victim) }}" class="form-control">
                </div>
            </div>
        </div>

        <!-- Referral Details -->
        <div class="form-section">
            <h3 class="section-title"><i class="fas fa-file-alt" style="margin-right: 8px;"></i>Referral Details</h3>
            <div class="form-group">
                <label class="form-label">Reason for Referral <span class="required">*</span></label>
                <textarea name="reason_for_referral" rows="4" class="form-control" required>{{ old('reason_for_referral', 'Case of ' . $case->abuse_type . ' occurred on ' . \Carbon\Carbon::parse($case->incident_date)->format('F d, Y')) }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Services Requested <span class="required">*</span></label>
                <textarea name="specific_services_requested" rows="4" class="form-control" placeholder="Legal assistance, counseling, shelter, etc." required>{{ old('specific_services_requested') }}</textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Additional Notes</label>
                <textarea name="additional_notes" rows="3" class="form-control">{{ old('additional_notes') }}</textarea>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="form-section" style="display: flex; justify-content: flex-end; gap: 12px; padding: 20px;">
            <a href="{{ route('admin-barangay-cases') }}" class="btn-cancel">
                <i class="fas fa-times" style="margin-right: 6px;"></i>Cancel
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-paper-plane" style="margin-right: 6px;"></i>Submit Referral
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script src="{{ asset('js/scroll-behavior.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('referral-form');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Confirm Referral',
            text: 'Submit this referral?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#7c3299',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, submit'
        }).then((result) => {
            if (result.isConfirmed) {
                const btn = form.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest'}
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({title: 'Success!', html: `Referral created<br><strong>Ref#:</strong> ${data.referral_number}`, icon: 'success', confirmButtonColor: '#7c3299'})
                        .then(() => window.location.href = '{{ route("admin-barangay-cases") }}');
                    } else {
                        throw new Error(data.message || 'Failed');
                    }
                })
                .catch(error => {
                    Swal.fire({title: 'Error!', text: error.message, icon: 'error', confirmButtonColor: '#7c3299'});
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Submit Referral';
                });
            }
        });
    });
});
</script>
@endpush
@endsection