<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Case {{ $case->case_number }} - Official Report</title>
<style>
/* A4 portrait with comfortable margins for official letter */
/* UPDATED: increase top margin to give the header more breathing room */
@page { size: A4 portrait; margin: 25mm 14mm 16mm 14mm; counter-increment: page; }
html,body{margin:0;padding:0;height:100%;font-family: "Times New Roman", Times, serif;color:#000;}
/* Slightly larger base font for better readability */
body{font-size:14px;line-height:1.28}

/* Header - centered identity */
.header {
	display:flex;
	flex-direction:column;
	align-items:center;
	justify-content:center;
	gap:4px;
	margin-bottom:8px;
	text-align:center;
}
.gov-left, .gov-right {
	text-align:center;
	font-size:13px;
	line-height:1.15;
}
.header-center { display:none; } /* optional emblem placeholder hidden for centered header */

.report-title {
	text-align:center;
	margin:8px 0 12px;
}
.report-title h1{
	font-size:20px;
	letter-spacing:1px;
	margin:0;
}
.report-sub { text-align:center; font-size:12px; color:#333; margin-bottom:6px; }

/* Main container */
/* UPDATED: small top padding inside container for extra spacing from page edge */
.container{max-width:190mm;margin:0 auto;padding:6mm 4mm 0 4mm;}

/* Metadata table */
.meta-table, .data-table {
	width:100%;
	border-collapse:collapse;
	margin-bottom:8px;
}
.meta-table th, .meta-table td, .data-table th, .data-table td {
	border:1px solid #000;
	padding:9px 11px;
	vertical-align:top;
	font-size:12px;
}
.meta-table th { width:28%; background:#f2f2f2; font-weight:700; text-transform:uppercase; font-size:12px; }
.section-title { font-weight:700; font-size:13px; margin:10px 0 6px; text-transform:uppercase; }

/* Two-column compact grid */
.row { display:flex; gap:10px; margin-bottom:6px; }
.col { flex:1; min-width:0; }
.kv { display:flex; gap:6px; align-items:flex-start; }
.kv .k { width:30%; font-weight:700; font-size:12px; }
.kv .v { font-size:12px; word-break:break-word; }

/* Paragraphs in pre-wrap */
.prewrap { white-space:pre-wrap; word-wrap:break-word; hyphens:auto; font-size:12px; }

/* Signature: use table to guarantee side-by-side placement and avoid breaks */
.sig-table {
	width:100%;
	border-collapse:collapse;
	margin-top:20px;
	page-break-inside:avoid;
	-webkit-column-break-inside:avoid;
	-webkit-page-break-inside:avoid;
}
.sig-table td {
	width:50%;
	vertical-align:bottom;
	text-align:center;
	padding-top:12px;
}
.sig-line {
	display:block;
	margin:34px auto 10px;
	width:70%;
	border-top:1px solid #000;
	height:1px;
}
.small-muted{font-size:12px;color:#666;}

/* Footer - fixed and small */
.footer {
	position:fixed;
	bottom:6mm;
	left:14mm;
	right:14mm;
	font-size:11px;
	color:#333;
	display:flex;
	justify-content:space-between;
	align-items:center;
	padding-top:6px;
	border-top:1px solid #e0e0e0;
	background:transparent;
}
.page-number::after { content: "Page " counter(page); }

/* Reduce spacing for long reports */
.table-compact th, .table-compact td { padding:7px 9px; font-size:12px; }

/* Print helpers */
@media print {
	.header, .footer { -webkit-print-color-adjust:exact; color-adjust:exact; }
}
</style>
</head>
<body>
<div class="container">

	<header class="header">
		<div class="gov-left">
			<div style="font-weight:700;">REPUBLIC OF THE PHILIPPINES</div>
			<div>Province of Cavite</div>
			<div>Municipality of Silang</div>
		</div>

		<div class="header-center">
			{{-- optional centered emblem placeholder if needed --}}
		</div>

		<div class="gov-right">
			<div style="font-weight:700;">BARANGAY {{ strtoupper($case->barangay->name ?? 'N/A') }}</div>
			<div style="font-size:10px;">Women and Children Protection Unit (WCPU)</div>
		</div>
	</header>

	<div class="report-title">
		<h1>Barangay Case Report</h1>
	</div>
	<div class="report-sub">Official record of reported VAWC incidents — Confidential</div>

	<!-- Top metadata -->
	@php
	    // detect explicit case reference fields (if present on the model)
	    $caseRef = $case->case_ref ?? $case->case_reference ?? $case->reference ?? null;
	@endphp

	<table class="meta-table table-compact">
		<tr>
			<th>Case Number</th>
			<td>{{ $case->case_number ?? 'N/A' }}</td>
			<th>Date Filed</th>
			<td>{{ $case->created_at ? $case->created_at->format('F j, Y \a\t g:i A') : 'N/A' }}</td>
		</tr>
		<tr>
			<th>Status</th>
			<td>{{ $case->status ?? 'N/A' }}</td>
			<th>Type of Abuse</th>
			<td>{{ $case->abuse_type ?? 'N/A' }}</td>
		</tr>
		@if($caseRef && (string)$caseRef !== (string)$case->id)
		<tr>
			<th>Case Ref.</th>
			<td colspan="3">{{ $caseRef }}</td>
		</tr>
		@endif
	</table>

	<!-- Victim & Perpetrator -->
	<div class="section-title">Victim Information</div>
	<table class="data-table table-compact">
		<tr><th>Full Name</th><td>{{ $case->victim_name ?? 'N/A' }}</td></tr>
		<tr>
			<th>Age / Gender</th>
			<td>{{ $case->victim_age ?? 'N/A' }} / {{ $case->victim_gender ?? 'N/A' }}</td>
		</tr>
		<tr><th>Contact / Email</th><td>{{ $case->victim_contact ?? 'N/A' }} {{ $case->victim_email ? ' / '.$case->victim_email : '' }}</td></tr>
		<tr><th>Address</th><td class="prewrap">{{ $case->victim_address ?? 'N/A' }}</td></tr>
	</table>

	<div class="section-title">Perpetrator Information</div>
	<table class="data-table table-compact">
		<tr><th>Full Name</th><td>{{ $case->abuser_name ?? 'N/A' }}</td></tr>
		<tr><th>Age</th><td>{{ $case->abuser_age ?? 'N/A' }}</td></tr>
		<tr><th>Relationship</th><td>{{ $case->abuse_relationship ?? 'N/A' }}</td></tr>
	</table>

	<div class="section-title">Incident Details</div>
	<table class="data-table table-compact">
		<tr><th>Date of Incident</th><td>{{ $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('F j, Y') : 'N/A' }}</td></tr>
		<tr><th>Time</th><td>{{ $case->incident_time ? \Carbon\Carbon::parse($case->incident_time)->format('h:i A') : 'N/A' }}</td></tr>
		<tr><th>Location</th><td class="prewrap">{{ $case->incident_location ?? 'N/A' }}</td></tr>
		<tr><th>Details</th><td class="prewrap">{{ $case->incident_details ?? 'N/A' }}</td></tr>
	</table>

	@if($case->documents)
	<div class="section-title">Supporting Documents</div>
	<table class="data-table table-compact">
		<tr><th>Submitted</th>
		<td>
			@php $docs = is_string($case->documents) ? json_decode($case->documents, true) : $case->documents; @endphp
			@if(is_array($docs) && count($docs))
				@foreach($docs as $d) • {{ $d }}@if(!$loop->last)<br>@endif @endforeach
			@else N/A
			@endif
		</td></tr>
	</table>
	@endif

	<div class="section-title">Case Management</div>
	<table class="data-table table-compact">
		<tr><th>Created</th><td>{{ $case->created_at ? $case->created_at->format('F j, Y \a\t g:i A') : 'N/A' }}</td></tr>
		<tr><th>Last Updated</th><td>{{ $case->updated_at ? $case->updated_at->format('F j, Y \a\t g:i A') : 'N/A' }}</td></tr>
		<tr><th>Assigned Officer / Created By</th><td>{{ $case->assignedTo->full_name ?? 'N/A' }} / {{ $case->createdBy->full_name ?? 'System' }}</td></tr>
	</table>

	{{-- Replace existing signatures block with two-cell table --}}
	<table class="sig-table no-print">
		<tr>
			<td>
				<div style="font-weight:700;">Prepared by:</div>
				<span class="sig-line"></span>
				<div class="small-muted">Desk Officer</div>
			</td>
			<td>
				<div style="font-weight:700;">Approved by:</div>
				<span class="sig-line"></span>
				<div class="small-muted">Barangay Captain</div>
			</td>
		</tr>
	</table>

</div>

<footer class="footer no-print">
	<div class="confidential">CONFIDENTIAL — For official use of Barangay officers only.</div>
	<div class="page-number"></div>
</footer>
</body>
</html>
