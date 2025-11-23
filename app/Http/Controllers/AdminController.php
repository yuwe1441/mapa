<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\User;
use App\Models\CaseStatus;
use App\Models\CaseType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard with statistics and recent cases.
     */
    /**
     * Get color for status
     * 
     * @param string $status The status to get the color for
     * @return string The color code
     */
    public static function getStatusColor($status)
    {
        $colors = [
            'Case Reported' => 'ffc107',  // Yellow
            'Case Referred' => 'fd7e14',  // Orange
            'Case Filed' => '28a745',  // Green
            // Legacy support for old statuses
            'Pending' => 'ffc107',  // Yellow
            'In Progress' => '17a2b8',  // Teal
            'Resolved' => '28a745',  // Green
            'Closed' => '6c757d',  // Gray
            'Referred' => 'fd7e14',  // Orange
        ];
        
        return $colors[$status] ?? '6c757d';  // Default to gray
    }
    /**
     * Get color for abuse type
     * 
     * @param string $type The abuse type to get the color for
     * @return string The color code
     */
    public static function getAbuseTypeColor($type)
    {
        $colors = [
            'RA 11930' => 'dc3545',  // Red
            'RA 9262' => '6f42c1',  // Purple
            'RA 8353' => 'e83e8c',  // Pink
            'RA 7610' => '20c997',  // Teal
            'RA 9208/10364' => 'fd7e14',  // Orange
            'RA 7877' => '17a2b8',  // Cyan
            'RA 11313' => '6610f2',  // Indigo
            'RA 11596' => '6c757d',  // Gray
            'RA 9775' => '6f42c1',  // Purple
            'RA 9344' => 'e83e8c',  // Pink
        ];
        
        return $colors[$type] ?? '6c757d';  // Default to gray
    }
    
    public function dashboard()
    {
        // Debug: Check database connection and tables
        try {
            // Check database connection
            \DB::connection()->getPdo();
            
            // Check if tables exist and have data
            $tables = ['cases', 'users', 'barangays'];
            $tableInfo = [];
            
            foreach ($tables as $table) {
                try {
                    $count = \DB::table($table)->count();
                    $tableInfo[$table] = [
                        'exists' => true,
                        'count' => $count,
                        'columns' => \Schema::hasTable($table) ? \Schema::getColumnListing($table) : []
                    ];
                } catch (\Exception $e) {
                    $tableInfo[$table] = [
                        'exists' => false,
                        'error' => $e->getMessage()
                    ];
                }
            }
            
            \Log::info('Database Debug Info:', ['tables' => $tableInfo]);
            
        } catch (\Exception $e) {
            \Log::error('Database connection failed: ' . $e->getMessage());
            return view('admin.admin_dashboard', [
                'dbError' => true,
                'errorMessage' => 'Database connection error: ' . $e->getMessage()
            ]);
        }
        try {
            // Debug: Log database connection status
            \DB::connection()->getPdo();
            \Log::info('Database connection successful');
            
            // Get counts for dashboard cards with better error handling
            $totalCases = 0;
            $activeCases = 0;
            $totalUsers = 0;
            $todayCases = 0;
            
            try {
                // Get total cases count
                $totalCases = CaseModel::count();
                \Log::info('Total cases count: ' . $totalCases);
                
                // Get active cases count (cases that are not resolved or closed)
                $activeCases = CaseModel::where(function($query) {
                    $query->where('status', '!=', 'Resolved')
                          ->where('status', '!=', 'Closed');
                })->count();
                \Log::info('Active cases count: ' . $activeCases);
                
                // Get total users count
                $totalUsers = User::where('is_active', true)->count();
                \Log::info('Total active users: ' . $totalUsers);
                
                // Get today's cases count
                $todayCases = CaseModel::whereDate('created_at', today())->count();
                \Log::info("Today's cases: " . $todayCases);
                
                // Get referred cases count
                $referredCases = CaseModel::where('status', 'Case Referred')->count();
                \Log::info("Referred cases: " . $referredCases);
                
                // Get barangay count
                $barangayCount = \App\Models\Barangay::count();
                \Log::info('Total barangays: ' . $barangayCount);
                
            } catch (\Exception $e) {
                \Log::error('Error getting dashboard statistics: ' . $e->getMessage());
                \Log::error($e->getTraceAsString());
                
                // Set default values in case of error
                $totalCases = 0;
                $activeCases = 0;
                $totalUsers = 0;
                $todayCases = 0;
                $referredCases = 0;
                $barangayCount = 0;
            }
            
            // Get recent cases with only the fields we need
            $recentCases = CaseModel::select([
                    'id',
                    'case_number',
                    'victim_name',
                    'abuse_type',
                    'status',
                    'created_at',
                    'updated_at'
                ])
                ->latest()
                ->take(5)
                ->get()
                ->map(function($case) {
                    return (object)[
                        'id' => $case->id,
                        'case_number' => $case->case_number,
                        'victim_name' => $case->victim_name,
                        'abuse_type' => $case->abuse_type,
                        'status' => $case->status,
                        'created_at' => $case->created_at,
                        'updated_at' => $case->updated_at
                    ];
                });
                
            \Log::info('Recent cases loaded:', ['count' => $recentCases->count()]);
                
            // Get case status distribution directly from cases table
            $caseStatuses = CaseModel::select('status', \DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get()
                ->map(function($status) {
                    return (object)[
                        'name' => $status->status,
                        'count' => $status->count,
                        'color' => self::getStatusColor($status->status),
                        'slug' => strtolower($status->status)
                    ];
                });
                
            \Log::info('Case statuses loaded:', $caseStatuses->toArray());
                
            // Get case types distribution directly from cases table
            $caseTypes = CaseModel::select('abuse_type', \DB::raw('count(*) as count'))
                ->groupBy('abuse_type')
                ->get()
                ->map(function($type) {
                    return (object)[
                        'name' => ucfirst(str_replace('_', ' ', $type->abuse_type)),
                        'count' => $type->count,
                        'color' => self::getAbuseTypeColor($type->abuse_type),
                        'slug' => $type->abuse_type
                    ];
                });
                
            \Log::info('Case types loaded:', $caseTypes->toArray());
                
            // Get case counts by barangay for the chart
            $barangayCases = [];
            try {
                // Get all barangays with their case counts
                $barangayCases = \App\Models\Barangay::select(
                        'barangays.id',
                        'barangays.name',
                        'barangays.code',
                        \DB::raw('(SELECT COUNT(*) FROM `cases` WHERE `cases`.`case_designation` = barangays.id) as case_count')
                    )
                    ->whereExists(function($query) {
                        $query->select(\DB::raw(1))
                              ->from('cases')
                              ->whereRaw('`cases`.`case_designation` = barangays.id');
                    })
                    ->orderBy('case_count', 'desc')
                    ->get()
                    ->map(function($item) {
                        return [
                            'barangay' => $item->name,
                            'code' => $item->code,
                            'count' => (int)$item->case_count,
                            'color' => '#' . substr(md5($item->id), 0, 6)
                        ];
                    });
                
                // If no barangays with cases found, check if there are any cases at all
                if ($barangayCases->isEmpty()) {
                    $caseCount = CaseModel::count();
                    if ($caseCount > 0) {
                        $barangayCases = collect([[
                            'barangay' => 'Unassigned',
                            'code' => 'UNASSIGNED',
                            'count' => $caseCount,
                            'color' => '#6c757d'
                        ]]);
                    }
                }
                
                // If no barangays with cases found, check if there are any cases at all
                if ($barangayCases->isEmpty()) {
                    $caseCount = CaseModel::count();
                    \Log::info('No barangays with cases found. Total cases in system: ' . $caseCount);
                    
                    if ($caseCount > 0) {
                        // There are cases but no barangay association, show a single bar for unassigned cases
                        $barangayCases = collect([
                            [
                                'barangay' => 'Unassigned',
                                'count' => $caseCount,
                                'color' => '#6c757d'
                            ]
                        ]);
                        \Log::info('Created Unassigned entry with count: ' . $caseCount);
                    }
                } else {
                    // Log the first few barangays and their case counts for verification
                    $sampleData = $barangayCases->take(3)->map(function($item) {
                        return $item['barangay'] . ': ' . $item['count'] . ' cases';
                    })->implode(', ');
                    \Log::info('Sample barangay data: ' . $sampleData . '... (total: ' . $barangayCases->count() . ' barangays)');
                }
                
                // Log the complete data being sent to the view
                \Log::debug('Complete barangay cases data:', $barangayCases->toArray());
                \Log::info('Barangay cases loaded. Total barangays with cases: ' . $barangayCases->count());
            } catch (\Exception $e) {
                \Log::error('Error loading barangay cases: ' . $e->getMessage());
                // Return empty array if there's an error
                $barangayCases = [];
            }
                
            // Generate recent activities (placeholder - replace with actual activities from your system)
            $recentActivities = [
                [
                    'icon' => 'user-plus',
                    'text' => 'New case <strong>#2023-001</strong> was created',
                    'time' => '2 hours ago'
                ],
                [
                    'icon' => 'file-alt',
                    'text' => 'Case <strong>#2023-045</strong> was updated',
                    'time' => '5 hours ago'
                ],
                [
                    'icon' => 'user-shield',
                    'text' => 'New user <strong>john.doe</strong> was registered',
                    'time' => '1 day ago'
                ]
            ];

            // Prepare data for the view
            return view('admin.admin_dashboard', [
                'totalCases' => $totalCases,
                'activeCases' => $activeCases,
                'totalUsers' => $totalUsers,
                'todayCases' => $todayCases,
                'referredCases' => $referredCases,
                'barangayCount' => $barangayCount,
                'recentCases' => $recentCases,
                'caseStatuses' => $caseStatuses,
                'caseTypes' => $caseTypes,
                'barangayCases' => $barangayCases,
                'recentActivities' => $recentActivities,
                'dbError' => false
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Dashboard error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            // Return view with error flag and empty data
            return view('admin.admin_dashboard', [
                'totalCases' => 0,
                'activeCases' => 0,
                'totalUsers' => 0,
                'todayCases' => 0,
                'referredCases' => 0,
                'barangayCount' => 0,
                'recentCases' => collect(),
                'caseStatuses' => collect(),
                'caseTypes' => collect(),
                'barangayCases' => collect(),
                'recentActivities' => [],
                'dbError' => true,
                'errorMessage' => 'An error occurred while loading the dashboard. Please try again later.'
            ]);
        }
        
        // This code is unreachable due to the return statement in the try-catch block
        // Removed duplicate code to fix the issue
    }
    
    /**
     * Display a listing of all cases.
     */
    public function casesIndex()
    {
        $cases = CaseModel::with(['status', 'caseType', 'assignedTo', 'createdBy'])
            ->latest()
            ->paginate(15);
            
        $statuses = CaseStatus::orderBy('order')->get();
        $types = CaseType::orderBy('name')->get();
        $users = User::where('is_active', true)->get();
        
        return view('admin.admin_barangay_cases', [
            'cases' => $cases,
            'statuses' => $statuses,
            'types' => $types,
            'users' => $users
        ]);
    }
    
    /**
     * NEW METHOD - Display barangay cases with working buttons
     */
    public function casesIndexNew()
    {
        return view('admin.barangay_cases_working');
    }
    
    /**
     * Display a listing of all users.
     */
    /**
     * Display a listing of the users.
     */
    public function usersIndex(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');
        $department = $request->input('department');
        
        $users = User::with(['roles'])
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role, function($query) use ($role) {
                $query->whereHas('roles', function($q) use ($role) {
                    $q->where('slug', $role);
                });
            })
            ->when($status !== null, function($query) use ($status) {
                $query->where('is_active', $status);
            })
            ->when($department, function($query) use ($department) {
                $query->where('department', $department);
            })
            ->latest()
            ->paginate(15)
            ->appends([
                'search' => $search,
                'role' => $role,
                'status' => $status,
                'department' => $department,
            ]);
            
        // Get unique departments for filter
        $departments = User::select('department')
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department')
            ->filter();
            
        // Get all roles for filter
        $roles = \App\Models\Role::all();
            
        return view('admin.admin_users_table', compact(
            'users', 
            'search', 
            'role',
            'status',
            'department',
            'departments',
            'roles'
        ));
    }
    
    /**
     * Get user details for the modal
     * 
     * @param User $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function userDetails(User $user)
    {
        try {
            // Load the roles relationship if it's not already loaded
            if (!$user->relationLoaded('roles')) {
                $user->load('roles');
            }
            
            // Get the first role name or default to 'N/A'
            $roleName = 'N/A';
            if (method_exists($user, 'roles') && $user->roles->isNotEmpty()) {
                $role = $user->roles->first();
                $roleName = $role->name ?? 'N/A';
            }
            
            // Format the response
            return response()->json([
                'id' => $user->id,
                'first_name' => $user->first_name ?? '',
                'last_name' => $user->last_name ?? '',
                'name' => trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                'email' => $user->email ?? 'N/A',
                'role' => $roleName,
                'roles' => $user->roles->pluck('name')->toArray(),
                'department' => $user->department ?? 'N/A',
                'is_active' => (bool) ($user->is_active ?? false),
                'last_login_at' => $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Never',
                'position' => $user->position ?? 'N/A',
                'phone_number' => $user->phone_number ?? 'N/A',
                'created_at' => $user->created_at ? $user->created_at->format('M d, Y') : 'N/A',
                '_token' => csrf_token(),
            ]);
            
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error in userDetails: ' . $e->getMessage());
            
            // Return a basic error response
            return response()->json([
                'error' => 'Failed to load user details',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('admin.admin_register_user', compact('roles'));
    }


    
     
    public function edit(User $user)
    {
        $roles = \App\Models\Role::orderBy('name')->get();
        $user->load('roles');
        return view('admin.users.edit', compact('user', 'roles'));
    }
    
    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);
        
        $userData = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'position' => $validated['position'] ?? null,
            'department' => $validated['department'] ?? null,
            'is_active' => $request->has('is_active'),
        ];
        
        if (!empty($validated['password'])) {
            $userData['password'] = bcrypt($validated['password']);
        }
        
        $user->update($userData);
        $user->roles()->sync($validated['roles']);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }
    
    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deactivated successfully.');
    }
    
    /**
     * Restore the specified user.
     */
    public function restoreUser($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        
        return redirect()->route('admin.users.archived')
            ->with('success', 'User restored successfully.');
    }
    
    /**
     * Display a listing of archived users.
     */
    public function archivedUsers()
    {
        $users = User::onlyTrashed()
            ->with(['roles'])
            ->select('id', 'first_name', 'last_name', 'email', 'position', 'barangay', 'deleted_at')
            ->latest('deleted_at')
            ->paginate(15);
            
        return view('admin.admin_archived_users', compact('users'));
    } 

    /**
     * Get browser name from user agent
     */
    private function getBrowser($userAgent)
    {
        $browser = 'Unknown';
        
        if (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
            $browser = 'Internet Explorer';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            $browser = 'Mozilla Firefox';
        } elseif (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Google Chrome';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            $browser = 'Safari';
        } elseif (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR/') !== false) {
            $browser = 'Opera';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            $browser = 'Microsoft Edge';
        }
        
        return $browser;
    }
    
    /**
     * Get platform from user agent
     */
    private function getPlatform($userAgent)
    {
        $platform = 'Unknown';
        
        if (preg_match('/windows|win32/i', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $platform = 'Mac OS';
        } elseif (preg_match('/linux/i', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/android/i', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
            $platform = 'iOS';
        }
        
        return $platform;
    }
    
    /**
     * Format additional data for display
     */
    private function formatAdditionalData($properties)
    {
        $exclude = ['ip_address', 'user_agent', 'browser', 'platform'];
        $result = [];
        $userFields = ['user_id', 'causer_id', 'subject_id', 'created_by', 'updated_by', 'deleted_by'];
        
        // First, extract all user IDs we need to look up
        $userIds = [];
        foreach ($properties as $key => $value) {
            if (!in_array($key, $exclude) && !empty($value)) {
                if (in_array($key, $userFields) && is_numeric($value)) {
                    $userIds[] = $value;
                } elseif (is_array($value) && isset($value['id']) && is_numeric($value['id'])) {
                    $userIds[] = $value['id'];
                }
            }
        }
        
        // Pre-fetch all users in a single query
        $users = [];
        if (!empty($userIds)) {
            $users = \App\Models\User::whereIn('id', array_unique($userIds))->get()->keyBy('id');
        }
        
        // Process each property
        foreach ($properties as $key => $value) {
            if (in_array($key, $exclude) || empty($value)) {
                continue;
            }
            
            // Handle array/object values
            if (is_array($value) || is_object($value)) {
                $result[$key] = $this->formatComplexValue($value, $users);
            } 
            // Handle user ID fields
            elseif (in_array($key, $userFields) && is_numeric($value)) {
                $result[$key] = $this->formatUserId($value, $users);
            }
            // Handle other values
            else {
                $result[$key] = $value;
            }
        }
        
        return $result;
    }
    
    /**
     * Format a user ID with the user's full name if available
     */
    private function formatUserId($userId, $users)
    {
        if (isset($users[$userId])) {
            $user = $users[$userId];
            return $userId . ' - ' . trim($user->first_name . ' ' . $user->last_name);
        }
        return $userId . ' - Unknown User';
    }
    
    /**
     * Format complex values (arrays/objects)
     */
    private function isArrayOfFiles($arr)
    {
        if (!is_array($arr) || empty($arr)) return false;
        foreach ($arr as $item) {
            if (!is_string($item) || strpos($item, '/') === false) return false;
        }
        return true;
    }

    private function formatComplexValue($value, $users)
    {
        if (is_object($value)) {
            $value = (array) $value;
        }

        // If this looks like a CaseModel or full case data, show only summary fields
        if (isset($value['case_number']) && isset($value['victim_name'])) {
            return 'Case: ' . $value['case_number'] . ' (Victim: ' . $value['victim_name'] . ')';
        }

        // If this looks like documents/files, show only filenames/count
        if (isset($value['documents']) && is_array($value['documents'])) {
            $files = array_map(function($f) {
                return basename($f);
            }, $value['documents']);
            if (empty($files)) return '';
            $html = '<ul style="padding-left:20px; margin:0;">';
            foreach ($files as $file) {
                $html .= '<li>' . htmlspecialchars($file) . '</li>';
            }
            $html .= '</ul>';
            return $html;
        }
        // If the value itself is a list of files
        if (is_array($value) && $this->isArrayOfFiles($value)) {
            $files = array_map(function($f) {
                return basename($f);
            }, $value);
            return 'Documents: ' . implode(', ', $files);
        }
        
        // If it's a user object/array
        if (isset($value['id']) && is_numeric($value['id'])) {
            return $this->formatUserId($value['id'], $users);
        }
        
        // Recursively process arrays
        if (is_array($value)) {
            $result = [];
            foreach ($value as $k => $v) {
                if (is_array($v) || is_object($v)) {
                    $result[$k] = $this->formatComplexValue($v, $users);
                } elseif (is_numeric($v) && in_array($k, ['user_id', 'causer_id', 'subject_id'])) {
                    $result[$k] = $this->formatUserId($v, $users);
                } else {
                    $result[$k] = $v;
                }
            }
            return json_encode($result, JSON_PRETTY_PRINT);
        }
        
        return json_encode($value, JSON_PRETTY_PRINT);
    }
    
    public function userLogs($userId = null)
    {
        try {
            // Get activities with pagination and eager loading
            $query = \Spatie\Activitylog\Models\Activity::with(['causer']);
            
            // Show all activity logs for admin
            // No user filtering applied
            
            $activities = $query->orderBy('created_at', 'desc')
                              ->paginate(15);

            // Format the activities for the view
            $formattedLogs = $activities->map(function($activity) {
                try {
                    // Safely get causer information
                    $causer = $activity->causer;
                    
                    // Get user's full name and position
                    $userName = 'System';
                    $userPosition = 'System';
                    
                    if ($causer) {
                        // Get first name and last name
                        $firstName = $causer->first_name ?? '';
                        $lastName = $causer->last_name ?? '';
                        $userName = trim("$firstName $lastName");
                        
                        // Get position from the user's role or position field
                        $userPosition = $causer->position ?? 
                                     ($causer->role ? ucfirst($causer->role) : 'User');
                    }

                    // Get properties safely
                    $properties = $activity->properties ?? [];
                    if (is_string($properties)) {
                        $properties = json_decode($properties, true) ?? [];
                    }

                    // Format the date and time
                    $date = $activity->created_at ? $activity->created_at->format('M d, Y') : 'N/A';
                    $time = $activity->created_at ? $activity->created_at->format('h:i A') : 'N/A';

                    // Determine the action type and icon
                    $action = $activity->description ?? 'Performed an action';
                    $icon = 'fa-info-circle';
                    
                    $actionLower = strtolower($action);
                    if (str_contains($actionLower, 'login')) {
                        $icon = 'fa-sign-in-alt';
                    } elseif (str_contains($actionLower, 'create') || str_contains($actionLower, 'add')) {
                        $icon = 'fa-plus-circle';
                    } elseif (str_contains($actionLower, 'update') || str_contains($actionLower, 'edit')) {
                        $icon = 'fa-edit';
                    } elseif (str_contains($actionLower, 'delete') || str_contains($actionLower, 'remove')) {
                        $icon = 'fa-trash';
                    } elseif (str_contains($actionLower, 'export') || str_contains($actionLower, 'download')) {
                        $icon = 'fa-file-export';
                    }

                    return [
                        'id' => $activity->id,
                        'date' => $date,
                        'time' => $time,
                        'action' => $action,
                        'user' => $causer ? ($causer->id . ' - ' . $userName) : 'System',
                        'role' => $userPosition,
                        'icon' => $icon,
                        'causer' => $causer,
                        'properties' => $properties,
                        'log_name' => $activity->log_name ?? 'default',
                        'created_at' => $activity->created_at,
                        'updated_at' => $activity->updated_at,
                        'ip_address' => $properties['ip_address'] ?? null,
                        'user_agent' => $properties['user_agent'] ?? null,
                        'full_details' => [
                            'log_id' => $activity->id,
                            'action' => $action,
                            'description' => $activity->description,
                            'user' => $userName,
                            'user_id' => $causer ? $causer->id . ' - ' . $userName : 'System',
                            'position' => $userPosition,
                            'date' => $date,
                            'time' => $time,
                            'ip_address' => $properties['ip_address'] ?? 'N/A',
                            'user_agent' => $properties['user_agent'] ?? 'N/A',
                            'browser' => $this->getBrowser($properties['user_agent'] ?? ''),
                            'platform' => $this->getPlatform($properties['user_agent'] ?? ''),
                            'additional_data' => $this->formatAdditionalData($properties),
                            'log_type' => $activity->log_name ?? 'default'
                        ]
                    ];
                } catch (\Exception $e) {
                    \Log::error('Error formatting activity log', [
                        'activity_id' => $activity->id ?? null,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    
                    return [
                        'id' => $activity->id ?? 'error',
                        'date' => 'Error',
                        'time' => 'Error',
                        'action' => 'Error processing this log',
                        'user' => 'System',
                        'role' => 'System',
                        'icon' => 'fa-exclamation-triangle',
                        'error' => $e->getMessage()
                    ];
                }
            });

            return view('admin.admin_user_logs', [
                'activities' => $formattedLogs,
                'pagination' => $activities
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in AdminController@userLogs', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return view('admin.admin_user_logs', [
                'activities' => collect([
                    [
                        'id' => 'error',
                        'date' => now()->format('M d, Y'),
                        'time' => now()->format('h:i A'),
                        'action' => 'Error loading activity logs',
                        'user' => 'System',
                        'role' => 'System',
                        'icon' => 'fa-exclamation-circle',
                        'error' => $e->getMessage()
                    ]
                ]),
                'pagination' => null,
                'error' => $e->getMessage()
            ]);
        }
    }
    

    /**
     * Display the form to add a new case.
     */
    public function createCase()
    {
        $caseTypes = CaseType::orderBy('name')->get();
        $statuses = CaseStatus::orderBy('order')->get();
        $users = User::where('is_active', true)->get();
        
        return view('admin_add_new_case', [
            'caseTypes' => $caseTypes,
            'statuses' => $statuses,
            'users' => $users
        ]);
    }
    
    /**
     * Store a newly created case in storage.
     */
    public function storeCase(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            // Case Information
            'case_designation' => 'required|string|max:255',
            'case_number' => 'required|string|unique:cases,case_number',
            
            // Incident Details
            'incident_date' => 'required|date',
            'incident_time' => 'required|date_format:H:i',
            'date_reported' => 'required|date',
            'abuse_type' => 'required|string|max:255',
            'perpetrator_name' => 'nullable|string|max:255',
            'relationship_to_victim' => 'nullable|string|max:255',
            'case_details' => 'required|string',
            'status' => 'required|string|max:50',
            'assigned_to' => 'nullable|exists:users,id',
            
            // Victim Information
            'victim_name' => 'required|string|max:255',
            'victim_age' => 'required|integer|min:0|max:120',
            'victim_gender' => 'required|string|max:50',
            'victim_contact' => 'required|string|max:20',
            'victim_address' => 'required|string|max:255',
            
            // Abuser Information
            'abuser_name' => 'required|string|max:255',
            'abuser_age' => 'nullable|integer|min:0|max:120',
            'abuse_relationship' => 'required|string|max:255',
            'incident_location' => 'required|string|max:255',
            'incident_details' => 'required|string',
            
            // Witness Information
            'witness_name' => 'nullable|string|max:255',
            'witness_contact' => 'nullable|string|max:20',
            
            // Documents
            'statement' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'evaluation_form' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'medico_legal' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        try {
            // Handle file uploads
            $fileFields = [
                'statement' => 'statement_document',
                'evaluation_form' => 'evaluation_form',
                'medico_legal' => 'medico_legal'
            ];
            
            $filePaths = [];
            
            foreach ($fileFields as $field => $dbField) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $path = $file->store('case_documents', 'public');
                    $filePaths[$dbField] = $path;
                }
            }

            // Prepare case data
            $caseData = [
                // Case Information
                'case_designation' => $validated['case_designation'],
                'case_number' => $validated['case_number'],
                
                // Incident Details
                'incident_date' => $validated['incident_date'],
                'incident_time' => $validated['incident_time'],
                'date_reported' => $validated['date_reported'],
                'abuse_type' => $validated['abuse_type'],
                'perpetrator_name' => $validated['perpetrator_name'] ?? null,
                'relationship_to_victim' => $validated['relationship_to_victim'] ?? null,
                'case_details' => $validated['case_details'],
                'status' => $validated['status'],
                'assigned_to' => $validated['assigned_to'] ?? null,
                
                // Victim Information
                'victim_name' => $validated['victim_name'],
                'victim_age' => $validated['victim_age'],
                'victim_gender' => $validated['victim_gender'],
                'victim_contact' => $validated['victim_contact'],
                'victim_address' => $validated['victim_address'],
                
                // Abuser Information
                'abuser_name' => $validated['abuser_name'],
                'abuser_age' => $validated['abuser_age'] ?? null,
                'abuse_relationship' => $validated['abuse_relationship'],
                'incident_location' => $validated['incident_location'],
                'incident_details' => $validated['incident_details'],
                
                // Witness Information
                'witness_name' => $validated['witness_name'] ?? null,
                'witness_contact' => $validated['witness_contact'] ?? null,
                
                // System fields
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ];

            // Create the case
            $case = CaseModel::create($caseData);

            // Manually log the case creation
            activity('case')
                ->causedBy(auth()->user())
                ->performedOn($case)
                ->withProperties(['case_number' => $case->case_number])
                ->log('Case created: ' . $case->case_number);

            return redirect()->route('admin-barangay-cases')
                ->with('success', 'Case created successfully!');

        } catch (\Exception $e) {
            // If there's an error, delete any uploaded files
            if (!empty($uploads)) {
                foreach ($uploads as $filePath) {
                    if (Storage::disk('public')->exists($filePath)) {
                        Storage::disk('public')->delete($filePath);
                    }
                }
            }
            
            return back()->withInput()
                ->with('error', 'Error creating case: ' . $e->getMessage());
        }
    }
    
    /**
     * Show dedicated page for barangay cases
     * 
     * @param int $barangay The barangay ID
     * @return \Illuminate\View\View
     */
    public function showBarangayCases($barangay)
    {
        try {
            // Get the barangay data
            $barangayData = \App\Models\Barangay::find($barangay);
            if (!$barangayData) {
                abort(404, 'Barangay not found');
            }
            
            // Get cases for the specific barangay
            $cases = CaseModel::where('case_designation', $barangay)
                ->select([
                    'id',
                    'case_number',
                    'date_reported',
                    'victim_name',
                    'abuse_type',
                    'status',
                    'created_at',
                    'updated_at'
                ])
                ->orderBy('date_reported', 'desc')
                ->paginate(15);
            
            return view('admin.admin_barangay_cases_view', [
                'barangay' => $barangayData,
                'cases' => $cases
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error showing barangay cases: ' . $e->getMessage());
            abort(500, 'Error loading barangay cases');
        }
    }
    
    /**
     * Print all barangay cases
     * 
     * @return \Illuminate\View\View
     */
    public function printAllBarangayCases()
    {
        try {
            // Get all barangays with case counts using new status system
            $barangays = \App\Models\Barangay::withCount([
                'cases as total_cases',
                'cases as case_reported' => function($query) {
                    $query->where('status', 'Case Reported');
                },
                'cases as case_referred' => function($query) {
                    $query->where('status', 'Case Referred');
                },
                'cases as case_filed' => function($query) {
                    $query->where('status', 'Case Filed');
                }
            ])->get();
            
            // Filter to only include barangays that have cases and format data
            $barangayData = $barangays->filter(function($barangay) {
                return $barangay->total_cases > 0;
            })->map(function($barangay) {
                return [
                    'barangay' => $barangay,
                    'total_cases' => $barangay->total_cases,
                    'case_reported' => $barangay->case_reported,
                    'case_referred' => $barangay->case_referred,
                    'case_filed' => $barangay->case_filed
                ];
            });
            
            // Calculate grand totals
            $grandTotals = [
                'total_cases' => $barangayData->sum('total_cases'),
                'case_reported' => $barangayData->sum('case_reported'),
                'case_referred' => $barangayData->sum('case_referred'),
                'case_filed' => $barangayData->sum('case_filed')
            ];
            
            return view('admin.admin_barangay_cases_print', [
                'barangayData' => $barangayData,
                'grandTotals' => $grandTotals,
                'printDate' => now()->format('F d, Y')
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error printing barangay cases: ' . $e->getMessage());
            abort(500, 'Error loading cases for printing');
        }
    }
    
    /**
     * Print cases for a specific barangay
     * 
     * @param int $barangay The barangay ID
     * @return \Illuminate\View\View
     */
    public function printBarangayCases($barangay)
    {
        try {
            // Get the barangay data
            $barangayData = \App\Models\Barangay::find($barangay);
            if (!$barangayData) {
                abort(404, 'Barangay not found');
            }
            
            // Get cases for the specific barangay
            $cases = CaseModel::where('case_designation', $barangay)
                ->select([
                    'id',
                    'case_number',
                    'date_reported',
                    'victim_name',
                    'abuse_type',
                    'status',
                    'created_at',
                    'updated_at'
                ])
                ->orderBy('date_reported', 'desc')
                ->get();
            
            // Calculate statistics using new status system
            $totalCases = $cases->count();
            $caseReported = $cases->where('status', 'Case Reported')->count();
            $caseReferred = $cases->where('status', 'Case Referred')->count();
            $caseFiled = $cases->where('status', 'Case Filed')->count();
            
            return view('admin.admin_barangay_cases_print_individual', [
                'barangay' => $barangayData,
                'cases' => $cases,
                'totalCases' => $totalCases,
                'caseReported' => $caseReported,
                'caseReferred' => $caseReferred,
                'caseFiled' => $caseFiled,
                'printDate' => now()->format('F d, Y')
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error printing barangay cases: ' . $e->getMessage());
            abort(500, 'Error loading barangay cases for printing');
        }
    }
    
    /**
     * Print individual case report (desk officer format)
     * 
     * @param int $case The case ID
     * @return \Illuminate\View\View
     */
    public function printCaseReport($case)
    {
        try {
            // Get the case data
            $caseData = CaseModel::find($case);
            if (!$caseData) {
                abort(404, 'Case not found');
            }
            
            // Get barangay name
            $barangay = \App\Models\Barangay::find($caseData->case_designation);
            $barangayName = $barangay ? $barangay->name : 'Unknown';
            
            return view('admin.admin_case_print', [
                'case' => $caseData,
                'barangayName' => $barangayName,
                'printDate' => now()->format('F d, Y')
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error printing case report: ' . $e->getMessage());
            abort(500, 'Error loading case for printing');
        }
    }
    
    /**
     * Get cases data for a specific barangay or all barangays
     * 
     * @param string|null $barangay The barangay name (optional)
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBarangayCases($barangay = null)
    {
        try {
            if ($barangay) {
                \Log::info('Fetching cases for barangay ID: ' . $barangay);
                
                // First, verify the barangay exists and get its name
                $barangayData = \App\Models\Barangay::find($barangay);
                if (!$barangayData) {
                    \Log::error('Barangay not found with ID: ' . $barangay);
                    return response()->json([
                        'success' => false,
                        'error' => 'Barangay not found',
                        'barangay_id' => $barangay
                    ], 404);
                }
                
                // Get cases for the specific barangay with filters
                $casesQuery = CaseModel::where('case_designation', $barangay);
                
                // Apply status filter if provided
                if (request()->has('status') && !empty(request('status'))) {
                    $status = request('status');
                    if ($status === 'Active') {
                        $casesQuery->where('status', '!=', 'Resolved')
                                 ->where('status', '!=', 'Closed');
                    } else {
                        $casesQuery->where('status', $status);
                    }
                }
                
                // Apply date range filter if provided
                if (request()->has('date_from') && !empty(request('date_from'))) {
                    $casesQuery->whereDate('date_reported', '>=', request('date_from'));
                }
                
                if (request()->has('date_to') && !empty(request('date_to'))) {
                    $casesQuery->whereDate('date_reported', '<=', request('date_to'));
                }
                
                $cases = $casesQuery->select([
                        'id',
                        'case_number',
                        'date_reported',
                        'victim_name',
                        'abuse_type',
                        'status',
                        'created_at',
                        'updated_at'
                    ])
                    ->orderBy('date_reported', 'desc')
                    ->get()
                    ->map(function($case) {
                        return [
                            'id' => $case->id,
                            'case_number' => $case->case_number,
                            'date_reported' => $case->date_reported,
                            'victim_name' => $case->victim_name,
                            'abuse_type' => $case->abuse_type,
                            'status' => $case->status,
                            'created_at' => $case->created_at,
                            'updated_at' => $case->updated_at
                        ];
                    });
                
                \Log::info('Found ' . $cases->count() . ' cases for barangay ID: ' . $barangay);
                
                return response()->json([
                    'success' => true,
                    'barangay_id' => $barangay,
                    'barangay_name' => $barangayData->name,
                    'cases' => $cases
                ]);
            } else {
                // If no specific barangay, return counts for all barangays with filters
                $query = \App\Models\Barangay::query();
                
                // Apply filters if provided
                $hasFilters = false;
                
                // Apply status filter if provided
                if (request()->has('status') && !empty(request('status'))) {
                    $status = request('status');
                    $query->withCount([
                        'cases as total_cases' => function($q) use ($status) {
                            if ($status === 'Active') {
                                $q->where('status', '!=', 'Resolved')
                                  ->where('status', '!=', 'Closed');
                            } else {
                                $q->where('status', $status);
                            }
                            
                            // Apply date range if provided
                            if (request()->has('date_from') && !empty(request('date_from'))) {
                                $q->whereDate('date_reported', '>=', request('date_from'));
                            }
                            
                            if (request()->has('date_to') && !empty(request('date_to'))) {
                                $q->whereDate('date_reported', '<=', request('date_to'));
                            }
                        },
                        'cases as case_reported' => function($q) {
                            $q->where('status', 'Case Reported');
                              
                            if (request()->has('date_from') && !empty(request('date_from'))) {
                                $q->whereDate('date_reported', '>=', request('date_from'));
                            }
                            
                            if (request()->has('date_to') && !empty(request('date_to'))) {
                                $q->whereDate('date_reported', '<=', request('date_to'));
                            }
                        },
                        'cases as case_referred' => function($q) {
                            $q->where('status', 'Case Referred');
                              
                            if (request()->has('date_from') && !empty(request('date_from'))) {
                                $q->whereDate('date_reported', '>=', request('date_from'));
                            }
                            
                            if (request()->has('date_to') && !empty(request('date_to'))) {
                                $q->whereDate('date_reported', '<=', request('date_to'));
                            }
                        },
                        'cases as case_filed' => function($q) {
                            $q->where('status', 'Case Filed');
                            
                            if (request()->has('date_from') && !empty(request('date_from'))) {
                                $q->whereDate('date_reported', '>=', request('date_from'));
                            }
                            
                            if (request()->has('date_to') && !empty(request('date_to'))) {
                                $q->whereDate('date_reported', '<=', request('date_to'));
                            }
                        }
                    ]);
                    
                    $hasFilters = true;
                } else {
                    // No status filter, but still need to apply date range if provided
                    if (request()->has('date_from') || request()->has('date_to')) {
                        $query->withCount([
                            'cases as total_cases' => function($q) {
                                if (request()->has('date_from') && !empty(request('date_from'))) {
                                    $q->whereDate('date_reported', '>=', request('date_from'));
                                }
                                
                                if (request()->has('date_to') && !empty(request('date_to'))) {
                                    $q->whereDate('date_reported', '<=', request('date_to'));
                                }
                            },
                            'cases as case_reported' => function($q) {
                                $q->where('status', 'Case Reported');
                                  
                                if (request()->has('date_from') && !empty(request('date_from'))) {
                                    $q->whereDate('date_reported', '>=', request('date_from'));
                                }
                                
                                if (request()->has('date_to') && !empty(request('date_to'))) {
                                    $q->whereDate('date_reported', '<=', request('date_to'));
                                }
                            },
                            'cases as case_referred' => function($q) {
                                $q->where('status', 'Case Referred');
                                  
                                if (request()->has('date_from') && !empty(request('date_from'))) {
                                    $q->whereDate('date_reported', '>=', request('date_from'));
                                }
                                
                                if (request()->has('date_to') && !empty(request('date_to'))) {
                                    $q->whereDate('date_reported', '<=', request('date_to'));
                                }
                            },
                            'cases as case_filed' => function($q) {
                                $q->where('status', 'Case Filed');
                                
                                if (request()->has('date_from') && !empty(request('date_from'))) {
                                    $q->whereDate('date_reported', '>=', request('date_from'));
                                }
                                
                                if (request()->has('date_to') && !empty(request('date_to'))) {
                                    $q->whereDate('date_reported', '<=', request('date_to'));
                                }
                            }
                        ]);
                        
                        $hasFilters = true;
                    }
                }
                
                // If no filters applied, use the default query
                if (!$hasFilters) {
                    $query->withCount([
                        'cases as total_cases',
                        'cases as case_reported' => function($query) {
                            $query->where('status', 'Case Reported');
                        },
                        'cases as case_referred' => function($query) {
                            $query->where('status', 'Case Referred');
                        },
                        'cases as case_filed' => function($query) {
                            $query->where('status', 'Case Filed');
                        }
                    ]);
                }
                
                $barangays = $query->get();
                
                $result = $barangays->map(function($barangay) {
                    return [
                        'id' => $barangay->id,
                        'name' => $barangay->name,
                        'code' => $barangay->code,
                        'total_cases' => $barangay->total_cases ?? 0,
                        'case_reported' => $barangay->case_reported ?? 0,
                        'case_referred' => $barangay->case_referred ?? 0,
                        'case_filed' => $barangay->case_filed ?? 0,
                        // Keep legacy fields for backward compatibility
                        'active_cases' => ($barangay->case_reported ?? 0) + ($barangay->case_referred ?? 0),
                        'resolved_cases' => $barangay->case_filed ?? 0
                    ];
                });
                
                return response()->json($result);
            }
        } catch (\Exception $e) {
            \Log::error('Error fetching barangay cases: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to fetch barangay cases',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('status', 'You have been logged out.');
    }
}
