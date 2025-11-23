@extends('layouts.desk-officer')

@section('title', 'Case #' . ($case->case_number ?? 'N/A'))

@push('styles')
<style>
/* Screen layout */
.case-page-wrapper {
    padding: 1.5rem;
}
.case-actions { display:flex; gap:.5rem; align-items:center; }
.case-report {
    background:#fff;
    margin:0 auto;
    max-width:980px;
    padding:1rem 1.25rem;
    border-radius:6px;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
}

/* Print tweaks kept minimal; full print handled by case-print view */
@media print {
    .no-print { display:none !important; }
    body { background:#fff; color:#000; }
    .case-report { box-shadow:none; padding:6mm; max-width:100%; }
    .case-page-wrapper { padding:0; }
}

.refer-modal-overlay{position:fixed;inset:0;display:none;align-items:center;justify-content:center;background:rgba(0,0,0,.45);z-index:1050;padding:1rem;}
.refer-modal{background:#fff;border-radius:10px;max-width:480px;width:100%;padding:1.25rem 1.5rem;box-shadow:0 10px 28px -6px rgba(0,0,0,.35);position:relative;}
.refer-modal h5{margin:0 0 .6rem;font-weight:600;font-size:1rem;}
.refer-recipient-list{background:#f8f9fa;border:1px solid #e5e7eb;border-radius:6px;padding:.7rem .85rem;max-height:170px;overflow:auto;}
.refer-modal .modal-actions{display:flex;gap:.6rem;margin-top:1rem;flex-wrap:wrap;}
.btn-modern{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:6px;font-weight:500;border:none;cursor:pointer;text-decoration:none;color:#fff;background:linear-gradient(135deg,#7c3299,#6a1b9a);}
.btn-cancel-gray{background:#e2e6ea;border:1px solid #d0d5da;color:#333;}
</style>
@endpush

@section('content')
@php
    // Resolve refer recipients (DB list or env CSV, same as admin)
    $useDb = filter_var(env('USE_DB_RECIPIENTS', false), FILTER_VALIDATE_BOOL);
    $referRecipients = [];
    if($useDb){
        $referRecipients = \App\Models\ReportRecipient::active()
            ->orderBy('id')
            ->pluck('email')
            ->filter(fn($e)=>filter_var($e,FILTER_VALIDATE_EMAIL))
            ->values()
            ->all();
    } else {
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
@endphp

<div class="case-page-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-0">Case #{{ $case->case_number ?? 'N/A' }}</h3>
            <small class="text-muted">Viewing case details</small>
        </div>

        <div class="case-actions no-print">
            <a href="{{ route('desk-officer.cases.index') }}" class="btn btn-outline-secondary btn-sm" aria-label="Back to cases">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>

            {{-- Open generated PDF in new tab using encrypted id --}}
            <a href="{{ route('desk-officer.cases.print', ['hash' => encrypt($case->id)]) }}"
               target="_blank"
               rel="noopener"
               class="btn btn-primary btn-sm"
               aria-label="Print case">
                <i class="fas fa-print me-1"></i> Print
            </a>

            {{-- Refer Case (same as in admin) --}}
            <button type="button" id="referToggle" class="btn-modern btn-sm" style="margin-left:.25rem;">
                <i class="fas fa-share-square"></i><span>Refer Case</span>
            </button>
        </div>
    </div>

    <div class="case-report">
        {{-- Render the existing partial that contains the case fields --}}
        @includeIf('desk-officer._case-details', ['case' => $case])
    </div>

    <div class="no-print mt-3">
        <a href="{{ route('desk-officer.cases.edit', ['hash' => encrypt($case->id)]) }}" class="btn btn-primary" id="editCaseBtn">
            <i class="fas fa-edit me-1"></i> Edit Case
        </a>
    </div>
</div>

{{-- Refer Case Modal --}}
<div class="refer-modal-overlay no-print" id="referModal" role="dialog" aria-modal="true" aria-labelledby="referModalTitle">
    <div class="refer-modal">
        <button type="button" id="referCloseX" aria-label="Close"
            style="position:absolute;top:6px;right:10px;background:transparent;border:none;font-size:20px;line-height:1;color:#555;cursor:pointer;">&times;</button>
        <h5 id="referModalTitle"><i class="fas fa-share-square me-1"></i>Refer Case</h5>
        <p style="font-size:.85rem;margin:0 0 .6rem;">Select recipient(s) to send this case report:</p>

        <div class="refer-recipient-list">
            @if(count($referRecipients))
                <div style="margin-bottom:.5rem;display:flex;align-items:center;gap:.5rem;">
                    <input type="checkbox" id="selectAllRecipients" style="transform:scale(1.1);cursor:pointer;">
                    <label for="selectAllRecipients" style="font-size:.75rem;cursor:pointer;">Select All</label>
                </div>
                @foreach($referRecipients as $email)
                    <div style="display:flex;align-items:center;gap:.45rem;margin-bottom:.35rem;">
                        <input type="checkbox"
                               name="recipients[]"
                               value="{{ $email }}"
                               class="recipient-checkbox"
                               form="referSubmitForm"
                               style="cursor:pointer;">
                        <span style="font-size:.85rem;">{{ $email }}</span>
                    </div>
                @endforeach
            @else
                <span style="font-size:.8rem;color:#dc3545;">No recipients configured.</span>
            @endif
        </div>

        <small style="display:block;margin-top:.5rem;font-size:.7rem;color:#666;">
            A PDF copy of the case report will be attached.
        </small>

        <form id="referSubmitForm" method="POST" action="{{ route('admin.case.email', $case->id) }}">
            @csrf
            <div class="modal-actions">
                <button type="button" class="btn-cancel-gray" id="referCancelBtn">
                    <i class="fas fa-times"></i><span> Cancel</span>
                </button>
                <button type="submit" class="btn-modern">
                    <i class="fas fa-paper-plane"></i><span> Send Now</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Scripts --}}
@push('scripts')
<script>
(function(){
    // Refer modal
    const referToggle  = document.getElementById('referToggle');
    const referModal   = document.getElementById('referModal');
    const referCancel  = document.getElementById('referCancelBtn');
    const referCloseX  = document.getElementById('referCloseX');
    const selectAll    = document.getElementById('selectAllRecipients');
    const boxes        = () => Array.from(document.querySelectorAll('.recipient-checkbox'));
    function openRefer(){ if(referModal){ referModal.style.display='flex'; document.body.style.overflow='hidden'; } }
    function closeRefer(){ if(referModal){ referModal.style.display='none'; document.body.style.overflow=''; } }
    referToggle?.addEventListener('click', openRefer);
    referCancel?.addEventListener('click', closeRefer);
    referCloseX?.addEventListener('click', closeRefer);
    referModal?.addEventListener('click', e=>{ if(e.target===referModal) closeRefer(); });
    document.addEventListener('keydown', e=>{ if(e.key==='Escape' && referModal?.style.display==='flex') closeRefer(); });
    selectAll?.addEventListener('change', ()=> boxes().forEach(cb=> cb.checked = selectAll.checked));
    // ensure at least one recipient
    document.getElementById('referSubmitForm')?.addEventListener('submit', e=>{
        if(!boxes().some(cb=>cb.checked)){
            e.preventDefault();
            alert('Select at least one recipient.');
        }
    });
})();
</script>
@endpush
@endsection
