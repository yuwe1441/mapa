<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $barangay->name }} Cases Report - WCPU</title>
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
            
            .page-break {
                page-break-before: always;
            }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #6a1b9a;
        }
        
        .header h1 {
            font-size: 24px;
            color: #6a1b9a;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .header h2 {
            font-size: 18px;
            color: #333;
            margin-bottom: 10px;
            word-wrap: break-word;
            max-width: 80%;
            margin-left: auto;
            margin-right: auto;
        }
        
        .header .print-info {
            font-size: 11px;
            color: #666;
            margin-top: 10px;
        }
        
        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #6a1b9a;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .print-button:hover {
            background: #5a1585;
        }
        
        .summary-section {
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }
        
        .summary-title {
            font-size: 16px;
            font-weight: bold;
            color: #6a1b9a;
            margin-bottom: 15px;
        }
        
        .summary-stats {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .summary-stat {
            text-align: center;
            flex: 1;
            min-width: 150px;
        }
        
        .summary-stat .number {
            font-size: 24px;
            font-weight: bold;
            color: #6a1b9a;
            display: block;
        }
        
        .summary-stat .label {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        table th {
            background: #6a1b9a;
            color: white;
            padding: 10px 8px;
            text-align: center;
            font-weight: 500;
            font-size: 11px;
            border: 1px solid #5a1585;
        }
        
        table td {
            padding: 8px;
            border: 1px solid #dee2e6;
            vertical-align: top;
            text-align: center;
        }
        
        table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .case-number {
            font-weight: 600;
            color: #6a1b9a;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 500;
            color: white;
            text-align: center;
            display: inline-block;
            min-width: 70px;
        }
        
        .status-case-reported { background: #ffc107; color: #000; }
        .status-case-referred { background: #fd7e14; }
        .status-case-filed { background: #28a745; }
        .status-pending { background: #ffc107; color: #000; }
        .status-in-progress { background: #17a2b8; }
        .status-resolved { background: #28a745; }
        .status-closed { background: #6c757d; }
        .status-referred { background: #fd7e14; }
        
        .abuse-type {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 500;
            border: 1px solid;
            display: inline-block;
        }
        
        .no-cases {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-style: italic;
        }
        
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        @media screen {
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
            }
        }
        
        @media print {
            .container {
                max-width: none;
                margin: 0;
                padding: 0;
            }
        }
        
        /* Signature block */
        .signature-table { 
            width: 100%; 
            margin-top: 40px; 
            border-collapse: collapse; 
            border: none; 
        }
        .signature-table td { 
            width: 50%; 
            vertical-align: top; 
            padding: 0 24px; 
            border: none; 
        }
        .signature-cell .sig-label { 
            font-size: 13px; 
            margin-bottom: 16px; 
        }
        .signature-cell .sig-line { 
            border-bottom: 1px solid #000; 
            height: 22px; 
            margin: 46px 0 6px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Print Button (hidden when printing) -->
        <button class="print-button no-print" onclick="window.print()">
            <i class="fas fa-print"></i> Print Report
        </button>
        
        <!-- Header -->
        <div class="header">
            <h1>Women and Children Protection Unit</h1>
            <h2>{{ $barangay->name }} Barangay Cases Report</h2>
            <div class="print-info">
                Generated on: {{ now()->format('F j, Y \a\t g:i A') }} ({{ now()->format('T') }})<br>
                Total Cases: {{ $totalCases }}
            </div>
        </div>
        
        <!-- Summary Section -->
        <div class="summary-section">
            <div class="summary-title">{{ $barangay->name }} Cases Summary</div>
            <div class="summary-stats">
                <div class="summary-stat">
                    <span class="number">{{ $caseReported }}</span>
                    <div class="label">Case Reported</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $caseReferred }}</span>
                    <div class="label">Case Referred</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $caseFiled }}</span>
                    <div class="label">Case Filed</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $totalCases }}</span>
                    <div class="label">Total Cases</div>
                </div>
            </div>
        </div>
        
        <!-- Cases Table -->
        @if($cases->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 16%;">Case Number</th>
                        <th style="width: 16%;">Date Reported</th>
                        <th style="width: 24%;">Victim Name</th>
                        <th style="width: 20%;">Type of Abuse</th>
                        <th style="width: 12%;">Status</th>
                        <th style="width: 12%;">Date Created</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cases as $case)
                        <tr>
                            <td class="case-number">{{ $case->case_number ?? 'N/A' }}</td>
                            <td>{{ $case->date_reported ? \Carbon\Carbon::parse($case->date_reported)->format('M d, Y') : 'N/A' }}</td>
                            <td>{{ $case->victim_name ?? 'N/A' }}</td>
                            <td>
                                @if($case->abuse_type)
                                    @php
                                        $abuseType = strtolower($case->abuse_type);
                                        $typeColor = '#' . \App\Http\Controllers\AdminController::getAbuseTypeColor($abuseType);
                                    @endphp
                                    <span class="abuse-type" style="background-color: {{ $typeColor }}20; color: {{ $typeColor }}; border-color: {{ $typeColor }}40;">
                                        {{ ucfirst($case->abuse_type) }}
                                    </span>
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>
                                @if($case->status)
                                    @php
                                        $statusClass = 'status-' . strtolower(str_replace(' ', '-', $case->status));
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $case->status }}
                                    </span>
                                @else
                                    <span class="status-badge status-pending">Pending</span>
                                @endif
                            </td>
                            <td>{{ $case->created_at ? $case->created_at->format('M d, Y') : 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-cases">
                <h3>No Cases Found</h3>
                <p>There are no cases recorded for {{ $barangay->name }} barangay at this time.</p>
            </div>
        @endif
        
        <!-- Signature -->
        <table class="signature-table">
            <tr>
                <td class="signature-cell">
                    <div class="sig-label">Prepared by:</div>
                    <div class="sig-line"></div>
                </td>
                <td class="signature-cell">
                    <div class="sig-label">Approved by:</div>
                    <div class="sig-line"></div>
                </td>
            </tr>
        </table>
        
        <!-- Footer -->
        <div class="footer">
            <p>This report was generated automatically by the WCPU Case Management System.</p>
            <p>{{ $barangay->name }} Barangay Cases Report - {{ $printDate }}</p>
        </div>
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
