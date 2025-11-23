@php
    $caseType = $case->caseType ?? null;
    $statusClass = [
        'Pending' => 'warning',
        'In Progress' => 'info',
        'Resolved' => 'success'
    ][$case->status] ?? 'secondary';
@endphp

<div class="case-details">
    <div class="case-header mb-4">
        <h4 class="mb-0">Case #{{ $case->case_number }}</h4>
        <div class="text-muted">
            <span class="badge bg-{{ $statusClass }}">{{ $case->status }}</span>
            @if($caseType)
                <span class="ms-2">{{ $case->abuse_type }}</span>
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Victim Information</h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Name</dt>
                        <dd>{{ $case->victim_name }}</dd>
                        
                        <dt>Age</dt>
                        <dd>{{ $case->victim_age }}</dd>
                        
                        <dt>Gender</dt>
                        <dd>{{ $case->victim_gender }}</dd>
                        
                        <dt>Contact</dt>
                        <dd>{{ $case->victim_contact ?? 'N/A' }}</dd>
                       
                       <dt>Email</dt>
                       <dd>{{ $case->victim_email ?? 'N/A' }}</dd>

                        <dt>Address</dt>
                        <dd>{{ $case->victim_address }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Abuser Information</h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Name</dt>
                        <dd>{{ $case->abuser_name }}</dd>
                        
                        <dt>Age</dt>
                        <dd>{{ $case->abuser_age }}</dd>
                        
                        <dt>Relationship to Victim</dt>
                        <dd>{{ $case->abuse_relationship }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0">Incident Details</h5>
        </div>
        <div class="card-body">
            <dl class="mb-0">
                <dt>Date & Time</dt>
                <dd>{{ \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') }} at {{ $case->incident_time }}</dd>
                
                <dt>Location</dt>
                <dd>{{ $case->incident_location }}</dd>
                
                <dt>Details</dt>
                <dd class="mb-0">{{ $case->incident_details }}</dd>
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Case Information</h5>
        </div>
        <div class="card-body">
            <dl class="mb-0">
                <dt>Date Reported</dt>
                <dd>{{ $case->created_at->format('F j, Y \a\t g:i A') }}</dd>
                
                <dt>Last Updated</dt>
                <dd>{{ $case->updated_at->diffForHumans() }}</dd>
                
                <dt>Reported By</dt>
                <dd>{{ $case->createdBy->name ?? 'System' }}</dd>
            </dl>
        </div>
    </div>
</div>
