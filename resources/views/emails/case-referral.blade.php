{{-- filepath: c:\Users\USER\WCPU_WEB\resources\views\emails\case-referral.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Case Referral Notification</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .header { background: #7c3299; color: white; padding: 20px; text-align: center; }
        .content { background: #f9f9f9; padding: 20px; }
        .info-row { margin: 10px 0; }
        .label { font-weight: bold; color: #555; }
        .footer { text-align: center; padding: 20px; color: #777; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Case Referral Notification</h2>
        <p>Women and Children Protection Unit</p>
    </div>
    <div class="content">
        <p>Dear {{ $referral->recipient_name }},</p>
        <p>A new case has been referred to you.</p>
        <div class="info-row"><span class="label">Referral Number:</span> {{ $referral->referral_number }}</div>
        <div class="info-row"><span class="label">Case Number:</span> {{ $referral->case->case_number ?? '' }}</div>
        <div class="info-row"><span class="label">Date of Referral:</span> {{ $referral->date_of_referral->format('F d, Y') }}</div>
        <div class="info-row"><span class="label">Client Name:</span> {{ $referral->client_name }}</div>
        <div class="info-row"><span class="label">Client Age:</span> {{ $referral->client_age }}</div>
        <div class="info-row"><span class="label">Reason for Referral:</span> {{ $referral->reason_for_referral }}</div>
        <div class="info-row"><span class="label">Services Requested:</span> {{ $referral->specific_services_requested }}</div>
        @if($referral->additional_notes)
        <div class="info-row"><span class="label">Additional Notes:</span> {{ $referral->additional_notes }}</div>
        @endif
        <div class="info-row"><span class="label">Referred By:</span> {{ $referral->referred_by_name }} ({{ $referral->referred_by_designation }})</div>
    </div>
    <div class="footer">
        <p>This is an automated notification from the WCPU Case Management System.</p>
        <p>Referral Number: {{ $referral->referral_number }}</p>
    </div>
</body>
</html>