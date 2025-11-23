@extends('layouts.desk-officer')

@section('title', 'Dashboard - WCPU Desk Officer')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
@endpush

@section('content')
<div class="p-6 font-raleway">
    <!-- Header -->
    <!-- Header -->
<div class="max-w-6xl mx-auto mb-6">
    <h1 class="text-2xl font-semibold">
        <strong>{{ Auth::user()->first_name }}'s</strong> Dashboard
    </h1>
    @if(isset($barangayName))
        <p class="text-gray-500 text-sm">Barangay: {{ $barangayName }}</p>
    @endif
</div>

<!-- Main Content: Summary + Charts + Recent Cases -->
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Total Cases -->
        <div class="rounded-lg shadow-lg border-l-8 border-green-500 bg-white p-8 flex items-center justify-between h-40">
            <div>
                <div class="text-sm uppercase text-gray-500 font-semibold">Total Cases</div>
                <div class="text-3xl font-bold text-gray-800">{{ $stats['totalCases'] ?? 0 }}</div>
            </div>
            <div class="h-16 w-16 rounded-full bg-green-500 text-white flex items-center justify-center text-2xl">
                <i class="fas fa-file-alt"></i>
            </div>
        </div>

        <!-- Today's Cases -->
        <div class="rounded-lg shadow-lg border-l-8 border-yellow-400 bg-white p-8 flex items-center justify-between h-40">
            <div>
                <div class="text-sm uppercase text-gray-500 font-semibold">Today's Cases</div>
                <div class="text-3xl font-bold text-gray-800">{{ $stats['todayCases'] ?? 0 }}</div>
            </div>
            <div class="h-16 w-16 rounded-full bg-yellow-400 text-white flex items-center justify-center text-2xl">
                <i class="fas fa-calendar-day"></i>
            </div>
        </div>

        <!-- Cases Referred -->
        <div class="rounded-lg shadow-lg border-l-8 border-purple-500 bg-white p-8 flex items-center justify-between h-40">
            <div>
                <div class="text-sm uppercase text-gray-500 font-semibold">Cases Referred</div>
                <div class="text-3xl font-bold text-gray-800">{{ $stats['casesReferred'] ?? 0 }}</div>
            </div>
            <div class="h-16 w-16 rounded-full bg-purple-500 text-white flex items-center justify-center text-2xl">
                <i class="fas fa-share-square"></i>
            </div>
        </div>
    </div>

    <!-- Charts & Recent Cases -->
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Case Types Overview -->
        <div class="flex-1 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-chart-pie mr-2"></i> Case Types Overview
            </h3>
            <canvas id="caseTypesChart" class="w-full" style="min-height: 300px;"></canvas>
        </div>

        <!-- Recent Cases -->
        <div class="flex-1 bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">
                <i class="fas fa-list-ul mr-2"></i> Recent Cases
            </h3>
            <div class="space-y-4">
                @forelse($recentCases as $case)
                    <div class="border rounded-lg p-4 hover:shadow transition flex flex-col sm:flex-row justify-between items-start gap-4">
                        <div class="flex-1">
                            <div class="text-sm text-gray-500 font-medium">#{{ $case->case_number ?? 'N/A' }}</div>
                            <div class="text-lg font-semibold text-gray-800">{{ $case->victim_name ?? 'No Name' }}</div>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @php
                                    $abuseType = strtolower($case->abuse_type ?? 'N/A');
                                    $typeColor = '#' . \App\Http\Controllers\AdminController::getAbuseTypeColor($abuseType);
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium border"
                                      style="background-color: {{ $typeColor }}20; color: {{ $typeColor }}; border-color: {{ $typeColor }}40;">
                                    {{ ucfirst($case->abuse_type ?? 'N/A') }}
                                </span>
                                <span class="text-gray-500 text-xs">
                                    {{ $case->created_at ? $case->created_at->format('M d, Y') : 'N/A' }}
                                </span>
                            </div>
                        </div>
                        @php
                            $statusColor = $case->status ? '#' . \App\Http\Controllers\AdminController::getStatusColor($case->status) : '#6c757d';
                        @endphp
                        <div class="text-white text-xs font-semibold px-3 py-1 rounded-full self-start"
                             style="background-color: {{ $statusColor }};">
                            {{ $case->status ?? 'Pending' }}
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <i class="fas fa-inbox fa-3x text-gray-400 mb-3"></i>
                        <h5 class="text-gray-700 font-semibold">No cases found</h5>
                        <a href="{{ route('desk-officer.cases.create') }}"
                           class="inline-flex items-center gap-1 text-sm bg-red-600 text-white px-3 py-1.5 rounded hover:bg-red-700 transition">
                            <i class="fas fa-plus text-xs"></i> Create New Case
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const caseTypes = @json($caseTypes ?? []);
    const labels = caseTypes.map(c => c.name);
    const data = caseTypes.map(c => c.cases_count);

    const ctx = document.getElementById('caseTypesChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: data,
                backgroundColor: ['#dc2626', '#a855f7', '#9333ea', '#f472b6', '#e11d48'], // red & purple tones
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { enabled: true }
            }
        }
    });
});
</script>
@endpush

</div>

@push('scripts')
<script src="{{ asset('js/scroll-behavior.js') }}"></script>
<script>
    // === Keep the same Chart.js and localStorage logic ===
    let caseTypesChart = null;

    document.addEventListener('DOMContentLoaded', function() {
        const caseTypeTitle = document.getElementById('caseTypeTitle');
        if (caseTypeTitle) {
            if (localStorage.getItem('caseTypeTitleCrossed') === 'true') {
                caseTypeTitle.classList.add('line-through', 'opacity-70', 'bg-black/5');
            }
            caseTypeTitle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.toggle('line-through');
                this.classList.toggle('opacity-70');
                localStorage.setItem('caseTypeTitleCrossed', this.classList.contains('line-through'));
            });
        }

        console.log('DOM Content Loaded - Initializing charts...');
        console.log('Barangay Cases Data:', {!! json_encode($barangayCases ?? []) !!});

        const caseTypesCtx = document.getElementById('caseTypesChart');
        if (!caseTypesCtx) return;

        const caseTypesData = {!! json_encode(
            $caseTypes->map(fn($type) => [
                'id' => $type->id,
                'name' => $type->name,
                'republic_act' => $type->republic_act ?? null,
                'cases_count' => (int)($type->cases_count ?? 0)
            ])->filter(fn($type) => $type['cases_count'] > 0) ?? []
        ) !!};

        console.log('Case Types with Cases Data:', caseTypesData);
        const caseTypesContainer = caseTypesCtx.closest('.relative');

        if (caseTypesData.length === 0) {
            caseTypesContainer.innerHTML = `
                <div class="flex flex-col items-center justify-center h-full text-center p-6">
                    <i class="fas fa-chart-pie text-5xl text-gray-300 mb-3"></i>
                    <p>No case data available for {{ $barangayName ?? 'this barangay' }}</p>
                    <p class="text-gray-500 text-sm">No cases have been reported yet.</p>
                </div>`;
            return;
        }

        const baseColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#5a5c69', '#858796', '#3a3b45'];

        const sortedData = [...caseTypesData].sort((a, b) => b.cases_count - a.cases_count);
        const labels = sortedData.map(t => t.republic_act || t.name);
        const data = sortedData.map(t => t.cases_count);

        function hexToRgba(hex, alpha) {
            const bigint = parseInt(hex.slice(1), 16);
            const r = (bigint >> 16) & 255;
            const g = (bigint >> 8) & 255;
            const b = bigint & 255;
            return `rgba(${r},${g},${b},${alpha})`;
        }

        caseTypesChart = new Chart(caseTypesCtx, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    data,
                    backgroundColor: baseColors,
                    borderColor: baseColors.map(c => hexToRgba(c, 0.8)),
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                scales: {
                    x: { beginAtZero: true, grid: { drawBorder: false } },
                    y: {
                        title: { display: true, text: 'Republic Act', font: { weight: 'bold' } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush
@endsection
