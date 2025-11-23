<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Barangay;
use App\Models\CaseType;
use App\Models\User;
use App\Models\CaseReferral;
use App\Models\ReportRecipient; // <--- added
use App\Mail\CaseReferralNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon; // added for Carbon::parse usage in show()
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Crypt; // optional, helper decrypt() also works

class DeskOfficerController extends Controller
{
    public function dashboard()
    {
        try {
            // Enable error reporting for debugging
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
            
            $user = Auth::user();
            if (!$user) {
                throw new \Exception('User not authenticated');
            }
            
            \Log::info('Dashboard accessed by user', [
                'user_id' => $user->id,
                'barangay' => $user->barangay,
                'time' => now()
            ]);
            
            // Get the user's barangay (could be name or ID)
            $barangayIdentifier = $user->barangay;
            
            // Debug logging
            \Log::info('User data:', [
                'user_id' => $user->id,
                'user_barangay' => $barangayIdentifier,
                'barangay_type' => gettype($barangayIdentifier)
            ]);
            
            // Try to find barangay by ID first, then by name
            $barangay = null;
            if ($barangayIdentifier) {
                $barangay = Barangay::where('id', $barangayIdentifier)
                    ->orWhere('name', $barangayIdentifier)
                    ->first();
                
                if (!$barangay) {
                    \Log::warning('Barangay not found', ['identifier' => $barangayIdentifier]);
                }
            }
            
            // Prepare default response data
            $viewData = [
                'stats' => [
                    'totalCases' => 0,
                    'resolvedCases' => 0,
                    'pendingCases' => 0,
                    'todayCases' => 0,
                    'casesReferred' => 0,
                ],
                'caseStatus' => collect(),
                'caseTypes' => collect(),
                'recentCases' => collect(),
                'recentActivities' => [],
                'barangayName' => 'Unknown Barangay',
                'barangayId' => null
            ];
            
            // If we have a valid barangay, get the cases
            if ($barangay) {
                $viewData['barangayName'] = $barangay->name;
                $viewData['barangayId'] = $barangay->id;
                
                // Get cases for this barangay using the ID
                $viewData['stats'] = [
                    'totalCases' => CaseModel::where('case_designation', $barangay->id)->count(),
                    'resolvedCases' => CaseModel::where('case_designation', $barangay->id)
                        ->where('status', 'Resolved')
                        ->count(),
                    'pendingCases' => CaseModel::where('case_designation', $barangay->id)
                        ->where('status', 'Pending')
                        ->count(),
                    'todayCases' => CaseModel::where('case_designation', $barangay->id)
                        ->whereDate('created_at', today())
                        ->count(),
                    // Count both legacy and current referral status labels
                    'casesReferred' => CaseModel::where('case_designation', $barangay->id)
                        ->whereIn('status', ['Case Referred', 'Referred'])
                        ->count(),
                ];
                
                $viewData['caseStatus'] = CaseModel::where('case_designation', $barangay->id)
                    ->select('status', DB::raw('count(*) as count'))
                    ->groupBy('status')
                    ->get();
                
                try {
                    // Get only case types that have cases in this barangay
                    $viewData['caseTypes'] = CaseType::select('id', 'name', 'republic_act')
                        ->whereHas('cases', function($query) use ($barangay) {
                            $query->where('case_designation', $barangay->id);
                        })
                        ->withCount(['cases' => function($query) use ($barangay) {
                            $query->where('case_designation', $barangay->id);
                        }])
                        ->orderBy('name')
                        ->get();
                    
                    \Log::info('Case Types with Cases in Barangay ' . $barangay->name . ':', [
                        'total_case_types' => $viewData['caseTypes']->count(),
                        'case_types' => $viewData['caseTypes']->map(fn($type) => [
                            'id' => $type->id,
                            'name' => $type->name,
                            'cases_count' => $type->cases_count
                        ])
                    ]);
                    
                } catch (\Exception $e) {
                    \Log::error('Error fetching case types: ' . $e->getMessage(), [
                        'trace' => $e->getTraceAsString(),
                        'case_designation' => $barangay->id ?? null
                    ]);
                    $viewData['caseTypes'] = collect();
                }
                
                $viewData['recentCases'] = CaseModel::with('caseType')
                    ->where('case_designation', $barangay->id)
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();
                
                // Generate recent activities from recent cases
                $viewData['recentActivities'] = $viewData['recentCases']->map(function($case) {
                    return [
                        'icon' => 'file-alt',
                        'text' => 'Case #' . $case->case_number . ' was created',
                        'time' => $case->created_at->diffForHumans()
                    ];
                })->toArray();
            }
            
            // Add debug info to the view
            $viewData['debug_info'] = [
                'user' => [
                    'id' => $user->id,
                    'barangay' => $user->barangay,
                    'case_designation' => $barangay->id ?? null
                ],
                'case_types_count' => $viewData['caseTypes']->count()
            ];
            
            return view('desk-officer.officer-dashboard', $viewData);
            
        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            // Return a simple error page with debug info
            return response()->view('errors.500', [
                'message' => 'An error occurred while loading the dashboard.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                throw new \Exception('User not authenticated');
            }

            $barangayName = $user->barangay;
            if (!$barangayName) {
                throw new \Exception('User has no barangay assigned');
            }
            
            // Debug logging
            \Log::info('Desk Officer Cases - Debug Info', [
                'user_id' => $user->id,
                'barangay_name' => $barangayName,
                'request_params' => $request->all()
            ]);
            
            // Find barangay by name (case insensitive)
            $barangay = Barangay::where('name', 'LIKE', $barangayName)->first();
            if (!$barangay) {
                // Try case-insensitive search as fallback
                $barangay = Barangay::whereRaw('LOWER(name) = ?', [strtolower($barangayName)])->first();
                if (!$barangay) {
                    throw new \Exception('Barangay not found with name: ' . $barangayName);
                }
            }
            
            $barangayId = $barangay->id;
            $barangayName = $barangay->name;
            
            // Base query with relationships and barangay filter
            $query = CaseModel::with(['assignedTo', 'createdBy'])
                ->where('case_designation', $barangayId)
                ->select([
                    'id',
                    'case_number',
                    'date_reported',
                    'victim_name',
                    'abuse_type',
                    'status',
                    'type as case_type_id',
                    'assigned_to',
                    'created_by',
                    'created_at',
                    'updated_at'
                ])
                ->latest();
                
            // Apply status filter if provided
            if ($request->has('status') && !empty($request->status)) {
                $query->where('status', $request->status);
            }
            
            // Apply case type filter if provided
            if ($request->has('type') && !empty($request->type)) {
                $query->where('type', $request->type);
            }
            
            // Get paginated results
            $perPage = 15;
            $cases = $query->paginate($perPage);
            
            // Log query results
            \Log::info('Cases Query Results', [
                'case_designation' => $barangayId,
                'total_cases' => $cases->total(),
                'current_page' => $cases->currentPage(),
                'per_page' => $perPage,
                'items_count' => $cases->count(),
                'has_pages' => $cases->hasPages()
            ]);
            
            // Ensure we have a LengthAwarePaginator instance
            if (!($cases instanceof \Illuminate\Pagination\LengthAwarePaginator)) {
                throw new \Exception('Query did not return a paginator instance');
            }
            
            // Get case statistics
            $baseQuery = CaseModel::where('case_designation', $barangayId);
            $totalCases = $baseQuery->count();
            
            $stats = [
                'total_cases'    => $totalCases,
                'case_reported'  => $totalCases > 0 ? (clone $baseQuery)->where('status', 'Case Reported')->count() : 0,
                'case_referred'  => $totalCases > 0 ? (clone $baseQuery)->where('status', 'Case Referred')->count() : 0,
                'case_filed'     => $totalCases > 0 ? (clone $baseQuery)->where('status', 'Case Filed')->count() : 0,
            ];
            
            // Get case types with counts
            $caseTypes = CaseType::select('id', 'name', 'republic_act')
                ->withCount(['cases' => function($query) use ($barangayId) {
                    $query->where('case_designation', $barangayId);
                }])
                ->orderBy('name')
                ->get();
            
            // Get users for assignment dropdown
            $users = User::where('is_active', true)->get();
            
            // Get active filters for the view
            $activeFilters = [
                'status' => $request->get('status'),
                'type' => $request->get('type'),
                // Add allowed status options for filter dropdown
                'statusOptions' => [
                    'Case Reported',
                    'Case Referred',
                    'Case Filed'
                ],
            ];

            return view('desk-officer.officer-cases', [
                'cases' => $cases,
                'stats' => $stats,
                'caseTypes' => $caseTypes,
                'users' => $users,
                'barangayName' => $barangayName,
                'activeFilters' => $activeFilters,
                'totalCases' => $totalCases,
                'perPage' => $perPage,
                'error' => null
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in DeskOfficerController@index: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
                'case_designation' => $barangayId ?? null
            ]);
            
            return view('desk-officer.officer-cases', [
                'cases' => collect(),
                'stats' => [
                    'total_cases' => 0,
                    'pending_cases' => 0,
                    'in_progress_cases' => 0,
                    'resolved_cases' => 0,
                ],
                'caseTypes' => collect(),
                'users' => collect(),
                'barangayName' => 'Error',
                'activeFilters' => [],
                'totalCases' => 0,
                'perPage' => 15,
                'error' => 'Error loading cases: ' . $e->getMessage()
            ]);
        }
    }

    public function create()
    {
        try {
            $caseTypes = \App\Models\CaseType::all();
            $barangays = \App\Models\Barangay::all();
            
            // Get the current user's assigned barangay
            $user = Auth::user();
            $userBarangay = Barangay::where('name', $user->barangay)->first();
            
            if ($caseTypes->isEmpty() || $barangays->isEmpty()) {
                throw new \Exception('Required data not found. Please check database records.');
            }
            
            if (!$userBarangay) {
                throw new \Exception('Your assigned barangay not found. Please contact administrator.');
            }
            
            return view('desk-officer.officers-create', compact('caseTypes', 'barangays', 'userBarangay'));
            
        } catch (\Exception $e) {
            \Log::error('Error in create method: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading the form. Please try again.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'victim_name' => 'required|string|max:255',
            'victim_age' => 'required|integer|min:1|max:120',
            'victim_gender' => 'required|string|in:Female,Male,LGBTQIA+,Prefer not to say',
            'victim_contact' => 'nullable|string|max:20',
            'victim_address' => 'required|string',
            'guardian' => 'nullable|string|max:255',
            'guardian_contact' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string',
            // guardian relation (kept under guardian info)
            'relationship_to_victim' => 'nullable|string|max:255',
            // abuser relation (under abuser info)
            'abuse_relationship' => 'nullable|string|max:255',
            'perpetrator_name' => 'required|string|max:255',
            'abuser_age' => 'nullable|integer|min:1|max:120',
            'abuse_type' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'incident_time' => 'required',
            'date_reported' => 'required|date',
            'incident_location' => 'required|string',
            'incident_details' => 'required|string',
            'witness_name' => 'nullable|string|max:255',
            'witness_contact' => 'nullable|string|max:20',
        ]);

        // Get the current user's assigned barangay
        $user = Auth::user();
        $userBarangay = Barangay::where('name', $user->barangay)->first();
        
        if (!$userBarangay) {
            return redirect()->back()->with('error', 'Your assigned barangay not found. Please contact administrator.');
        }

        // Generate case number for user's barangay
        $caseController = new \App\Http\Controllers\CaseController();
        $caseData = $caseController->generateCaseNumber($userBarangay->id);
        
        if (!$caseData->getData()->success) {
            return redirect()->back()->with('error', 'Failed to generate case number.');
        }
        
        $caseNumber = $caseData->getData()->case_number;

        // Create the case with automatic barangay assignment
        $case = CaseModel::create([
            'type' => 'VAWC',
            'case_number' => $caseNumber,
            'case_designation' => $userBarangay->id,
            'incident_date' => $validated['incident_date'],
            'incident_time' => $validated['incident_time'],
            'date_reported' => $validated['date_reported'],
            'abuse_type' => $validated['abuse_type'],
            'victim_name' => $validated['victim_name'],
            'victim_age' => $validated['victim_age'],
            'victim_gender' => $validated['victim_gender'],
            'victim_contact' => $validated['victim_contact'] ?? null,
            'victim_address' => $validated['victim_address'],
            'guardian' => $validated['guardian'] ?? null,
            'guardian_contact' => $validated['guardian_contact'] ?? null,
            'guardian_address' => $validated['guardian_address'] ?? null,
            // guardian relation stored under relationship_to_victim
            'relationship_to_victim' => $validated['relationship_to_victim'] ?? null,
            'abuser_name' => $validated['perpetrator_name'],
            'abuser_age' => $validated['abuser_age'] ?? null,
            // abuser relation comes from abuser section (abuse_relationship)
            'abuse_relationship' => $validated['abuse_relationship'] ?? null,
            'incident_location' => $validated['incident_location'],
            'incident_details' => $validated['incident_details'],
            'witness_name' => $validated['witness_name'] ?? null,
            'witness_contact' => $validated['witness_contact'] ?? null,
             'status' => 'Case Reported',
             'assigned_to' => Auth::id(),
             'created_by' => Auth::id(),
             'case_details' => $validated['incident_details'],
         ]);

        // Single activity log (no documents)
        activity()
            ->causedBy(Auth::user())
            ->performedOn($case)
            ->withProperties([
                'case_number' => $case->case_number,
                'victim_name' => $case->victim_name,
                'barangay' => $userBarangay->name,
            ])
            ->log('created case '.$case->case_number.' for '.$userBarangay->name.' barangay');

        return redirect()->route('desk-officer.dashboard')
            ->with('success', 'Case created successfully! Case Number: '.$case->case_number.' has been assigned to '.$userBarangay->name.' barangay.');
    }

    public function show(Request $request, $hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            // invalid or tampered hash
            abort(404, 'Case not found.');
        }

        $user = Auth::user();
        if (!$user) abort(403, 'Unauthorized');

        $barangay = Barangay::where('name', $user->barangay)
            ->orWhere('id', $user->barangay)
            ->first();

        if (!$barangay) abort(404, 'Barangay not found for your account.');

        $case = CaseModel::with(['caseType','createdBy','assignedTo','barangay'])
            ->where('id', $id)
            ->where('case_designation', $barangay->id)
            ->first();

        if (!$case) {
            if ($request->ajax() || $request->boolean('modal')) {
                return response()->json(['error' => 'Case not found or not accessible.'], 404);
            }
            abort(404, 'Case not found or not accessible.');
        }

        // If AJAX request (for modal), return only the partial content
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('desk-officer._case-details-modal', compact('case'))->render();
            return response($html, 200)->header('Content-Type', 'text/html');
        }

        // Full page view uses the normal layout (with nav, etc.)
        return view('desk-officer.case-details', compact('case'));
    }

    public function print(Request $request, $hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            abort(404, 'Case not found.');
        }

        $user = Auth::user();
        if (!$user) abort(403, 'Unauthorized');

        $barangay = Barangay::where('name', $user->barangay)
            ->orWhere('id', $user->barangay)
            ->firstOrFail();

        $case = CaseModel::with(['caseType','createdBy','assignedTo','barangay'])
            ->where('id', $id)
            ->where('case_designation', $barangay->id)
            ->firstOrFail();

        // Normalize timestamps for print
        if ($case->created_at) $case->created_at = $case->created_at->timezone('Asia/Manila');
        if ($case->updated_at) $case->updated_at = $case->updated_at->timezone('Asia/Manila');

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('desk-officer.case-print', compact('case'))
                      ->setPaper('a4', 'portrait');

            $filename = 'Case-' . ($case->case_number ?? $case->id) . '.pdf';
            return $pdf->stream($filename);
        }

        return view('desk-officer.case-print', compact('case'));
    }

    public function edit(Request $request, $hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            abort(404, 'Case not found.');
        }

        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->first();
        if (!$barangay) abort(404, 'Barangay not found');

        $case = CaseModel::where('id', $id)
            ->where('case_designation', $barangay->id)
            ->firstOrFail();

        $caseTypes = CaseType::all();
        $barangays = Barangay::all();

        // Load active report recipients here (controller side, not in Blade)
        // select only columns that are known to exist on report_recipients
        $recipients = ReportRecipient::active()
            ->select('id', 'name', 'email', 'role')
            ->orderBy('name')
            ->get();

        // If AJAX request (for modal), return only the form content
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('desk-officer._edit-form', compact('case', 'caseTypes', 'barangays', 'recipients'))->render();
            return response($html, 200)->header('Content-Type', 'text/html');
        }

        return view('desk-officer.officers-edit', compact('case', 'caseTypes', 'barangays', 'recipients'));
    }

    public function update(Request $request, $hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            abort(404, 'Case not found.');
        }

        // Load case early so we can check status before validating/updating
        $case = CaseModel::find($id);
        if (!$case) {
            abort(404, 'Case not found.');
        }
        
        // Prevent editing referred cases
        if (($case->status ?? '') === 'Case Referred') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This case has been referred and cannot be edited.'
                ], 403);
            }
            return redirect()->back()->with('error', 'This case has been referred and cannot be edited.');
        }

        // capture previous status for later comparison
        $previousStatus = $case->status ?? null;
        
        // proceed with validation and update using the loaded $case
        $validated = $request->validate([
            'victim_name' => 'required|string|max:255',
            'victim_age' => 'required|integer|min:1|max:120',
            'victim_gender' => 'required|string|in:Female,Male,LGBTQIA+,Prefer not to say',
            'victim_contact' => 'nullable|string|max:20',
            'victim_address' => 'required|string',
            'guardian' => 'nullable|string|max:255',
            'guardian_contact' => 'nullable|string|max:20',
            'guardian_address' => 'nullable|string',
            'relationship_to_victim' => 'nullable|string|max:255',
            // abuser fields
            'perpetrator_name' => 'required|string|max:255',
            'abuser_age' => 'nullable|integer|min:1|max:120',
            'abuse_relationship' => 'nullable|string|max:255',
             'abuse_type' => 'required|string|max:255',
             'incident_date' => 'required|date',
             'incident_time' => 'required',
             'date_reported' => 'required|date',
             'incident_location' => 'required|string',
             'incident_details' => 'required|string',
             'witness_name' => 'nullable|string|max:255',
             'witness_contact' => 'nullable|string|max:20',
             'status' => 'required|string|in:Pending,Case Referred,Case Filed,Case Reported',
         ]);

         $user = Auth::user();
         $barangay = Barangay::where('name', $user->barangay)->firstOrFail();

         // Explicitly assign properties to avoid mass-assignment blocking and ensure abuser fields persist
         $case->victim_name = $validated['victim_name'];
         $case->victim_age = $validated['victim_age'];
         $case->victim_gender = $validated['victim_gender'];
         $case->victim_contact = $validated['victim_contact'] ?? null;
         $case->victim_address = $validated['victim_address'];
         
         // Abuser fields -> ensure these write to the abuser_name / abuser_age DB columns
         $case->abuser_name = $validated['perpetrator_name'];
         $case->abuser_age = $validated['abuser_age'] ?? null;
         $case->abuse_relationship = $validated['abuse_relationship'] ?? $case->abuse_relationship;
         
         // Guardian relation (if provided)
         if (isset($validated['relationship_to_victim'])) {
             $case->relationship_to_victim = $validated['relationship_to_victim'];
         }
         
         $case->abuse_type = $validated['abuse_type'];
         $case->incident_date = $validated['incident_date'];
         $case->incident_time = $validated['incident_time'];
         $case->date_reported = $validated['date_reported'];
         $case->incident_location = $validated['incident_location'];
         $case->incident_details = $validated['incident_details'];
         $case->witness_name = $validated['witness_name'] ?? null;
         $case->witness_contact = $validated['witness_contact'] ?? null;
         $case->status = $validated['status'];
         
         $case->save();

         // If status just changed to "Case Referred", log into case_referrals table
         if (($case->status ?? '') === 'Case Referred' && $previousStatus !== 'Case Referred') {
            try {
                // generate a unique referral number using the Eloquent model helper
                $referralNumber = \App\Models\CaseReferral::generateReferralNumber();

                // gather referring user information to satisfy NOT NULL DB fields
                $user = Auth::user();
                $referredByName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: 'Unknown';
                $referredByDesignation = $user->position ?? 'Desk Officer';
                $referredByAddress = $user->barangay ? "WCPU Office, {$user->barangay}" : ($user->address ?? 'N/A');
                $referredByContact = $user->phone_number ?? null;
                $referredByEmail = $user->email ?? null;

                // resolve selected recipient (if posted)
                $recipientName = null;
                $recipientEmail = null;
                $recipientContact = null;
                $recipientAddress = null;
                $recipientId = $request->input('recipient_id');
                if ($recipientId) {
                    $recipient = \App\Models\ReportRecipient::find($recipientId);
                    if ($recipient) {
                        $recipientName = $recipient->name;
                        $recipientEmail = $recipient->email ?? null;
                        // use getAttribute to avoid PHP notices if columns don't exist
                        $recipientContact = $recipient->getAttribute('contact') ?? $recipient->getAttribute('phone') ?? null;
                        $recipientAddress = $recipient->getAttribute('address') ?? $recipient->getAttribute('office_address') ?? 'N/A';
                    }
                }

                // prefer client_* from request (frontend may post them), otherwise fall back to case victim_* fields
                $clientName = $request->input('client_name') ?? $case->victim_name ?? null;
                $clientAge = $request->input('client_age') ?? $case->victim_age ?? null;
                $clientSex = $request->input('client_sex') ?? $case->victim_gender ?? null;
                $clientAddress = $request->input('client_address') ?? $case->victim_address ?? null;
                $clientContact = $request->input('client_contact') ?? $case->victim_contact ?? null;
                
                \Log::info('Preparing case_referrals insert - client values', [
                    'case_id' => $case->id,
                    'client_name' => $clientName,
                    'client_age' => $clientAge,
                    'client_sex' => $clientSex,
                    'client_address' => $clientAddress,
                    'client_contact' => $clientContact,
                ]);

                DB::table('case_referrals')->insert([
                    'referral_number' => $referralNumber,
                    'case_id' => $case->id,
                    'referred_by_user_id' => Auth::id(),
                    'referred_by_name' => $referredByName,
                    'referred_by_designation' => $referredByDesignation,
                    'referred_by_address' => $referredByAddress,
                    'referred_by_contact' => $referredByContact,
                    'referred_by_email' => $referredByEmail,
                    // recipient columns (nullable if report_recipient table doesn't provide contact/address)
                    'recipient_name' => $recipientName,
                    'recipient_email' => $recipientEmail,
                    'recipient_contact' => $recipientContact,
                    'recipient_address' => $recipientAddress,
                    // client (victim) fields required by DB schema
                    'client_name' => $clientName,
                    'client_age' => $clientAge,
                    'client_sex' => $clientSex,
                    'client_address' => $clientAddress,
                    'client_contact' => $clientContact,
                    'date_of_referral' => Carbon::now()->toDateString(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                \Log::info('Inserted case_referrals record', ['case_id' => $case->id, 'referral_number' => $referralNumber]);
             } catch (\Exception $e) {
                 \Log::error('Failed to insert into case_referrals: ' . $e->getMessage(), [
                     'case_id' => $case->id,
                     'referral_number' => $referralNumber ?? null,
                 ]);
             }
         }
 
         return redirect()->route('desk-officer.cases.index')->with('success', 'Case updated successfully.');
    }

    public function destroy($hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            abort(404, 'Case not found.');
        }

        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->firstOrFail();

        $case = CaseModel::where('id', $id)
            ->where('case_designation', $barangay->id)
            ->firstOrFail();

        $case->delete();

        return redirect()->route('desk-officer.cases.index')
            ->with('success', 'Case deleted successfully');
    }

    /**
     * Show referral form for a case
     */
    public function showReferralForm($hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            abort(404, 'Case not found.');
        }

        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->first();
        if (!$barangay) abort(404, 'Barangay not found');

        $case = CaseModel::where('id', $id)
            ->where('case_designation', $barangay->id)
            ->firstOrFail();

        // Get recipients - only select columns that exist
        $recipients = \App\Models\ReportRecipient::active()
            ->select('id', 'name', 'email', 'role')
            ->orderBy('name')
            ->get();

        return view('desk-officer.referral-form', compact('case', 'recipients'));
    }

    /**
     * Store case referral
     */
    public function storeReferral(Request $request, $hash)
    {
        try {
            $id = decrypt($hash);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid case identifier'
            ], 400);
        }

        $validated = $request->validate([
            'recipient_id' => 'required|exists:report_recipients,id',
            'date_of_referral' => 'required|date',
            'referred_by_name' => 'required|string|max:255',
            'referred_by_designation' => 'required|string|max:255',
            'referred_by_address' => 'required|string',
            'referred_by_contact' => 'nullable|string|max:50',
            'referred_by_email' => 'nullable|email|max:255',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_contact' => 'nullable|string|max:50',
            'guardian_address' => 'nullable|string',
            'relationship_to_victim' => 'nullable|string|max:255',
            'reason_for_referral' => 'required|string',
            'specific_services_requested' => 'required|string',
            'additional_notes' => 'nullable|string',
        ]);

        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->firstOrFail();

        $case = CaseModel::where('id', $id)
            ->where('case_designation', $barangay->id)
            ->firstOrFail();

        // Get recipient details
        $recipient = \App\Models\ReportRecipient::findOrFail($validated['recipient_id']);

        // Create referral
        $referral = CaseReferral::create([
            'case_id' => $case->id,
            'referral_number' => CaseReferral::generateReferralNumber(),
            'date_of_referral' => $validated['date_of_referral'],
            'referred_by_name' => $validated['referred_by_name'],
            'referred_by_designation' => $validated['referred_by_designation'],
            'referred_by_address' => $validated['referred_by_address'],
            'referred_by_contact' => $validated['referred_by_contact'],
            'referred_by_email' => $validated['referred_by_email'],
            'recipient_name' => $recipient->name,
            'recipient_address' => 'N/A',
            'recipient_contact' => null,
            'recipient_email' => $recipient->email,
            'client_name' => $case->victim_name,
            'client_age' => $case->victim_age,
            'client_sex' => $case->victim_gender,
            'client_address' => $case->victim_address,
            'client_contact' => $case->victim_contact,
            'guardian_name' => $validated['guardian_name'] ?? null,
            'guardian_contact' => $validated['guardian_contact'] ?? null,
            'guardian_address' => $validated['guardian_address'] ?? null,
            'relationship_to_victim' => $validated['relationship_to_victim'] ?? null,
            'reason_for_referral' => $validated['reason_for_referral'],
            'specific_services_requested' => $validated['specific_services_requested'],
            'additional_notes' => $validated['additional_notes'],
            'referred_by_user_id' => $user->id,
            'status' => 'Pending',
        ]);

        // Update case status to Referred
        $case->update(['status' => 'Case Referred']);

        // Send email notification with PDF attachment
        try {
            // Generate PDF from referral-print view
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('desk-officer.referral-print', ['referral' => $referral])
                ->setPaper('a4', 'portrait')
                ->output();

            $mail = (new \App\Mail\CaseReferralNotification($referral))
                ->attachData($pdf, 'Referral-' . $referral->referral_number . '.pdf', [
                    'mime' => 'application/pdf',
                ]);

            // Use recommended syntax
            \Illuminate\Support\Facades\Mail::to($recipient->email)->send($mail);

        } catch (\Exception $e) {
            \Log::error('Failed to send referral email: ' . $e->getMessage(), [
                'referral_number' => $referral->referral_number,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Case referral created successfully',
            'referral_number' => $referral->referral_number,
        ]);
    }

    /**
     * List all referrals
     */
    public function referrals(Request $request)
    {
        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->first();
        
        if (!$barangay) {
            return view('desk-officer.referrals', [
                'referrals' => collect(),
                'barangayName' => 'Error',
                'stats' => ['total' => 0, 'pending' => 0, 'accepted' => 0, 'completed' => 0],
            ]);
        }

        // Get referrals for cases in this barangay
        $query = CaseReferral::with(['case', 'referredBy'])
            ->whereHas('case', function($q) use ($barangay) {
                $q->where('case_designation', $barangay->id);
            })
            ->latest();

        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $referrals = $query->paginate(15);

        // Calculate stats
        $baseQuery = CaseReferral::whereHas('case', function($q) use ($barangay) {
            $q->where('case_designation', $barangay->id);
        });

        $stats = [
            'total' => $baseQuery->count(),
            'pending' => (clone $baseQuery)->where('status', 'Pending')->count(),
            'accepted' => (clone $baseQuery)->where('status', 'Accepted')->count(),
            'completed' => (clone $baseQuery)->where('status', 'Completed')->count(),
        ];

        return view('desk-officer.referrals', compact('referrals', 'stats'))->with('barangayName', $barangay->name);
    }

    /**
     * Show referral details
     */
    public function showReferral($id)
    {
        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->firstOrFail();

        $referral = CaseReferral::with(['case', 'referredBy'])
            ->whereHas('case', function($q) use ($barangay) {
                $q->where('case_designation', $barangay->id);
            })
            ->findOrFail($id);

        return view('desk-officer.referral-details', compact('referral'));
    }

    /**
     * Print referral form (VAW Form 2)
     */
    public function printReferral($id)
    {
        $user = Auth::user();
        $barangay = Barangay::where('name', $user->barangay)->firstOrFail();

        $referral = CaseReferral::with(['case', 'referredBy'])
            ->whereHas('case', function($q) use ($barangay) {
                $q->where('case_designation', $barangay->id);
            })
            ->findOrFail($id);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('desk-officer.referral-print', compact('referral'))
                ->setPaper('a4', 'portrait');

            return $pdf->stream('Referral-' . $referral->referral_number . '.pdf');
        }

        return view('desk-officer.referral-print', compact('referral'));
    }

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

    public static function getAbuseTypeColor($type)
    {
        // Generate a consistent color based on the abuse type
        $colors = [
            'physical' => 'dc3545',
            'emotional' => 'fd7e14',
            'sexual' => 'e83e8c',
            'economic' => '20c997',
            'psychological' => '6f42c1',
            'verbal' => '17a2b8',
            'digital' => '6c757d',
        ];

        $type = strtolower($type);
        foreach ($colors as $key => $color) {
            if (str_contains($type, $key)) {
                return $color;
            }
        }

        // Default color if no match found
        return '6c757d';
    }
}

