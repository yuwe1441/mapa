<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Report - {{ $case->case_number }} - WCPU</title>
    <style>
        @media print {
            @page {
                margin: 0.5in;
                size: A4;
            }
            
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .no-print {
                display: none !important;
            }
            
            .action-buttons {
                display: none !important;
            }
            
            body {
                margin: 0;
                font-size: 12px;
            }
            
            .case-report {
                margin: 0;
                padding: 20px;
                box-shadow: none;
            }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 13px;
            line-height: 1.4;
            color: #333;
            background: white;
        }
        
        .case-report {
            background: white;
            margin: 20px auto;
            max-width: 800px;
            padding: 30px;
            font-family: Arial, sans-serif;
            line-height: 1.4;
        }
        
        .report-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        
        .case-info-line {
            margin: 10px 0;
            font-size: 14px;
        }
        
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 13px;
        }
        
        .form-table th,
        .form-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        .form-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .label-cell {
            width: 30%;
            font-weight: bold;
            background-color: #f9f9f9;
        }
        
        .value-cell {
            width: 70%;
        }
        
        .section-header {
            font-weight: bold;
            font-size: 14px;
            margin: 25px 0 10px 0;
            text-transform: uppercase;
        }
        
        .action-buttons {
            margin: 20px 0;
            text-align: center;
        }
        
        .btn {
            padding: 12px 24px;
            margin: 0 10px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            text-decoration: none;
        }
        
        .btn-back {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
        }
        
        .btn-back:hover {
            background: linear-gradient(135deg, #5a6268, #495057);
            color: white;
        }
        
        .btn-print {
            background: linear-gradient(135deg, #7c3299, #6a1b9a);
            color: white;
        }
        
        .btn-print:hover {
            background: linear-gradient(135deg, #6a1b9a, #5a1585);
            color: white;
        }
        
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            margin: 30px 0 5px 0;
            height: 20px;
        }

        /* Reliable PDF signature layout */
        .signature-table { width:100%; margin-top:45px; border-collapse:collapse; }
        .signature-table td { width:50%; vertical-align:top; padding:0 24px; }
        .signature-cell .sig-label { font-size:13px; margin-bottom:16px; }
        .signature-cell .sig-line { border-bottom:1px solid #000; height:22px; margin:46px 0 6px; }
        .signature-cell .sig-role { text-align:center; font-size:12px; }
        /* Hide old flex version in print/PDF if it exists */
        .signature-section { display:none !important; }
        @media screen {
            /* If you still want the original flex layout on screen, show it and hide table */
            /* .signature-section { display:flex !important; } */
            /* .signature-table { display:none; } */
        }

        /* Optional footer placeholder (hidden on screen) */
        @media print {
            .email-note { display:none; }
        }
    </style>
</head>
<body>
    <div class="case-report">
        <!-- Action Buttons -->
        <div class="action-buttons no-print">
            <a href="javascript:history.back()" class="btn btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to Case
            </a>
            <button onclick="window.print()" class="btn btn-print">
                <i class="fas fa-print"></i>
                Print Report
            </button>
        </div>

        <!-- Header -->
        <div class="report-header">
            <div class="report-title">VAWC CASE REPORT FORM</div>
            <div class="case-info-line">Case Number: <strong>{{ $case->case_number }}</strong></div>
            <div class="case-info-line">BARANGAY: <strong>{{ $barangayName }}</strong>, Municipality: Silang</div>
            <div class="case-info-line">Province: Cavite</div>
            <div class="case-info-line">Status: <strong>{{ $case->status }}</strong></div>
            <div class="case-info-line" style="margin-top: 15px; font-size: 12px; color: #666;">
                <strong>Generated on:</strong> {{ now()->format('F j, Y \a\t g:i A') }} ({{ now()->format('T') }})
            </div>
        </div>

        <!-- Case Information -->
        <div class="section-header">CASE INFORMATION</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Case Number</td>
                <td class="value-cell">{{ $case->case_number }}</td>
            </tr>
            <tr>
                <td class="label-cell">Type of Case</td>
                <td class="value-cell">{{ $case->abuse_type ?? 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Date Reported</td>
                <td class="value-cell">{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('F j, Y') : 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Status</td>
                <td class="value-cell">{{ $case->status ?? 'Pending' }}</td>
            </tr>
        </table>

        <!-- Victim Information -->
        <div class="section-header">VICTIM INFORMATION</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Full Name</td>
                <td class="value-cell">{{ $case->victim_name ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Age</td>
                <td class="value-cell">{{ $case->victim_age ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Gender</td>
                <td class="value-cell">{{ $case->victim_gender ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Contact Number</td>
                <td class="value-cell">{{ $case->victim_contact ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Address</td>
                <td class="value-cell">{{ $case->victim_address ?? 'Not provided' }}</td>
            </tr>
        </table>

        <!-- Perpetrator Information -->
        <div class="section-header">PERPETRATOR INFORMATION</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Full Name</td>
                <td class="value-cell">{{ $case->abuser_name ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Age</td>
                <td class="value-cell">{{ $case->abuser_age ?? 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Relationship to Victim</td>
                <td class="value-cell">{{ $case->abuse_relationship ?? 'Not specified' }}</td>
            </tr>
        </table>

        <!-- Incident Details -->
        <div class="section-header">INCIDENT DETAILS</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Date of Incident</td>
                <td class="value-cell">{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') : 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Time of Incident</td>
                <td class="value-cell">{{ $case->incident_time ? \Carbon\Carbon::parse($case->incident_time)->format('h:i A') : 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Location</td>
                <td class="value-cell">{{ $case->incident_location ?? 'Not specified' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Incident Details</td>
                <td class="value-cell">{{ $case->incident_details ?? 'No details provided' }}</td>
            </tr>
        </table>

        @if($case->witness_name || $case->witness_contact)
        <!-- Witness Information -->
        <div class="section-header">WITNESS INFORMATION</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Witness Name</td>
                <td class="value-cell">{{ $case->witness_name ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Contact Number</td>
                <td class="value-cell">{{ $case->witness_contact ?? 'Not provided' }}</td>
            </tr>
        </table>
        @endif

        @if($case->documents)
        <!-- Supporting Documents -->
        <div class="section-header">SUPPORTING DOCUMENTS</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Documents Submitted</td>
                <td class="value-cell">
                    @php
                        $documents = is_string($case->documents) ? json_decode($case->documents, true) : $case->documents;
                    @endphp
                    @if(is_array($documents) && count($documents) > 0)
                        @foreach($documents as $document)
                            • {{ $document }}<br>
                        @endforeach
                    @else
                        No documents specified
                    @endif
                </td>
            </tr>
        </table>
        @endif

        <!-- Case Management -->
        <div class="section-header">CASE MANAGEMENT</div>
        <table class="form-table">
            <tr>
                <td class="label-cell">Case Created</td>
                <td class="value-cell">{{ $case->created_at ? $case->created_at->format('F j, Y \a\t g:i A') : 'Not available' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Last Updated</td>
                <td class="value-cell">{{ $case->updated_at ? $case->updated_at->format('F j, Y \a\t g:i A') : 'Not available' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Assigned Officer</td>
                <td class="value-cell">{{ $case->assignedTo->full_name ?? 'Not assigned' }}</td>
            </tr>
            <tr>
                <td class="label-cell">Created By</td>
                <td class="value-cell">{{ $case->createdBy->full_name ?? 'System' }}</td>
            </tr>
        </table>

        <!-- NEW: Table-based signature block for PDF -->
        <table class="signature-table">
            <tr>
                <td class="signature-cell">
                    <div class="sig-label">Prepared by:</div>
                    <div class="sig-line"></div>
                    <div class="sig-role">Desk Officer</div>
                </td>
                <td class="signature-cell">
                    <div class="sig-label">Approved by:</div>
                    <div class="sig-line"></div>
                    <div class="sig-role">Barangay Captain</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="email-note" style="text-align:center;margin:25px 0 10px;font-size:11px;color:#777;">
        This PDF was system‑generated on {{ now()->format('Y-m-d H:i') }}.
    </div>

    <script>
        // Auto-focus print dialog when page loads (optional)
        // window.addEventListener('load', function() {
        //     setTimeout(function() {
        //         window.print();
        //     }, 500);
        // });
    </script>
</body>
</html>
