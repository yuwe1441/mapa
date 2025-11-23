<div>
    <form id="referralDetailsForm" method="POST" action="/desk-officer/referrals/{{ $referral->id }}">
        @csrf
        {{-- Add method spoofing for PUT --}}
        <input type="hidden" name="_method" value="PUT">
        <div class="mb-3">
            <label class="form-label">Name of Client</label>
            <input type="text" class="form-control" name="client_name" value="{{ $referral->client_name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" class="form-control" name="client_age" value="{{ $referral->client_age }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Sex</label>
            <input type="text" class="form-control" name="client_sex" value="{{ $referral->client_sex }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Service/s Needed</label>
            <textarea class="form-control" name="specific_services_requested" rows="3">{{ $referral->specific_services_requested }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Referring/Receiving Agency</label>
            <input type="text" class="form-control" name="recipient_name" value="{{ $referral->recipient_name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">From/To Whom</label>
            <input type="text" class="form-control" name="referred_by_name" value="{{ $referral->referred_by_name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Date of Referral</label>
            <input type="date" class="form-control" name="date_of_referral" value="{{ \Carbon\Carbon::parse($referral->date_of_referral)->format('Y-m-d') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Date Referral Received/Sent</label>
            <input type="date" class="form-control" name="received_at" value="{{ $referral->feedback_received_at ? \Carbon\Carbon::parse($referral->feedback_received_at)->format('Y-m-d') : '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Action Taken by Receiving Organization</label>
            <textarea class="form-control" name="action_taken" rows="3">{{ $referral->feedback ?? 'No feedback data' }}</textarea>
            {{-- Debug: {{ var_dump($referral->feedback) }} --}}
        </div>
        <div class="mb-3">
            <label class="form-label">By Whom</label>
            <input type="text" class="form-control" name="by_whom" value="{{ optional($referral->referredBy)->first_name ?? '-' }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea class="form-control" name="remarks" rows="3">{{ $referral->additional_notes }}</textarea>
        </div>
        
        <div class="mb-3 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary" id="saveReferralBtn">Save</button>
            <a href="{{ route('desk-officer.referrals.print', $referral->id) }}" class="btn btn-secondary" target="_blank">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('referralDetailsForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const formData = new FormData(form);
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Saving...';
        
        fetch('/desk-officer/referrals/{{ $referral->id }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': formData.get('_token'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error('HTTP ' + response.status + ': ' + text);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                window.location.href = '{{ route("desk-officer.referrals") }}';
            } else {
                throw new Error('Update failed');
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
            console.error('Error:', error);
            button.disabled = false;
            button.textContent = 'Save';
        });
    });
});
</script>
