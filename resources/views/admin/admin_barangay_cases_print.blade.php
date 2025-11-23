<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Barangay Cases Report - WCPU</title>
    <style>
        /* Desk-officer style print setup */
        @media print {
            @page { size: A4; margin: 0.5in; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; background:#fff; color:#000; }
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; line-height: 1.4; color: #000; background: #fff; }
        
        /* Header consistent with desk-officer prints */
        .header { text-align: center; margin-bottom: 24px; padding-bottom: 14px; border-bottom: 2px solid #000; }
         
        .header h1 { font-size: 20px; color: #000; margin-bottom: 4px; font-weight: bold; text-transform: uppercase; }
        .header h2 { font-size: 16px; color: #000; margin-bottom: 8px; font-weight: bold; }
        .header .print-info {
            font-size: 11px;
            color: #333;
            margin-top: 10px;
        }
        
        .print-button { position: fixed; top: 20px; right: 20px; background: #333; color: #fff; border: none; padding: 10px 18px; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 500; box-shadow: 0 2px 10px rgba(0,0,0,0.1); z-index: 1000; }
        .print-button:hover { background: #000; }
         
        .summary-section { margin-bottom: 24px; background: #fff; padding: 14px; border-radius: 0; border: 1px solid #000; }
        .summary-title {
            font-size: 14px; font-weight: bold; color: #000; margin-bottom: 10px; text-transform: uppercase;
        }
        .summary-stats { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 12px; }
        .summary-stat { text-align: center; flex: 1; min-width: 150px; }
        .summary-stat .number { font-size: 18px; font-weight: bold; color: #000; display: block; }
        .summary-stat .label { font-size: 11px; color: #333; margin-top: 4px; }
         
        .barangay-section {
             margin-bottom: 40px;
             break-inside: avoid;
         }
         
        .barangay-header { background: #fff; color: #000; padding: 10px 12px; font-size: 13px; font-weight: bold; border: 1px solid #000; margin-bottom: 0; }
        .barangay-stats { background: #fff; padding: 8px 12px; font-size: 11px; border: 1px solid #000; border-top: none; margin-bottom: 10px; }
        .barangay-stats span { margin-right: 16px; font-weight: 500; }
         
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 11px; }
        table th, table td { border: 1px solid #000; padding: 6px; vertical-align: top; }
        table th { background: #f5f5f5; color: #000; text-align: left; font-weight: 600; font-size: 10px; }
        table tr:nth-child(even) { background: #fff; }
        .case-number { font-weight: 600; color: #000; }
        .status-badge { padding: 2px 6px; border-radius: 10px; font-size: 9px; font-weight: 600; color: #000; border: 1px solid #000; background:#fff; }
        .abuse-type { padding: 2px 6px; border-radius: 8px; font-size: 9px; font-weight: 500; border: 1px solid #000; display: inline-block; color:#000; }
         
         .no-cases {
             text-align: center;
             padding: 20px;
            color: #333;
             font-style: italic;
         }
         
         .footer {
             margin-top: 40px;
             padding-top: 20px;
             border-top: 1px solid #000;
             text-align: center;
             font-size: 10px;
             color: #333;
         }
         
         @media screen {
            .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
         }
         
         @media print {
            .container { max-width: none; margin: 0; padding: 0; }
         }
         
        /* Signature block */
        .signature-table { width:100%; margin-top:24px; border-collapse:collapse; border:none; }
        .signature-table td { width:50%; vertical-align:top; padding:0 24px; border:none; }
        .signature-cell .sig-label { font-size:13px; margin-bottom:16px; }
        .signature-cell .sig-line { border-bottom:1px solid #000; height:22px; margin:46px 0 6px; }
        .signature-cell .sig-role { text-align:center; font-size:12px; }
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
            <h2>All Barangay Cases Report</h2>
            <div class="print-info">
                Generated on: {{ now()->format('F j, Y \a\t g:i A') }} ({{ now()->format('T') }})<br>
                Total Barangays with Cases: {{ $barangayData->count() }}
            </div>
        </div>
        
        <!-- Summary Section -->
        <div class="summary-section">
            <div class="summary-title">Overall Summary</div>
            <div class="summary-stats">
                <div class="summary-stat">
                    <span class="number">{{ $grandTotals['case_reported'] }}</span>
                    <div class="label">Case Reported</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $grandTotals['case_referred'] ?? 0 }}</span>
                    <div class="label">Case Referred</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $grandTotals['case_filed'] }}</span>
                    <div class="label">Case Filed</div>
                </div>
                <div class="summary-stat">
                    <span class="number">{{ $grandTotals['total_cases'] }}</span>
                    <div class="label">Total Cases</div>
                </div>
            </div>
        </div>
        
        <!-- Barangay Summary Table -->
        <div class="barangay-summary-section">
            <div class="summary-title" style="margin-bottom: 20px;">Barangay Cases Summary</div>
            
            @if($barangayData->count() > 0)
                <table style="font-size: 12px;">
                    <thead>
                        <tr>
                            <th style="width: 40%; text-align: left;">Barangay</th>
                            <th style="width: 15%; text-align: center;">Case Reported</th>
                            <th style="width: 15%; text-align: center;">Case Referred</th>
                            <th style="width: 15%; text-align: center;">Case Filed</th>
                            <th style="width: 15%; text-align: center;">Total Cases</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangayData as $data)
                            <tr>
                                <td style="font-weight: 600; color: #6a1b9a; padding: 12px 15px;">
                                    {{ $data['barangay']->name }}
                                </td>
                                <td style="text-align: center; color: #ffc107; font-weight: 600; padding: 12px 15px;">
                                    {{ $data['case_reported'] }}
                                </td>
                                <td style="text-align: center; color: #fd7e14; font-weight: 600; padding: 12px 15px;">
                                    {{ $data['case_referred'] ?? 0 }}
                                </td>
                                <td style="text-align: center; color: #28a745; font-weight: 600; padding: 12px 15px;">
                                    {{ $data['case_filed'] }}
                                </td>
                                <td style="text-align: center; font-weight: 700; color: #6a1b9a; padding: 12px 15px;">
                                    {{ $data['total_cases'] }}
                                </td>
                            </tr>
                        @endforeach
                        <!-- Grand Total Row -->
                        <tr style="background: #6a1b9a; color: white; font-weight: bold;">
                            <td style="padding: 15px; font-size: 14px;">
                                <strong>GRAND TOTAL</strong>
                            </td>
                            <td style="text-align: center; padding: 15px; font-size: 14px;">
                                <strong>{{ $grandTotals['case_reported'] }}</strong>
                            </td>
                            <td style="text-align: center; padding: 15px; font-size: 14px;">
                                <strong>{{ $grandTotals['case_referred'] }}</strong>
                            </td>
                            <td style="text-align: center; padding: 15px; font-size: 14px;">
                                <strong>{{ $grandTotals['case_filed'] }}</strong>
                            </td>
                            <td style="text-align: center; padding: 15px; font-size: 14px;">
                                <strong>{{ $grandTotals['total_cases'] }}</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>
            @else
                <div class="no-cases" style="margin-top: 50px;">
                    <h3>No Cases Found</h3>
                    <p>There are no cases recorded in any barangay at this time.</p>
                </div>
            @endif
        </div>
        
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
            <p>For questions or concerns, please contact the system administrator.</p>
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
