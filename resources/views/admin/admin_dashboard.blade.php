@extends('layouts.main')

@section('title', 'Dashboard - WCPU Admin')

@section('content')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/header-behavior.css') }}">
@endpush
    <!-- Top Header -->
    <header class="top-header">
        <div class="header-left">
            <h2>Dashboard</h2>
        </div>
        <div class="header-right">
            <div class="notification-icon">
                <i class="fas fa-bell"></i>
                @php
                    // Get last notification view time from session
                    $lastViewedTime = session('notifications_last_viewed', 0);
                    
                    // Use current UTC timestamp for comparison
                    $currentTime = time();
                    
                    $activities = [];
                    // Add case creation activities
                    foreach(($recentCases ?? []) as $case) {
                        // Convert to UTC timestamp for consistent comparison
                        $caseTimestamp = $case->created_at ? $case->created_at->getTimestamp() : $currentTime;
                        
                        // Only show notifications that are (1) newer than last viewed AND (2) not in the future
                        $isUnread = ($caseTimestamp > $lastViewedTime) && ($caseTimestamp <= $currentTime);
                        
                        $activities[] = [
                            'type' => 'case_created',
                            'icon' => 'file-alt',
                            'text' => 'New case <strong>#' . ($case->case_number ?? 'N/A') . '</strong> was created',
                            'time' => $case->created_at ? $case->created_at->diffForHumans() : 'Just now',
                            'timestamp' => $caseTimestamp,
                            'unread' => $isUnread
                        ];
                        
                        // Only add status update as separate notification if it was updated AFTER creation
                        // (meaning status was changed, not just set during creation)
                        if (!empty($case->status) && $case->updated_at && $case->created_at) {
                            $updateTimestamp = $case->updated_at->getTimestamp();
                            $createdTimestamp = $case->created_at->getTimestamp();
                            
                            // Only show status update if it happened at least 1 minute after creation
                            if ($updateTimestamp > $createdTimestamp + 60) {
                                // Only show if newer than last viewed AND not in the future
                                $isUpdateUnread = ($updateTimestamp > $lastViewedTime) && ($updateTimestamp <= $currentTime);
                                
                                $activities[] = [
                                    'type' => 'status_updated',
                                    'icon' => 'check-circle',
                                    'text' => 'Case <strong>#' . ($case->case_number ?? 'N/A') . '</strong> status set to <strong>' . $case->status . '</strong>',
                                    'time' => $case->updated_at->diffForHumans(),
                                    'timestamp' => $updateTimestamp,
                                    'unread' => $isUpdateUnread
                                ];
                            }
                        }
                    }
                    // Sort activities by timestamp (newest first)
                    usort($activities, function($a, $b) {
                        return $b['timestamp'] <=> $a['timestamp'];
                    });
                    $recentActivities = $activities;
                    
                    // Count only unread notifications
                    $unreadCount = count(array_filter($recentActivities, function($activity) {
                        return $activity['unread'] ?? false;
                    }));
                @endphp
                @if($unreadCount > 0)
                <span class="notification-badge">{{ $unreadCount }}</span>
                @endif
            </div>
            
            <!-- Notification Dropdown -->
            <div class="notification-dropdown">
        <div class="notification-header">
            <h4  style="color: purple;">Recent Activity</h4>
            <span class="mark-all-read" style="background-color: purple;">Mark all as read</span>
        </div>
        <div class="notification-list">
            @forelse($recentActivities as $activity)
                <div class="notification-item {{ $activity['unread'] ?? false ? 'unread' : '' }}">
                    <div class="notification-icon"><i class="fas fa-{{ $activity['icon'] ?? 'bell' }}"></i></div>
                    <div class="notification-content">
                        <p>{!! $activity['text'] ?? 'No activity details' !!}</p>
                        <span class="notification-time">{{ $activity['time'] ?? 'Just now' }}</span>
                    </div>
                </div>
            @empty
                <div class="notification-item">
                    <div class="notification-content">
                        <p>No recent activity</p>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="notification-footer">
            <a href="#"></a>
        </div>
    </div>
            <div class="user-menu">
                <div class="user-info" style="margin-top: -30px;">
                    <span class="user-name">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</span>
                    <span class="user-role">{{ Auth::user()->position }}</span>
                </div>
            </div>
        </div>
    </header>

            <h2 class="dashboard-title">Reports</h2>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Notification functionality
    const notificationIcon = document.querySelector('.notification-icon');
    const notificationDropdown = document.querySelector('.notification-dropdown');
    const markAllReadBtn = document.querySelector('.mark-all-read');

    if (notificationIcon && notificationDropdown) {
        // Toggle dropdown on click
        notificationIcon.addEventListener('click', function(e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!notificationIcon.contains(e.target) && !notificationDropdown.contains(e.target)) {
                notificationDropdown.classList.remove('show');
            }
        });

        // Mark all as read functionality
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function() {
                // Send AJAX request to mark notifications as read
                fetch('/admin/notifications/mark-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove unread styling from all notifications
                        document.querySelectorAll('.notification-item.unread').forEach(item => {
                            item.classList.remove('unread');
                        });
                        
                        // Hide notification badge
                        const badge = document.querySelector('.notification-badge');
                        if (badge) {
                            badge.style.display = 'none';
                        }
                        
                        // Update session storage
                        sessionStorage.setItem('notifications_last_viewed', Date.now());
                    }
                })
                .catch(error => {
                    console.error('Error marking notifications as read:', error);
                });
            });
        }
    }
});
</script>
@endpush
            
            <!-- Summary Statistics -->
            <div class="summary-stats">
                <div class="stat-card">
                    <i class="fas fa-file-alt"></i>
                    <div class="count">{{ $totalCases ?? 0 }}</div>
                    <div class="label">Total Cases</div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="count">{{ $totalUsers ?? 0 }}</div>
                    <div class="label">Active Users</div>
                </div>

                <div class="stat-card">
                    <i class="fas fa-folder-open"></i>
                    <div class="count">{{ $activeCases ?? 0 }}</div>
                    <div class="label">Active Cases</div>
                </div>
                
                
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <div class="count">{{ $todayCases ?? 0 }}</div>
                    <div class="label">Today's Cases</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-share-square"></i>
                    <div class="count">{{ $referredCases ?? 0 }}</div>
                    <div class="label">Referred Cases</div>
                </div>
            </div>
            
            <!-- First Row Charts -->
            <div class="stats-grid stats-grid-two-columns">
                <!-- Barangay Case Counts -->
                <div class="stats-card">
                    <h3><i class="fas fa-chart-bar"></i> Cases by Barangay</h3>
                    <div class="chart-container" style="height: 400px; position: relative;">
                        <canvas id="barangayChart"></canvas>
                        @if(empty($barangayCases) || count($barangayCases) === 0)
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #6c757d;">
                                <i class="fas fa-chart-bar fa-3x mb-2"></i>
                                <p>No case data available by barangay</p>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Case Types Chart -->
                <div class="stats-card">
                    <h3><i class="fas fa-chart-pie"></i> Case Types Distribution</h3>
                    <div class="chart-container" style="position: relative; height: 400px;">
                        <canvas id="caseTypesChart"></canvas>
                        @if(empty($caseTypes) || count($caseTypes) === 0)
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; color: #6c757d;">
                                <i class="fas fa-chart-pie fa-3x mb-2"></i>
                                <p>No case type data available</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
         

@push('scripts')
<script src="{{ asset('js/scroll-behavior.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Notification dropdown toggle
        const notificationIcon = document.querySelector('.notification-icon');
        const notificationDropdown = document.querySelector('.notification-dropdown');
        
        // Toggle dropdown when clicking notification icon
        if (notificationIcon) {
            notificationIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                this.classList.toggle('active');
                
                // Toggle current dropdown
                if (this.classList.contains('active')) {
                    notificationDropdown.classList.add('show');
                    
                    // Mark notifications as read when dropdown is opened
                    const unreadItems = notificationDropdown.querySelectorAll('.notification-item.unread');
                    if (unreadItems.length > 0) {
                        // Make AJAX call to mark notifications as read
                        fetch('{{ route("notifications.mark-read") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            unreadItems.forEach(item => {
                                item.classList.remove('unread');
                            });
                            // Update badge count
                            const badge = document.querySelector('.notification-badge');
                            if (badge) {
                                badge.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error marking notifications as read:', error);
                        });
                    }
                } else {
                    notificationDropdown.classList.remove('show');
                }
            });
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (notificationIcon && notificationDropdown && !notificationIcon.contains(e.target) && !notificationDropdown.contains(e.target)) {
                notificationDropdown.classList.remove('show');
                notificationIcon.classList.remove('active');
            }
        });
        
        // Mark all as read functionality
        const markAllRead = document.querySelector('.mark-all-read');
        if (markAllRead) {
            markAllRead.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Make AJAX call to mark notifications as read
                fetch('{{ route("notifications.mark-read") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(() => {
                    const notificationItems = notificationDropdown.querySelectorAll('.notification-item.unread');
                    notificationItems.forEach(item => {
                        item.classList.remove('unread');
                    });
                    
                    // Update badge count
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        badge.style.display = 'none';
                    }
                });
            });
        }
        
        console.log('DOM Content Loaded - Initializing charts and notifications...');
        console.log('Barangay Cases Data:', {!! json_encode($barangayCases ?? []) !!});
        console.log('Case Types Data:', {!! json_encode($caseTypes ?? []) !!});
        // Barangay cases chart
        const barangayCtx = document.getElementById('barangayChart');
        if (barangayCtx) {
            // Ensure we have valid data
            let barangayData = {!! json_encode($barangayCases ?? []) !!};
            
            // If no data, show a message
            if (!Array.isArray(barangayData) || barangayData.length === 0) {
                barangayData = [{
                    barangay: 'No Data Available',
                    count: 1,
                    color: '#6c757d'
                }];
            }
            
            // Sort data by count in descending order
            barangayData.sort((a, b) => b.count - a.count);
            
            // Limit to top 10 for better visualization
            if (barangayData.length > 10) {
                barangayData = barangayData.slice(0, 10);
            }
            
            console.log('Barangay Chart Data:', barangayData);
            
            new Chart(barangayCtx, {
                type: 'bar',
                data: {
                    labels: barangayData.map(item => item.barangay || 'Unassigned'),
                    datasets: [{
                        label: 'Number of Cases',
                        data: barangayData.map(item => item.count),
                        backgroundColor: barangayData.map(item => item.color || '#6c757d'),
                        borderColor: barangayData.map(item => {
                            const color = item.color || '#6c757d';
                            return color.replace(')', ', 0.8)').replace('rgb', 'rgba');
                        }),
                        borderWidth: 1,
                        borderRadius: 4,
                        maxBarThickness: 40,
                        barPercentage: 0.8,
                        categoryPercentage: 0.9
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y', // Horizontal bars
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                stepSize: 1,
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                display: true,
                                drawBorder: false,
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            title: {
                                display: true,
                                text: 'Number of Cases',
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            }
                        },
                        y: {
                            ticks: {
                                font: {
                                    size: 12
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 13,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.x !== null) {
                                        label += context.parsed.x.toLocaleString() + ' case' + (context.parsed.x !== 1 ? 's' : '');
                                    }
                                    return label;
                                },
                                title: function(tooltipItems) {
                                    return tooltipItems[0].label;
                                }
                            }
                        }
                    },
                    layout: {
                        padding: {
                            left: 10,
                            right: 15,
                            top: 10,
                            bottom: 10
                        }
                    },
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }

        // Case types chart
        const typeCtx = document.getElementById('caseTypesChart');
        if (typeCtx) {
            const caseTypes = {!! json_encode(collect($caseTypes ?? [])->sortByDesc('count')->values()) !!};
            
            new Chart(typeCtx, {
                type: 'doughnut',
                data: {
                    labels: caseTypes.map(item => item.name),
                    datasets: [{
                        data: caseTypes.map(item => item.count),
                        backgroundColor: caseTypes.map(item => '#' + item.color),
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 10,
                        weight: 0.5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    radius: '90%',
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                font: {
                                    size: 12
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const dataset = data.datasets[0];
                                            const value = dataset.data[i];
                                            const backgroundColor = dataset.backgroundColor[i];
                                            
                                            return {
                                                text: `${label}: ${value} case${value !== 1 ? 's' : ''}`,
                                                fillStyle: backgroundColor,
                                                hidden: isNaN(dataset.data[i]) || chart.getDatasetMeta(0).data[i].hidden,
                                                lineCap: 'round',
                                                lineDash: [],
                                                lineDashOffset: 0,
                                                lineJoin: 'round',
                                                lineWidth: 1,
                                                strokeStyle: backgroundColor,
                                                pointStyle: 'circle',
                                                rotation: 0
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 13,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            },
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} case${value !== 1 ? 's' : ''} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true,
                        duration: 1000,
                        easing: 'easeOutQuart'
                    },
                    layout: {
                        padding: 15
                    }
                }
            });
        }
    });

</script>
@endpush

@endsection
