@extends('layouts.main')

@section('content')
@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    :root {
        --clr-border:#e0e4e8;
        --clr-accent:#2c3e50;
        --clr-soft:#f8f9fa;
    }
    .report-header {
        border-bottom:4px solid var(--clr-accent);
        margin-bottom:2rem;
        padding-bottom:1rem;
        text-align:left;
    }
    .report-header h2 {
        margin:0;
        font-weight:700;
        letter-spacing:.5px;
    }
    .meta-small { font-size:.7rem; color:#6c757d; }
    .report-section {
        margin-bottom:2.25rem;
        background:#fff;
        border-radius:8px;
        box-shadow:0 2px 4px rgba(0,0,0,.05);
        padding:1.25rem 1.5rem;
    }
    .report-section h5 {
        color:var(--clr-accent);
        border-bottom:2px solid var(--clr-soft);
        padding-bottom:.6rem;
        margin-bottom:1.25rem;
        font-weight:600;
        font-size:1rem;
    }
    .report-table {
        width:100%;
        border-collapse:collapse;
        table-layout:fixed;
    }
    .report-table th,
    .report-table td {
        padding:.65rem .85rem;
        border:1px solid var(--clr-border);
        vertical-align:top;
        word-break:break-word;
        font-size:.9rem;
    }
    .report-table th {
        background:var(--clr-soft);
        font-weight:600;
        width:35%;
    }
    .badge { font-weight:500; }
    .document-badge {
        background:#e9f7fe;
        border:1px solid #b3e0ff;
        color:#0d6efd;
        padding:.35em .65em;
        border-radius:50rem;
        font-size:.75rem;
        display:inline-flex;
        align-items:center;
        gap:.4rem;
        text-decoration:none;
    }
    .btn-modern {
        display:inline-flex;
        align-items:center;
        gap:8px;
        padding:10px 18px;
        border-radius:8px;
        font-weight:500;
        font-size:.85rem;
        border:none;
        cursor:pointer;
        background:linear-gradient(135deg,#6c757d,#5a6268);
        color:#fff;
        text-decoration:none;
        transition:.25s;
    }
    .btn-modern.btn-print { background:linear-gradient(135deg,#28a745,#1e7e34); }
    .btn-modern.btn-refer{background:linear-gradient(135deg,#7c3299,#6a1b9a);} /* same sizing as others via base .btn-modern */
    .btn-modern:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,.15); text-decoration:none; }
    .btn-modern.btn-refer:hover{background:linear-gradient(135deg,#6a1b9a,#5a1585);}
    .incident-details { white-space:pre-wrap; }
    .signature-line {
        border-top:2px solid #000;
        margin-top:2.25rem;
        text-align:center;
        padding-top:1rem;
    }
    .footer-summary{
        /* updated for better balance */
        display:flex;
        flex-wrap:wrap;
        align-items:stretch;
        gap:1.5rem;
        justify-content:space-between;
    }
    .footer-summary .signature-wrapper{
        /* centered logic without large right offset */
        min-width:240px;
        flex:0 0 240px;
        text-align:center;
        margin-left:auto;
        margin-right:0;
        padding:0.5rem;
    }
    .footer-summary .record-meta .tz-note{
        font-size:.6rem;
        margin-top:.25rem;
        color:#555;
        letter-spacing:.5px;
        text-transform:uppercase;
    }
    @media (max-width: 768px){
        .footer-summary{flex-direction:column;align-items:flex-start;}
        .footer-summary .signature-wrapper{margin-left:0;width:100%;}
    }

    /* Modal styles */
    .refer-modal-overlay{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.45);z-index:1050;padding:1rem;}
    .refer-modal{background:#fff;border-radius:10px;max-width:480px;width:100%;padding:1.5rem 1.75rem;box-shadow:0 10px 28px -6px rgba(0,0,0,.35);position:relative;animation:modalIn .28s ease;}
    @keyframes modalIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
    .refer-modal h5{margin:0 0 .75rem;font-weight:600;font-size:1.05rem;}
    .refer-recipient-list{background:#f8f9fa;border:1px solid #e5e7eb;border-radius:6px;padding:.75rem .9rem;font-size:.8rem;line-height:1.3;max-height:140px;overflow:auto;}
    .refer-recipient-list span{display:block;padding:.25rem 0 .25rem 1.1rem;position:relative;}
    .refer-recipient-list span:before{content:"•";position:absolute;left:.2rem;color:#6a1b9a;font-weight:700;}
    .refer-modal small{font-size:.65rem;color:#666;display:block;margin-top:.55rem;}
    .refer-modal .modal-actions{display:flex;gap:.6rem;margin-top:1.1rem;flex-wrap:wrap;}
    .btn-cancel-gray{background:#e2e6ea;border:1px solid #d0d5da;color:#333;}
    .btn-cancel-gray:hover{background:#d0d5da;}
    @media print {.refer-modal-overlay{display:none !important;}}

    @media print {
        body { font-family:Arial, sans-serif; font-size:11pt; color:#000; }
        .no-print { display:none !important; }
        .report-header { text-align:center; }
        .report-header h2 { font-size:16pt; }
        .report-section { box-shadow:none; background:transparent; padding:0; margin-bottom:1.1cm; }
        .document-badge { border:1px solid #000; background:#fff; color:#000; }
        .btn-modern { display:none !important; }
        .footer-summary .signature-wrapper{
            margin-right:2rem; /* maintain same inset in print */
        }
    }

    /* Notification (custom) - adjusted to bottom right */
    .notification-container{
        position:fixed;
        bottom:14px;            /* added */
        right:14px;
        display:flex;
        flex-direction:column;  /* change to column-reverse if you want newest at the very bottom */
        /* flex-direction:column-reverse; */
        gap:10px;
        z-index:9999;
        max-width:300px;
        pointer-events:none;
    }
    .notification{
        background:#0d6efd;
        color:#fff;
        padding:10px 14px;
        border-radius:6px;
        font-size:.78rem;
        font-family:Arial, sans-serif;
        box-shadow:0 4px 14px -2px rgba(0,0,0,.25);
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        opacity:0;
        transform:translateY(-6px);
        transition:.3s;
        pointer-events:auto;
    }
    .notification.show{opacity:1;transform:translateY(0);}
    .notification.success{background:#198754;}
    .notification.error{background:#dc3545;}
    .notification.warning{background:#ffc107;color:#222;}
    .notification.info{background:#0d6efd;}
    .notification .notification-close{
        background:transparent;
        border:none;
        color:inherit;
        font-size:16px;
        line-height:1;
        cursor:pointer;
        padding:0 4px;
    }
    .notification-icon{margin-right:6px;font-size:14px;}
    .header-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;}
    .header-actions .action-left{display:flex;gap:8px;flex-wrap:wrap;}
    .header-actions .action-right{display:flex;gap:8px;margin-left:auto;flex-wrap:wrap;}
</style>
@endpush

@php
    // Safe helpers
    $createdAt   = $case->created_at ?? null;
    $updatedAt   = $case->updated_at ?? null;
    $statusMap = [
        'Active'   => 'bg-warning text-dark',
        'Resolved' => 'bg-success',
        'Pending'  => 'bg-info text-dark',
    ];
    $rawRecipients = config('mail.case_report_recipients', env('CASE_REPORT_RECIPIENTS', ''));
    $referRecipients = [];
    $useDb = filter_var(env('USE_DB_RECIPIENTS', false), FILTER_VALIDATE_BOOL);
    try {
        if($useDb){
            // Only use DB if table exists
            if(\Illuminate\Support\Facades\Schema::hasTable('report_recipients')){
                $referRecipients = \App\Models\ReportRecipient::active()
                    ->orderBy('id')
                    ->pluck('email')
                    ->filter(fn($e)=>filter_var($e,FILTER_VALIDATE_EMAIL))
                    ->values()
                    ->all();
            } else {
                $useDb = false; // fallback below
            }
        }
    } catch (\Throwable $th) {
        // Any DB error -> fallback to ENV configuration
        $useDb = false;
        $referRecipients = [];
    }
    if(!$useDb){
        $raw = env('CASE_REPORT_RECIPIENTS','');
        $referRecipients = $raw
            ? collect(explode(',',$raw))->map(fn($e)=>trim($e))
                ->filter(fn($e)=>filter_var($e,FILTER_VALIDATE_EMAIL))->values()->all()
            : [];
        if(empty($referRecipients)){
            $single = env('CASE_REPORT_FALLBACK');
            if(filter_var($single,FILTER_VALIDATE_EMAIL)) $referRecipients = [$single];
        }
    }
    use App\Models\Barangay;
    // Resolve barangay name from foreign key case_designation
    $barangayDisplay = null;
    if(isset($case->barangay) && $case->barangay && isset($case->barangay->name)){
        $barangayDisplay = $case->barangay->name;
    } elseif(isset($case->case_designation) && $case->case_designation !== '') {
        $fk = trim((string)$case->case_designation);
        if(ctype_digit($fk)){
            $b = Barangay::select('id','name')->find((int)$fk);
            $barangayDisplay = $b->name ?? $fk; // fallback to raw if not found
        } else {
            $barangayDisplay = $fk; // already a name string
        }
    }
    if(!$barangayDisplay){
        $barangayDisplay = 'N/A';
    }

    // Build recipient list (emails only) already resolved earlier to $referRecipients
    // If you have names in ReportRecipient model, eager load & map (optional)
    $recipientOptions = [];
    if(!empty($referRecipients)){
        foreach($referRecipients as $email){
            $recipientOptions[] = ['email'=>$email,'label'=>$email];
        }
    }
@endphp

<div class="container-fluid print-content">
    <!-- Flash data for notifications -->
    <div id="flash-data" class="d-none"
         data-status="{{ session('status') }}"
         data-error="{{ $errors->first('email') }}">
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <div class="report-header">
                <h2>BARANGAY CASE REPORT</h2>
                <div class="mt-2">
                    <div>Case Number: <strong>{{ $case->case_number ?? 'N/A' }}</strong></div>
                    <div>Date Filed: <strong>{{ $createdAt ? $createdAt->format('F j, Y') : 'N/A' }}</strong></div>
                    <div>Status:
                        <strong>
                            {{ $case->status ?? 'N/A' }}
                        </strong>
                    </div>
                    <div class="meta-small mt-2">
                        Generated: {{ now()->format('F j, Y \\a\\t g:i A') }} ({{ now()->format('T') }})
                    </div>
                </div>
                <div class="header-actions mt-3 no-print">
                    <div class="action-left">
                        <a href="javascript:history.back()" class="btn-modern">
                            <i class="fas fa-arrow-left"></i><span>Back</span>
                        </a>
                        <a href="{{ route('admin.case.print', $case->id) }}" target="_blank" class="btn-modern btn-print">
                            <i class="fas fa-print"></i><span>Print</span>
                        </a>
                    </div>
                    <div class="action-right">
                        <button type="button" id="referToggle" class="btn-modern btn-refer">
                            <i class="fas fa-share-square"></i><span>Refer Case</span>
                        </button>
                        <button type="button"
                                id="sendCopyToggle"
                                class="btn-modern btn-refer"
                                @if(empty($case->victim_email)) disabled style="opacity:.55;cursor:not-allowed;" @endif>
                            <i class="fas fa-envelope"></i><span>Send a Copy</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="report-section">
                <h5><i class="fas fa-info-circle me-2"></i>Case Details</h5>
                <div class="row">
                    <div class="col-md-6">
                        <table class="report-table">
                            <tr>
                                <th scope="row">Case Number</th>
                                <td><strong>{{ $case->case_number ?? 'N/A' }}</strong></td>
                            </tr>
                            <tr>
                                <th scope="row">Date Reported</th>
                                <td>{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('F j, Y') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Status</th>
                                <td>
                                    @php $badgeClass = $statusMap[$case->status] ?? 'bg-secondary'; @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $case->status ?? 'N/A' }}</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="report-table">
                            <tr>
                                <th scope="row">Type of Abuse</th>
                                <td>{{ $case->abuse_type ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th scope="row">Barangay</th>
                                <td>{{ $barangayDisplay }}</td> {{-- changed to resolved name --}}
                            </tr>
                            <tr>
                                <th scope="row">Date Created</th>
                                <td>{{ $createdAt ? $createdAt->format('F j, Y \\a\\t g:i A') : 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="report-section">
                <h5><i class="fas fa-user-shield me-2"></i>Victim Information</h5>
                <table class="report-table">
                    <tr><th scope="row">Full Name</th><td>{{ $case->victim_name ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Age</th><td>{{ $case->victim_age ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Gender</th><td>{{ $case->victim_gender ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Contact</th><td>{{ $case->victim_contact ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Email</th><td>{{ $case->victim_email ?? 'N/A' }}</td></tr> {{-- added --}}
                    <tr><th scope="row">Address</th><td>{{ $case->victim_address ?? 'N/A' }}</td></tr>
                </table>
            </div>

            <div class="report-section">
                <h5><i class="fas fa-exclamation-triangle me-2"></i>Perpetrator Information</h5>
                <table class="report-table">
                    <tr><th scope="row">Full Name</th><td>{{ $case->abuser_name ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Age</th><td>{{ $case->abuser_age ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Relationship</th><td>{{ $case->abuse_relationship ?? 'N/A' }}</td></tr>
                </table>
            </div>

            <div class="report-section">
                <h5><i class="fas fa-calendar-alt me-2"></i>Incident Details</h5>
                <table class="report-table">
                    <tr>
                        <th scope="row">Date of Incident</th>
                        <td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Time of Incident</th>
                        <td>{{ $case->incident_time ? \Carbon\Carbon::parse($case->incident_time)->format('h:i A') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Location</th>
                        <td>{{ $case->incident_location ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Incident Details</th>
                        <td><div class="incident-details p-2 bg-light rounded">{{ $case->incident_details ?? 'No details provided.' }}</div></td>
                    </tr>
                </table>
            </div>

            @if($case->witness_name || $case->witness_contact)
            <div class="report-section">
                <h5><i class="fas fa-user-friends me-2"></i>Witness Information</h5>
                <table class="report-table">
                    <tr><th scope="row">Name</th><td>{{ $case->witness_name ?? 'N/A' }}</td></tr>
                    <tr><th scope="row">Contact</th><td>{{ $case->witness_contact ?? 'N/A' }}</td></tr>
                    @if($case->statement_document)
                        <tr>
                            <th scope="row">Statement</th>
                            <td>
                                <a href="{{ asset('storage/' . $case->statement_document) }}" target="_blank" class="document-badge">
                                    <i class="fas fa-file-pdf"></i> View Statement
                                </a>
                            </td>
                        </tr>
                    @endif
                </table>
            </div>
            @endif

            <div class="report-section">
                <div class="footer-summary text-muted" style="font-size:.7rem;">
                    <div class="record-meta">
                        <div>Created: <strong>{{ $createdAt ? $createdAt->format('F j, Y \\a\\t g:i A') : 'N/A' }}</strong></div>
                        <div>Last Updated: <strong>{{ $updatedAt ? $updatedAt->format('F j, Y \\a\\t g:i A') : 'N/A' }}</strong></div>
                        <div class="tz-note">All times Asia/Manila (PST)</div> {{-- added --}}
                    </div>
                    <div class="signature-wrapper">
                        <div class="signature-line"></div>
                        <strong>AUTHORIZED SIGNATURE</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Refer Case Modal --}}
<div class="refer-modal-overlay no-print" id="referModal" role="dialog" aria-modal="true" aria-labelledby="referModalTitle">
    <div class="refer-modal">
        <button type="button" id="referCloseX" aria-label="Close"
            style="position:absolute;top:6px;right:10px;background:transparent;border:none;font-size:20px;line-height:1;color:#555;cursor:pointer;">&times;</button>
        <h5 id="referModalTitle"><i class="fas fa-share-square me-1"></i>Refer Case Confirmation</h5>
        <p style="font-size:.8rem;margin:0 0 .6rem;">Select recipient(s) to send this case report:</p>

        <div style="background:#f8f9fa;border:1px solid #e5e7eb;border-radius:6px;padding:.7rem .85rem;max-height:170px;overflow:auto;">
            @if(count($recipientOptions))
                <div style="margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;">
                    <input type="checkbox" id="selectAllRecipients" style="transform:scale(1.1);cursor:pointer;">
                    <label for="selectAllRecipients" style="font-size:.7rem;cursor:pointer;">Select All</label>
                </div>
                @foreach($recipientOptions as $r)
                    <div style="display:flex;align-items:center;gap:.4rem;margin-bottom:.35rem;">
                        <input type="checkbox"
                               name="recipients[]"
                               value="{{ $r['email'] }}"
                               class="recipient-checkbox"
                               form="referSubmitForm"
                               style="cursor:pointer;">
                        <span style="font-size:.75rem;">{{ $r['label'] }}</span>
                    </div>
                @endforeach
            @else
                <span style="font-size:.75rem;color:#dc3545;">No recipients configured.</span>
            @endif
        </div>

        <small style="display:block;margin-top:.55rem;font-size:.65rem;color:#666;">
            A PDF copy of the case report will be attached. At least one recipient must be selected.
        </small>

        <form id="referSubmitForm" method="POST" action="{{ route('admin.case.email', $case->id) }}">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn-modern btn-cancel-gray" id="referCancelBtn">
                    <i class="fas fa-times"></i><span>Cancel</span>
                </button>
                <button type="submit" class="btn-modern btn-refer">
                    <i class="fas fa-paper-plane"></i><span>Send Now</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Send Copy Modal --}}
<div class="refer-modal-overlay no-print" id="sendCopyModal" role="dialog" aria-modal="true" aria-labelledby="sendCopyModalTitle" style="display:none;">
    <div class="refer-modal">
        <button type="button" id="sendCopyCloseX" aria-label="Close"
            style="position:absolute;top:6px;right:10px;background:transparent;border:none;font-size:20px;line-height:1;color:#555;cursor:pointer;">&times;</button>
        <h5 id="sendCopyModalTitle"><i class="fas fa-envelope me-1"></i>Send Case Copy to Victim</h5>
        <p style="font-size:.8rem;margin:0 0 .7rem;">
            You are about to send a PDF copy of this case report to:
            <br>
            <strong style="font-size:.8rem;">
                {{ $case->victim_email ?: 'No email available' }}
            </strong>
        </p>
        @if(empty($case->victim_email))
            <div style="font-size:.7rem;color:#dc3545;margin:.4rem 0 .8rem;">
                Victim email is missing. Update the case to add an email before sending.
            </div>
        @endif
        <small style="font-size:.65rem;color:#666;display:block;margin-top:.3rem;">
            This will email a locked PDF snapshot of current case details. Continue?
        </small>
        <form id="sendCopyForm" method="POST" action="{{ route('admin.case.sendCopy', $case->id) }}">
            @csrf
            <input type="hidden" name="victim_email" value="{{ $case->victim_email }}">
            <div class="modal-actions" style="margin-top:1.1rem;display:flex;gap:.6rem;flex-wrap:wrap;">
                <button type="button" class="btn-modern btn-cancel-gray" id="sendCopyCancelBtn">
                    <i class="fas fa-times"></i><span>Cancel</span>
                </button>
                <button type="submit" class="btn-modern btn-refer" @if(empty($case->victim_email)) disabled style="opacity:.55;cursor:not-allowed;" @endif>
                    <i class="fas fa-paper-plane"></i><span>Send Now</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/case-number.js') }}"></script>
<script src="{{ asset('js/case-form.js') }}"></script>
<script src="{{ asset('js/notifications.js') }}"></script>
<script>
    window.onafterprint = function() {
        // ...existing code...
    };

    // Flash notification trigger
    (function(){
        const flash = document.getElementById('flash-data');
        if(!flash || !window.notify) return;
        const ok = flash.dataset.status;
        const err = flash.dataset.error;
        if(ok)  window.notify.success(ok, 4500);
        if(err) window.notify.error(err, 6000);
    })();

    // Modal logic (restored)
    const referToggle  = document.getElementById('referToggle');
    const referModal   = document.getElementById('referModal');
    const referCancel  = document.getElementById('referCancelBtn');
    const referCloseX  = document.getElementById('referCloseX');

    function openReferModal(){
        if(!referModal) return;
        referModal.style.display='flex';
        document.body.dataset.modalOpen = '1';
        document.body.style.overflow='hidden';
    }
    function closeReferModal(){
        if(!referModal) return;
        referModal.style.display='none';
        document.body.style.overflow='';
        delete document.body.dataset.modalOpen;
    }

    referToggle?.addEventListener('click', openReferModal);
    referCancel?.addEventListener('click', closeReferModal);
    referCloseX?.addEventListener('click', closeReferModal);

    referModal?.addEventListener('click', e => {
        if(e.target === referModal) closeReferModal();
    });

    document.addEventListener('keydown', e => {
        if(e.key === 'Escape' && document.body.dataset.modalOpen) closeReferModal();
    });

    // Recipient selection logic
    (function(){
        const selectAll = document.getElementById('selectAllRecipients');
        if(!selectAll) return;
        const boxes = () => Array.from(document.querySelectorAll('.recipient-checkbox'));
        selectAll.addEventListener('change', ()=> {
            boxes().forEach(cb => cb.checked = selectAll.checked);
        });
        // If user unchecks an individual box, uncheck master
        document.addEventListener('change', e=>{
            if(e.target.classList.contains('recipient-checkbox')){
                if(!e.target.checked) selectAll.checked = false;
                else {
                    const allSelected = boxes().every(cb=>cb.checked);
                    if(allSelected) selectAll.checked = true;
                }
            }
        });
        // Ensure at least one selection before submit
        const form = document.getElementById('referSubmitForm');
        form?.addEventListener('submit', (e)=>{
            if(!boxes().some(cb=>cb.checked)){
                e.preventDefault();
                if(window.notify){ window.notify.error('Select at least one recipient.', 4000); }
                else alert('Select at least one recipient.');
            }
        });
    })();

    // Send Copy modal logic (new)
    (function(){
        const trigger   = document.getElementById('sendCopyToggle');
        const modal     = document.getElementById('sendCopyModal');
        const cancelBtn = document.getElementById('sendCopyCancelBtn');
        const closeX    = document.getElementById('sendCopyCloseX');

        function open(){
            if(!modal || trigger.disabled) {
                if(trigger && trigger.disabled && window.notify){
                    window.notify.error('Victim email not available.', 4000);
                }
                return;
            }
            modal.style.display='flex';
            document.body.style.overflow='hidden';
        }
        function close(){
            if(!modal) return;
            modal.style.display='none';
            document.body.style.overflow='';
        }

        trigger?.addEventListener('click', open);
        cancelBtn?.addEventListener('click', close);
        closeX?.addEventListener('click', close);
        modal?.addEventListener('click', e => { if(e.target === modal) close(); });
        document.addEventListener('keydown', e => {
            if(e.key === 'Escape' && modal?.style.display === 'flex') close();
        });
    })();
</script>
@endpush
@endsection