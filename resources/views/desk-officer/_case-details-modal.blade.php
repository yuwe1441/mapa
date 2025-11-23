@php
    $caseType = $case->caseType ?? null;
    // Use controller helper to get hex color for the status (expects 6-char hex without '#')
    $hex = \App\Http\Controllers\DeskOfficerController::getStatusColor($case->status);
    $hex = preg_match('/^[0-9a-fA-F]{6}$/', $hex) ? $hex : '6c757d';
    $bgColor = '#'.$hex;
    // convert to RGB and compute simple luminance to pick readable text color
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $luminance = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
    $textColor = $luminance > 186 ? '#111' : '#fff';

    // null-safe status mapping
    $statusMap = [
        'Case Reported' => 'warning',
        'Case Referred' => 'info',
        'Case Filed' => 'success',
    ];
    $statusKey = $case->status ?? '';
    $statusClass = isset($statusMap[$statusKey]) ? $statusMap[$statusKey] : 'secondary';
@endphp

<!-- Hidden metadata for JavaScript -->
<div style="display:none;" 
     data-case-number="{{ $case->case_number }}"
     data-case-id="{{ $case->id }}"
     {{-- expose victim/client fields for referral JS --}}
     data-client-name="{{ $case->victim_name ?? '' }}"
     data-client-age="{{ $case->victim_age ?? '' }}"
     data-client-sex="{{ $case->victim_gender ?? '' }}"
     data-client-address="{{ $case->victim_address ?? '' }}"
     data-client-contact="{{ $case->victim_contact ?? '' }}"
></div>

<div class="case-details">
    <div class="case-header mb-4" style="background-color: #e9ecef; padding: .75rem 1rem; border-radius: .5rem;">
        <h4 class="mb-0" style="font-weight:700; margin:0;">Case #{{ $case->case_number }}</h4>
        <div class="text-muted" style="margin-top:.35rem;">
            {{-- Use computed color (from DeskOfficerController::getStatusColor) for consistent badge coloring --}}
            <span class="badge" style="background-color: {{ $bgColor }}; color: {{ $textColor }}; border-radius: .375rem; padding: .35rem .6rem; font-weight:600;">
                {{ $case->status ?? 'N/A' }}
            </span>
             @if($caseType)
                 <span class="ms-2">{{ $case->abuse_type }}</span>
             @endif
         </div>
     </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header" style="background-color: #e9ecef; padding: .5rem 1rem; border-radius: .4rem;">
                    <h5 class="mb-0" style="font-weight:700; margin:0; color:#222;">Victim Information</h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Name</dt>
                        <dd>{{ $case->victim_name ?? 'N/A' }}</dd>

                        <dt>Age</dt>
                        <dd>{{ $case->victim_age ?? 'N/A' }}</dd>

                        <dt>Gender</dt>
                        <dd>{{ $case->victim_gender ?? 'N/A' }}</dd>

                        <dt>Contact</dt>
                        <dd>{{ $case->victim_contact ?? 'N/A' }}</dd>

                        <dt>Address</dt>
                        <dd>{{ $case->victim_address ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header" style="background-color: #e9ecef; padding: .5rem 1rem; border-radius: .4rem;">
                    <h5 class="mb-0" style="font-weight:700; margin:0; color:#222;">Abuser Information</h5>
                </div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Name</dt>
                        <dd>{{ $case->abuser_name ?? 'N/A' }}</dd>
                        
                        <dt>Age</dt>
                        <dd>{{ $case->abuser_age ?? 'N/A' }}</dd>
                        
                        <dt>Relationship to Victim</dt>
                        <dd>{{ $case->abuse_relationship ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Guardian card: show only when any guardian data exists --}}
    @if(!empty($case->guardian) || !empty($case->guardian_contact) || !empty($case->guardian_address) || !empty($case->relationship_to_victim))
    <div class="card mb-4">
        <div class="card-header" style="background-color: #e9ecef; padding: .5rem 1rem; border-radius: .4rem;">
            <h5 class="mb-0" style="font-weight:700; margin:0; color:#222;">Guardian Information</h5>
        </div>
        <div class="card-body">
            <dl class="mb-0">
                <dt>Guardian Name</dt>
                <dd>{{ $case->guardian ?? '—' }}</dd>

                <dt>Guardian Contact</dt>
                <dd>{{ $case->guardian_contact ?? '—' }}</dd>

                <dt>Guardian Address</dt>
                <dd>{{ $case->guardian_address ?? '—' }}</dd>

                <dt>Relationship to Victim</dt>
                <dd>{{ $case->relationship_to_victim ?? '—' }}</dd>
            </dl>
        </div>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header" style="background-color: #e9ecef; padding: .5rem 1rem; border-radius: .4rem;">
            <h5 class="mb-0" style="font-weight:700; margin:0; color:#222;">Incident Details</h5>
        </div>
        <div class="card-body">
            <dl class="mb-0">
                <dt>Date & Time</dt>
                <dd>{{ \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') }} at {{ $case->incident_time }}</dd>
                
                <dt>Location</dt>
                <dd>{{ $case->incident_location ?? 'N/A' }}</dd>
                
                <dt>Details</dt>
                <dd class="mb-2">{{ $case->incident_details ?? 'N/A' }}</dd>

                {{-- Witness information --}}
                @if(!empty($case->witness_name) || !empty($case->witness_contact))
                    <dt>Witness Name</dt>
                    <dd>{{ $case->witness_name ?? '—' }}</dd>

                    <dt>Witness Contact</dt>
                    <dd>{{ $case->witness_contact ?? '—' }}</dd>
                @else
                    <dt>Witness</dt>
                    <dd>N/A</dd>
                @endif
            </dl>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="background-color: #e9ecef; padding: .5rem 1rem; border-radius: .4rem;">
            <h5 class="mb-0" style="font-weight:700; margin:0; color:#222;">Case Information</h5>
        </div>
        <div class="card-body">
            <dl class="mb-0">
                <dt>Date Reported</dt>
                <dd>{{ $case->created_at->format('F j, Y \a\t g:i A') }}</dd>
                
                <dt>Last Updated</dt>
                <dd>{{ $case->updated_at->diffForHumans() }}</dd>
                
                <dt>Reported By</dt>
                @php
                    // Prefer loaded relation, otherwise try to resolve by id
                    $reporter = $case->createdBy ?? null;
                    if (!$reporter && !empty($case->created_by)) {
                        $reporter = \App\Models\User::find($case->created_by);
                    }
                    // Build readable name
                    $reporterName = null;
                    if ($reporter) {
                        $reporterName = $reporter->name ?? trim(($reporter->first_name ?? '') . ' ' . ($reporter->last_name ?? ''));
                    }
                    $reporterName = $reporterName ?: (!empty($case->created_by) ? 'User #' . $case->created_by : 'System');
                @endphp
                <dd>{{ $reporterName }}</dd>
            </dl>
        </div>
    </div>
    
    {{-- Hidden links for JavaScript to extract --}}
    <a href="{{ route('desk-officer.cases.edit', ['hash' => encrypt($case->id)]) }}" style="display:none;" class="modal-edit-link"></a>
    <a href="{{ route('desk-officer.cases.print', ['hash' => encrypt($case->id)]) }}" style="display:none;" class="modal-print-link"></a>
    <a href="{{ route('desk-officer.cases.refer', ['hash' => encrypt($case->id)]) }}" style="display:none;" class="modal-refer-link"></a>
</div>
