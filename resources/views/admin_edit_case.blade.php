@extends('layouts.main')

@section('title', 'Edit Case - WCPU Admin')

@section('content')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin_add_new_case.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <h2>Edit Case - {{ $case->case_number }}</h2>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="case-form-container">
            <div class="form-card">
                <h3 class="form-header">Edit Case - {{ $case->case_number }}</h3>
                <div class="form-content">
                    <div class="form-note">
                        <strong>Note:</strong> Fields marked with <span class="required-field">*</span> are required to fill.
                    </div>
                <form id="edit-case-form" action="{{ route('cases.update', $case->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <h3 class="section-title">Case Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="case-designation" class="form-label">Case Designation <span class="required-field">*</span></label>
                                <select id="case-designation" name="case_designation" class="form-control" required>
                                    <option value="">Select Barangay</option>
                                    @foreach($barangays as $barangay)
                                        <option value="{{ $barangay->id }}" {{ $case->case_designation == $barangay->id ? 'selected' : '' }}>
                                            {{ $barangay->name }} - [{{ $barangay->code }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="case-number" class="form-label">Case Number <span class="required-field">*</span>:</label>
                                <input type="text" id="case-number" name="case_number" class="form-control" value="{{ $case->case_number }}" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Victim Information -->
                    <hr class="section-divider">
                    <h3 class="section-title">Victim Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-name" class="form-label">Full Name <span class="required-field">*</span></label>
                                <input type="text" id="victim_name" name="victim_name" class="form-control" value="{{ $case->victim_name }}" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-age" class="form-label">Victim Age <span class="required-field">*</span>:</label>
                                <input type="number" id="victim_age" name="victim_age" class="form-control" value="{{ $case->victim_age }}" placeholder="Age" min="1" max="120" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-type" class="form-label">Gender<span class="required-field">*</span>:</label>
                                <select id="victim_gender" name="victim_gender" class="form-control" required>
                                    <option value="">Select</option>
                                    <option value="Female" {{ $case->victim_gender == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Male" {{ $case->victim_gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="LGBTQIA+" {{ $case->victim_gender == 'LGBTQIA+' ? 'selected' : '' }}>LGBTQIA+</option>
                                    <option value="Prefer not to say" {{ $case->victim_gender == 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-contact" class="form-label">Contact Number <span class="required-field">*</span>:</label>
                                <input type="text" id="victim_contact" name="victim_contact" class="form-control" value="{{ $case->victim_contact }}" placeholder="Contact Number" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="victim-address" class="form-label">Complete Address <span class="required-field">*</span>:</label>
                                <input type="text" id="victim_address" name="victim_address" class="form-control" value="{{ $case->victim_address }}" placeholder="Complete Address" required>
                            </div>
                        </div>
                    </div>

                    <!-- Abuser Information -->
                    <hr class="section-divider">
                    <h3 class="section-title">Abuser Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="abuser-name" class="form-label">Full Name <span class="required-field">*</span>:</label>
                                <input type="text" id="abuser_name" name="abuser_name" class="form-control" value="{{ $case->abuser_name }}" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="abuser-age" class="form-label">Age:</label>
                                <input type="number" id="abuser_age" name="abuser_age" class="form-control" value="{{ $case->abuser_age }}" placeholder="Age" min="1" max="120">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="abuse-relationship" class="form-label">Relationship to Victim <span class="required-field">*</span>:</label>
                                <input type="text" id="abuse_relationship" name="abuse_relationship" class="form-control" value="{{ $case->abuse_relationship }}" placeholder="Relationship" required>
                            </div>
                        </div>
                    </div>

                    <!-- Incident Details -->
                    <hr class="section-divider">
                    <h3 class="section-title">Incident Details</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="incident-date" class="form-label">Date of Incident <span class="required-field">*</span>:</label>
                                <input type="date" id="incident_date" name="incident_date" class="form-control" value="{{ $case->incident_date }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="incident-time" class="form-label">Time of Incident <span class="required-field">*</span>:</label>
                                <input type="time" id="incident_time" name="incident_time" class="form-control" value="{{ $case->incident_time }}" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="date-reported" class="form-label">Date Reported <span class="required-field">*</span>:</label>
                                <input type="date" id="date_reported" name="date_reported" class="form-control" value="{{ $case->date_reported }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="abuse-type" class="form-label">Type of Abuse <span class="required-field">*</span>:</label>
                                <input type="text" id="abuse_type" name="abuse_type" class="form-control" value="{{ $case->abuse_type }}" placeholder="Type of Abuse" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="incident-location" class="form-label">Location <span class="required-field">*</span>:</label>
                                <input type="text" id="incident_location" name="incident_location" class="form-control" value="{{ $case->incident_location }}" placeholder="Incident Location" required>
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="status" class="form-label">Status <span class="required-field">*</span>:</label>
                                <select id="status" name="status" class="form-control" required>
                                    <option value="">Select Status</option>
                                    <option value="Pending" {{ $case->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="In Progress" {{ $case->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Resolved" {{ $case->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="Closed" {{ $case->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-col-full">
                            <div class="form-group">
                                <label for="incident-details" class="form-label">Incident Details <span class="required-field">*</span>:</label>
                                <textarea id="incident_details" name="incident_details" class="form-control" rows="4" placeholder="Describe the incident in detail" required>{{ $case->incident_details }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Witness Information -->
                    <hr class="section-divider">
                    <h3 class="section-title">Witness Information</h3>
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="witness-name" class="form-label">Witness Name:</label>
                                <input type="text" id="witness_name" name="witness_name" class="form-control" value="{{ $case->witness_name }}" placeholder="Witness Name (Optional)">
                            </div>
                        </div>
                        <div class="form-col">
                            <div class="form-group">
                                <label for="witness-contact" class="form-label">Witness Contact:</label>
                                <input type="text" id="witness_contact" name="witness_contact" class="form-control" value="{{ $case->witness_contact }}" placeholder="Witness Contact (Optional)">
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="javascript:history.back()" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Case
                        </button>
                    </div>
                </form>
                </div>
            </div>
        </div>

@push('scripts')
<script src="{{ asset('js/case-number.js') }}"></script>
<script src="{{ asset('js/case-form.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form submission handler
        const form = document.getElementById('edit-case-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show confirmation dialog first
                Swal.fire({
                    title: 'Update Case',
                    text: 'Are you sure you want to update this case?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#007bff',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, update it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        const submitBtn = form.querySelector('button[type="submit"]');
                        const originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                        submitBtn.disabled = true;
                        
                        // Prepare form data
                        const formData = new FormData(form);
                        
                        // Get CSRF token
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                                         document.querySelector('input[name="_token"]')?.value;
                        
                        fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken })
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // Show success message with SweetAlert
                                Swal.fire({
                                    title: 'Success!',
                                    text: 'Case updated successfully!',
                                    icon: 'success',
                                    confirmButtonColor: '#28a745',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    // Redirect back to case view
                                    window.location.href = '{{ route("cases.show", $case->id) }}';
                                });
                            } else {
                                // Handle validation errors
                                if (data.errors) {
                                    let errorMessages = [];
                                    for (let field in data.errors) {
                                        errorMessages.push(...data.errors[field]);
                                    }
                                    Swal.fire({
                                        title: 'Validation Error!',
                                        html: '<ul style="text-align: left;">' + 
                                              errorMessages.map(msg => `<li>${msg}</li>`).join('') + 
                                              '</ul>',
                                        icon: 'warning',
                                        confirmButtonColor: '#ffc107',
                                        confirmButtonText: 'OK'
                                    });
                                } else {
                                    // Show general error message
                                    Swal.fire({
                                        title: 'Error!',
                                        text: data.message || 'Failed to update case',
                                        icon: 'error',
                                        confirmButtonColor: '#dc3545',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            // Show error message with SweetAlert
                            Swal.fire({
                                title: 'Error!',
                                text: 'An error occurred while updating the case. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#dc3545',
                                confirmButtonText: 'OK'
                            });
                        })
                        .finally(() => {
                            // Restore button state
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        });
                    }
                });
            });
        }
    });
</script>
@endpush

@endsection
