<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Barangay;
use App\Models\CaseReferral;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // ensure present
use App\Mail\CaseReferralNotification;

/**
 * Class CaseController
 * @package App\Http\Controllers
 */
class CaseController extends Controller
{
    /**
     * Display a listing of cases for the dashboard
     */
    public function index()
    {
        $cases = CaseModel::with('barangay')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Force display in Asia/Manila (PST)
        $cases->getCollection()->transform(function ($case) {
            if ($case->created_at) {
                $case->created_at = $case->created_at->timezone('Asia/Manila');
            }
            if ($case->updated_at) {
                $case->updated_at = $case->updated_at->timezone('Asia/Manila');
            }
            return $case;
        });
            
        return view('admin.admin_dashboard', compact('cases'));
    }

    /**
     * Show the form for creating a new case
     */
    public function create()
    {
        // Debug: Log that we're entering the create method
        \Log::info('Entering CaseController@create');
        
        // Get and log the barangays
        $barangays = Barangay::orderBy('name')->get();
        $caseTypes = \App\Models\CaseType::orderBy('name')->get();
        
        \Log::info('Barangays count: ' . $barangays->count());
        \Log::info('Case types count: ' . $caseTypes->count());
        
        // Debug: Check if view exists
        if (!\View::exists('admin.admin_add_new_case')) {
            \Log::error('View not found: admin.admin_add_new_case');
            abort(500, 'View file not found');
        }
        
        return view('admin.admin_add_new_case', compact('barangays', 'caseTypes'));
    }

    /**
     * Store a newly created case in storage
     */
    public function store(Request $request)
    {
        \Log::info('Form submission received', $request->all());
        
        DB::beginTransaction();

        try {
            // Log available case types
            if (Schema::hasTable('case_types')) {
                $caseTypes = DB::table('case_types')->get();
                \Log::debug('Available case types:', [
                    'count' => $caseTypes->count(),
                    'types' => $caseTypes->toArray()
                ]);
            }
            
            // Log the incoming request data
            \Log::debug('Incoming case creation request', [
                'request_data' => $request->all(),
                'user_id' => auth()->id(),
                'ip' => $request->ip()
            ]);
            // Validate the request data (added abuse_relationship; relationship_to_victim kept nullable)
            $validated = $request->validate([
                'case_designation' => 'required|exists:barangays,id',
                'incident_date' => 'required|date',
                'incident_time' => 'required',
                'date_reported' => 'required|date',
                'abuse_type' => 'required|string|max:255',
                'victim_name' => 'required|string|max:255',
                'victim_age' => 'required|integer|min:1|max:120',
                'victim_gender' => 'required|string|in:Female,Male,LGBTQIA+,Prefer not to say',
                'victim_contact' => 'nullable|string|max:20',
                'victim_address' => 'required|string',
                'guardian' => 'nullable|string|max:255',
                'guardian_contact' => 'nullable|string|max:20',
                'guardian_address' => 'nullable|string',
                'relationship_to_victim' => 'nullable|string|max:255', // guardian relation
                'perpetrator_name' => 'required|string|max:255',
                'abuser_age' => 'nullable|integer|min:1|max:120',
                'abuse_relationship' => 'required|string|max:255', // abuser relation (required)
                'abuse_type' => 'required|string|max:255',
                'incident_location' => 'required|string',
                'incident_details' => 'required|string',
                'witness_name' => 'nullable|string|max:255',
                'witness_contact' => 'nullable|string|max:20',
                'status' => 'required|in:Case Reported,Case Referred,Case Filed',
                // documents validation removed
            ]);

            // Generate case number using the dedicated method
            $caseData = $this->generateCaseNumberData($validated['case_designation']);
            
            if (!$caseData['success']) {
                throw new \Exception('Failed to generate case number: ' . ($caseData['message'] ?? 'Unknown error'));
            }
            
            $caseNumber = $caseData['case_number'];

            // Create the case (include both abuse_relationship and relationship_to_victim)
            $case = CaseModel::create([
                'type' => 'VAWC',
                'case_number' => $caseNumber,
                'case_designation' => $validated['case_designation'],
                'incident_date' => $validated['incident_date'],
                'incident_time' => $validated['incident_time'],
                'date_reported' => $validated['date_reported'],
                'abuse_type' => $validated['abuse_type'],
                'victim_name' => $validated['victim_name'],
                'victim_age' => $validated['victim_age'],
                'victim_gender' => $validated['victim_gender'],
                'victim_contact' => $validated['victim_contact'] ?? null,
                'victim_address' => $validated['victim_address'],
                'abuser_name' => $validated['perpetrator_name'],
                'abuser_age' => $validated['abuser_age'] ?? null,
                // ensure DB does not receive NULL for this column; use empty string if not provided
                'abuse_relationship' => $validated['abuse_relationship'] ?? '',
                // store guardian relationship separately (nullable)
                'relationship_to_victim' => $validated['relationship_to_victim'] ?? null,
                'incident_location' => $validated['incident_location'],
                'incident_details' => $validated['incident_details'],
                'witness_name' => $validated['witness_name'] ?? null,
                'witness_contact' => $validated['witness_contact'] ?? null,
                'status' => $validated['status'],
                'barangay_id' => $validated['case_designation'],
                'assigned_to' => auth()->id() ?? 1,
                'created_by' => auth()->id() ?? 1,
                'case_details' => $validated['incident_details'],
                // Force PST timestamps
                'created_at' => Carbon::now('Asia/Manila'),
                'updated_at' => Carbon::now('Asia/Manila'),
            ]);

            DB::commit();
            
            // Log the successful case creation (removed documents from log)
            \Log::info('Case created successfully', [
                'case_id' => $case->id,
                'case_number' => $case->case_number,
                'user_id' => auth()->id(),
            ]);
            
            // Log the activity (removed documents property)
            activity()
                ->causedBy(auth()->user())
                ->performedOn($case)
                ->withProperties([
                    'case_number' => $case->case_number, 
                    'victim_name' => $case->victim_name,
                ])
                ->log('created case ' . $case->case_number);

            return response()->json([
                'success' => true,
                'message' => 'Case created successfully. Case Number: ' . $case->case_number,
                'redirect' => route('admin-dashboard')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            $errorContext = [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['_token']),
                'user_id' => auth()->id(),
                // removed documents_input / other_documents from context
            ];
            
            \Log::error('Error creating case', $errorContext);
            
            $errorMessage = config('app.debug') 
                ? $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine()
                : 'An error occurred while creating the case. Please try again.';
            
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'debug' => config('app.debug') ? $errorContext : null
            ], 500);
        }
    }

    /**
     * Display the specified case
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show(Request $request, $id)
    {
        $case = CaseModel::with(['barangay', 'caseType', 'createdBy', 'assignedTo'])->findOrFail($id);
        // Normalize to PST for display
        if ($case->created_at) $case->created_at = $case->created_at->timezone('Asia/Manila');
        if ($case->updated_at) $case->updated_at = $case->updated_at->timezone('Asia/Manila');
        
        // FORCE MODAL VIEW FOR NOW - TESTING
        $html = view('admin._case-details-modal', compact('case'))->render();
        return response($html, 200)->header('Content-Type', 'text/html');
    }

    /**
     * Show the form for editing the specified case
     */
    public function edit(Request $request, $id)
    {
        $case = CaseModel::with('barangay')->findOrFail($id);
        if ($case->created_at) $case->created_at = $case->created_at->timezone('Asia/Manila');
        if ($case->updated_at) $case->updated_at = $case->updated_at->timezone('Asia/Manila');
        $barangays = Barangay::orderBy('name')->get();
        $caseTypes = \App\Models\CaseType::orderBy('name')->get();

        // Load active report recipients so the edit modal can populate recipient select
        $recipients = \App\Models\ReportRecipient::active()
            ->select('id','name','email')
            ->orderBy('name')
            ->get();
        
        // If AJAX request (for modal), return only the form content
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            $html = view('admin._edit-form', compact('case', 'barangays', 'caseTypes', 'recipients'))->render();
            return response($html, 200)->header('Content-Type', 'text/html');
        }
        
        return view('admin_edit_case', compact('case', 'barangays', 'caseTypes', 'recipients'));
    }

    /**
     * Update the specified case in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            // Load case early
            $case = \App\Models\CaseModel::findOrFail($id);

            // Prevent editing referred cases (adjust if admins should be allowed)
            if (($case->status ?? '') === 'Case Referred') {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'This case has been referred and cannot be edited.'], 403);
                }
                return redirect()->back()->with('error', 'This case has been referred and cannot be edited.');
            }

            $previousStatus = $case->status ?? null;

            // Validation (align with DeskOfficerController rules)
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

            // Explicit assignments to avoid mass-assignment issues
            $case->victim_name = $validated['victim_name'];
            $case->victim_age = $validated['victim_age'];
            $case->victim_gender = $validated['victim_gender'];
            $case->victim_contact = $validated['victim_contact'] ?? null;
            $case->victim_address = $validated['victim_address'];

            $case->abuser_name = $validated['perpetrator_name'];
            $case->abuser_age = $validated['abuser_age'] ?? null;
            $case->abuse_relationship = $validated['abuse_relationship'] ?? $case->abuse_relationship;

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

            // If status changed to "Case Referred", insert referral record
            if (($case->status ?? '') === 'Case Referred' && $previousStatus !== 'Case Referred') {
                try {
                    $referralNumber = \App\Models\CaseReferral::generateReferralNumber();

                    $user = auth()->user();
                    $referredByName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: 'Unknown';
                    $referredByDesignation = $user->position ?? 'Admin';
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

                    \DB::table('case_referrals')->insert([
                        'referral_number' => $referralNumber,
                        'case_id' => $case->id,
                        'referred_by_user_id' => $user->id ?? null,
                        'referred_by_name' => $referredByName,
                        'referred_by_designation' => $referredByDesignation,
                        'referred_by_address' => $referredByAddress,
                        'referred_by_contact' => $referredByContact,
                        'referred_by_email' => $referredByEmail,
                        'recipient_name' => $recipientName,
                        'recipient_email' => $recipientEmail,
                        'recipient_contact' => $recipientContact,
                        'recipient_address' => $recipientAddress,
                        'client_name' => $clientName,
                        'client_age' => $clientAge,
                        'client_sex' => $clientSex,
                        'client_address' => $clientAddress,
                        'client_contact' => $clientContact,
                        'date_of_referral' => Carbon::now()->toDateString(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);

                    \Log::info('Admin inserted case_referrals record', ['case_id' => $case->id, 'referral_number' => $referralNumber]);
                } catch (\Exception $e) {
                    \Log::error('Admin failed to insert into case_referrals: ' . $e->getMessage(), [
                        'case_id' => $case->id,
                        'referral_number' => $referralNumber ?? null,
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Case updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            \Log::error('Admin CaseController@update error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->back()->withInput()->with('error', 'Failed to update case: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified case from storage (soft delete)
     */
    public function destroy($id)
    {
        try {
            $case = CaseModel::findOrFail($id);
            $case->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Case moved to trash successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting case: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate a case number for the specified barangay (internal use)
     * 
     * @param int $barangayId The ID of the barangay
     * @return array
     */
    protected function generateCaseNumberData($barangayId)
    {
        try {
            \Log::info('Generating case number for barangay ID: ' . $barangayId);
            
            // Get the barangay
            $barangay = Barangay::find($barangayId);
            \Log::info('Barangay found: ' . ($barangay ? 'Yes' : 'No'));
            
            if (!$barangay) {
                throw new \Exception('Barangay not found with ID: ' . $barangayId);
            }
            
            // Get the latest case number for this barangay
            $latestCase = CaseModel::where('case_number', 'LIKE', $barangay->code . '-%')
                ->orderBy('created_at', 'desc')
                ->first();
                
            $sequenceNumber = 1;
            
            if ($latestCase) {
                // Extract the sequence number from the latest case number
                $parts = explode('-', $latestCase->case_number);
                if (count($parts) >= 3) {
                    $lastSequence = (int)end($parts);
                    $sequenceNumber = $lastSequence + 1;
                }
            }
            
            // Format the date as ddmmyyyy
            $date = now()->format('mdy');
            
            // Generate the case number in format: {BARANGAY_CODE}-{DATE}-{SEQUENCE}
            $caseNumber = $barangay->code . '-' . $date . '-' . str_pad($sequenceNumber, 3, '0', STR_PAD_LEFT);
            \Log::info('Generated case number: ' . $caseNumber);
            
            return [
                'success' => true,
                'case_number' => $caseNumber,
                'case_count' => $sequenceNumber
            ];
            
        } catch (\Exception $e) {
            $errorMsg = 'Error generating case number: ' . $e->getMessage() . ' in ' . $e->getFile() . ' on line ' . $e->getLine();
            \Log::error($errorMsg);
            \Log::error($e->getTraceAsString());
            
            return [
                'success' => false,
                'message' => $errorMsg
            ];
        }
    }
    
    /**
     * API endpoint to generate a case number for the specified barangay
     * 
     * @param int $barangayId The ID of the barangay
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateCaseNumber($barangayId)
    {
        $result = $this->generateCaseNumberData($barangayId);
        return response()->json($result, $result['success'] ? 200 : 500);
    }

    /**
     * Generate and stream the case report PDF for admin (inline) using the desk officer layout.
     */
    public function print(Request $request, $id)
    {
        $case = CaseModel::with(['barangay','assignedTo','createdBy'])->findOrFail($id);

        // Render desk-officer print view (same layout/format used by desk officers)
        $rawHtml = view('desk-officer.case-print', ['case' => $case])->render();

        // Remove action buttons before generating PDF for a clean output
        $rawHtml = preg_replace('/<div[^>]*class="[^"]*action-buttons[^"]*"[^>]*>.*?<\/div>/is', '', $rawHtml);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            try {
                $pdf = Pdf::loadHTML($rawHtml)->setPaper('a4', 'portrait');
                $filename = 'Case-' . ($case->case_number ?? $case->id) . '.pdf';
                return $pdf->stream($filename); // inline display (in-browser PDF)
            } catch (\Throwable $e) {
                \Log::error('Admin PDF generation failed', ['case_id' => $case->id, 'error' => $e->getMessage()]);
                // fall through to HTML view
            }
        }

        // Fallback: show the desk-officer print-friendly HTML
        return view('desk-officer.case-print', compact('case'));
    }

    /**
     * Refer case to selected recipients via email with PDF attachment.
     */
    public function referCase(Request $request, $id)
    {
        $request->validate([
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'email'
        ]);

        $case = CaseModel::with(['barangay'])->findOrFail($id);
        $recipients = $request->input('recipients');

        // Resolve barangay name
        $barangayName = 'N/A';
        if ($case->barangay && is_object($case->barangay) && isset($case->barangay->name)) {
            $barangayName = $case->barangay->name;
        } elseif (!empty($case->case_designation)) {
            $raw = trim((string)$case->case_designation);
            if (ctype_digit($raw)) {
                $b = \App\Models\Barangay::select('id','name')->find((int)$raw);
                if ($b && $b->name !== '') $barangayName = $b->name;
            } else {
                $barangayName = $raw;
            }
        }

        try {
            $createdAtPst = $case->created_at?->timezone('Asia/Manila');

            // Generate PDF from the same Blade used by print (desk-officer)
            $pdfBytes = Pdf::loadView('desk-officer.case-print', ['case' => $case])
                           ->setPaper('a4', 'portrait')
                           ->output();

            $pdfFilename = 'Case-' . ($case->case_number ?? 'report') . '.pdf';

            // Send email to each recipient
            foreach ($recipients as $email) {
                Mail::send([], [], function ($message) use ($email, $case, $createdAtPst, $barangayName, $pdfBytes, $pdfFilename) {
                    $body = "You have been referred to a case.\n\n"
                        . "Case Number: {$case->case_number}\n"
                        . "Status: {$case->status}\n"
                        . "Date Filed: " . ($createdAtPst?->format('F j, Y g:i A') ?? 'N/A') . "\n"
                        . "Type of Abuse: {$case->abuse_type}\n"
                        . "Barangay: {$barangayName}\n\n"
                        . "A PDF copy is attached for your review.\n\n"
                        . "This is an automated message. Do not reply.";

                    $htmlBody = nl2br(e($body));

                    $message->to($email)
                        ->subject('Case Referral: ' . $case->case_number)
                        ->html($htmlBody)
                        ->text($body);

                    if ($pdfBytes) {
                        $message->attachData($pdfBytes, $pdfFilename, [
                            'mime' => 'application/pdf'
                        ]);
                    }
                });
            }

            // Update case status to 'Case Referred'
            $oldStatus = $case->status;
            $case->status = 'Case Referred';
            $case->updated_at = Carbon::now('Asia/Manila');
            $case->save();

            // Log activity (wrap in try-catch to not fail the whole operation)
            try {
                if (function_exists('activity')) {
                    activity()
                        ->causedBy(auth()->user())
                        ->performedOn($case)
                        ->withProperties([
                            'case_number' => $case->case_number,
                            'recipients' => $recipients,
                            'pdf_attached' => (bool)$pdfBytes,
                            'old_status' => $oldStatus,
                            'new_status' => 'Case Referred',
                        ])
                        ->log('referred case to ' . count($recipients) . ' recipient(s)');
                }
            } catch (\Exception $logError) {
                \Log::warning('Activity logging failed for case referral', [
                    'case_id' => $case->id,
                    'error' => $logError->getMessage()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Case referred successfully to ' . count($recipients) . ' recipient(s). Status updated to Case Referred.'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error referring case', [
                'case_id' => $case->id,
                'recipients' => $recipients,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to refer case. Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Show referral form for a case
     */
    public function showReferralForm($id)
    {
        $case = CaseModel::findOrFail($id);
        
        // Get recipients
        $recipients = \App\Models\ReportRecipient::active()
            ->select('id', 'name', 'email', 'role')
            ->orderBy('name')
            ->get();

        return view('admin.referral-form', compact('case', 'recipients'));
    }

    /**
     * Store case referral
     */
    public function storeReferral(Request $request, $id)
    {
        try {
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

            $case = CaseModel::findOrFail($id);
            $recipient = \App\Models\ReportRecipient::findOrFail($validated['recipient_id']);

            \Log::info('Creating referral', [
                'case_id' => $case->id,
                'recipient_email' => $recipient->email,
                'user_id' => Auth::id()
            ]);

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
                'referred_by_user_id' => Auth::id(),
                'status' => 'Pending',
            ]);

            \Log::info('Referral created successfully', ['referral_id' => $referral->id]);

            // Update case status
            $case->update(['status' => 'Case Referred']);

            // Send email notification
            $emailSent = false;
            $emailError = null;
            
            try {
                \Log::info('Generating PDF for referral email');
                
                // Check if view exists
                if (!\View::exists('admin.referral-print')) {
                    throw new \Exception('View admin.referral-print not found');
                }
                
                $pdf = \Barryvdh\DomPDF\Facade::loadView('admin.referral-print', ['referral' => $referral])
                    ->setPaper('a4', 'portrait')
                    ->output();

                \Log::info('PDF generated successfully', ['size' => strlen($pdf)]);

                // Check if mailable exists
                if (!class_exists('App\Mail\CaseReferralNotification')) {
                    throw new \Exception('Mailable class CaseReferralNotification not found');
                }

                $mail = (new CaseReferralNotification($referral))
                    ->attachData($pdf, 'Referral-' . $referral->referral_number . '.pdf', [
                        'mime' => 'application/pdf',
                    ]);

                \Log::info('Sending email', [
                    'to' => $recipient->email,
                    'referral_number' => $referral->referral_number
                ]);

                \Illuminate\Support\Facades\Mail::to($recipient->email)->send($mail);
                
                $emailSent = true;
                \Log::info('Email sent successfully to ' . $recipient->email);
                
            } catch (\Exception $e) {
                $emailError = $e->getMessage();
                \Log::error('Failed to send referral email', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'recipient_email' => $recipient->email,
                    'referral_number' => $referral->referral_number
                ]);
            }

            $responseMessage = 'Case referral created successfully';
            if (!$emailSent) {
                $responseMessage .= ' (Note: Email notification failed to send - ' . $emailError . ')';
            }

            return response()->json([
                'success' => true,
                'message' => $responseMessage,
                'referral_number' => $referral->referral_number,
                'email_sent' => $emailSent,
                'email_error' => $emailError
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error creating referral: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all referrals (admin view)
     */
    public function referrals(Request $request)
    {
        $query = CaseReferral::with(['case', 'referredBy'])->latest();

        // Apply status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        $referrals = $query->paginate(15);

        // Calculate stats
        $baseQuery = CaseReferral::query();
        $stats = [
            'total' => $baseQuery->count(),
            'pending' => (clone $baseQuery)->where('status', 'Pending')->count(),
            'accepted' => (clone $baseQuery)->where('status', 'Accepted')->count(),
            'completed' => (clone $baseQuery)->where('status', 'Completed')->count(),
        ];

        return view('admin.referrals', compact('referrals', 'stats'));
    }

    /**
     * Show referral details
     */
    public function showReferral($id)
    {
        $referral = CaseReferral::with(['case', 'referredBy'])->findOrFail($id);
        return view('admin.referral-details', compact('referral'));
    }

    /**
     * Print referral
     */
    public function printReferral($id)
    {
        $referral = CaseReferral::with(['case', 'referredBy'])->findOrFail($id);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.referral-print', compact('referral'))
                ->setPaper('a4', 'portrait');
            return $pdf->stream('Referral-' . $referral->referral_number . '.pdf');
        }

        return view('admin.referral-print', compact('referral'));
    }

    /**
     * Print all referrals
     */
    public function printAllReferrals()
    {
        $referrals = CaseReferral::with(['referredBy'])->orderBy('date_of_referral', 'desc')->get();
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.referrals.print-all', compact('referrals'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('referral-registry-' . date('Y-m-d') . '.pdf');
    }
}