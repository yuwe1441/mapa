@php
    $caseType = $case->caseType ?? null;
    $statusClass = [
        'Pending' => 'warning',
        'In Progress' => 'info',
        'Resolved' => 'success'
    ][$case->status] ?? 'secondary';
@endphp

<!-- Hidden metadata for JavaScript -->
<div style="display:none;" 
     data-case-number="{{ $case->case_number }}"
     data-case-id="{{ $case->id }}"
     data-victim-email="{{ $case->victim_contact ?? '' }}"></div>

<div class="case-details">
    <div class="grid-case-layout">
        <div class="section-block">
            <h5 class="section-heading">Victim Information</h5>
            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $case->victim_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Age:</span>
                    <span class="info-value">{{ $case->victim_age }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Gender:</span>
                    <span class="info-value">{{ $case->victim_gender }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Contact:</span>
                    <span class="info-value">{{ $case->victim_contact ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $case->victim_email ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">{{ $case->victim_address }}</span>
                </div>
            </div>
        </div>

        @if($case->guardian || $case->guardian_contact || $case->guardian_address || $case->relationship_to_victim)
        <div class="section-block">
            <h5 class="section-heading">Guardian Information</h5>
            <div class="info-table">
                @if($case->guardian)
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $case->guardian }}</span>
                </div>
                @endif
                @if($case->guardian_contact)
                <div class="info-row">
                    <span class="info-label">Contact:</span>
                    <span class="info-value">{{ $case->guardian_contact }}</span>
                </div>
                @endif
                @if($case->guardian_address)
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">{{ $case->guardian_address }}</span>
                </div>
                @endif
                @if($case->relationship_to_victim)
                <div class="info-row">
                    <span class="info-label">Relationship to Victim:</span>
                    <span class="info-value">{{ $case->relationship_to_victim }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif

        <div class="section-block">
            <h5 class="section-heading">Abuser Information</h5>
            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">{{ $case->abuser_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Age:</span>
                    <span class="info-value">{{ $case->abuser_age }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Relationship to Victim:</span>
                    <span class="info-value">{{ $case->abuse_relationship }}</span>
                </div>
            </div>
        </div>

        <div class="section-block">
            <h5 class="section-heading">Incident Details</h5>
            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Date & Time:</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') }} at {{ $case->incident_time }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Location:</span>
                    <span class="info-value">{{ $case->incident_location }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Details:</span>
                    <span class="info-value">{{ $case->incident_details }}</span>
                </div>
            </div>
        </div>

        <div class="section-block">
            <h5 class="section-heading">Case Information</h5>
            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Date Reported:</span>
                    <span class="info-value">{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('F j, Y') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Last Updated:</span>
                    <span class="info-value">{{ $case->updated_at ? $case->updated_at->format('F j, Y \a\t g:i A') : 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Reported By:</span>
                    <span class="info-value">{{ $case->createdBy ? $case->createdBy->first_name . ' ' . $case->createdBy->last_name : 'System' }}</span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Hidden links for JavaScript to extract --}}
    <a href="{{ route('cases.edit', $case->id) }}" style="display:none;" class="modal-edit-link"></a>
    <a href="{{ route('admin.case.print', $case->id) }}" style="display:none;" class="modal-print-link"></a>
</div>
