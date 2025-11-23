@php
    // Get last notification view time from session
    $lastViewedTime = session('notifications_last_viewed', 0);
    
    // Use current UTC timestamp for comparison
    $currentTime = time();
    
    $activities = [];
    // Get recent cases for notifications
    try {
        $recentCases = \App\Models\CaseModel::with('barangay')->orderBy('created_at', 'desc')->limit(10)->get();
    } catch (\Exception $e) {
        $recentCases = collect();
    }
    
    // Add case creation activities
    foreach($recentCases as $case) {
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

<div class="notification-icon">
    <i class="fas fa-bell"></i>
    @if($unreadCount > 0)
    <span class="notification-badge">{{ $unreadCount }}</span>
    @endif
</div>

<!-- Notification Dropdown -->
<div class="notification-dropdown">
    <div class="notification-header">
        <h4 style="color: purple;">Recent Activity</h4>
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

@push('scripts')
<script>
// Notification functionality - only add once
if (!window.notificationInitialized) {
    window.notificationInitialized = true;
    
    document.addEventListener('DOMContentLoaded', function() {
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
                            document.querySelectorAll('.notification-item.unread').forEach(item => {
                                item.classList.remove('unread');
                            });
                            const badge = document.querySelector('.notification-badge');
                            if (badge) badge.style.display = 'none';
                        }
                    })
                    .catch(error => console.error('Error:', error));
                });
            }
        }
    });
}
</script>
@endpush
