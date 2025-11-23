<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Barangay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'username'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'email'), // username must be unique in email column
            ],
            'department' => 'required|string|max:255',
            'position'   => ['required', 'string', Rule::in(['Administrator', 'Desk Officer'])],
            'barangay'   => 'required|string|max:255',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        try {
            // Normalize and resolve barangay to canonical value from barangays table.
            $normalize = function($s) {
                // Replace various non-breaking/odd spaces and collapse whitespace to single space
                $s = (string) $s;
                $s = preg_replace('/[\x{00A0}\x{202F}\p{Zs}]+/u', ' ', $s);
                $s = trim($s);
                return mb_strtolower($s);
            };

            $selectedBarangay = $validated['barangay'] ?? '';
            $normSelected = $normalize($selectedBarangay);

            // Attempt to find an exact normalized match among barangays
            $barangayModel = Barangay::get()->first(function($b) use ($normSelected, $normalize) {
                return $normalize($b->name) === $normSelected;
            });

            // Fallback: try a case-insensitive LIKE search if exact normalized match not found
            if (!$barangayModel) {
                $barangayModel = Barangay::where('name', 'LIKE', '%' . str_replace('%', '\\%', $selectedBarangay) . '%')->first();
            }

            if (!$barangayModel) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected barangay not recognized. Please choose a valid barangay from the list.',
                    'provided' => $selectedBarangay
                ], 422);
            }

            // Use the canonical name stored in barangays table (this satisfies the FK)
            $barangayToStore = $barangayModel->name;

            $user = User::create([
                'first_name'   => $validated['first_name'],
                'last_name'    => $validated['last_name'],
                'email'        => $validated['username'], // store username/email in email column
                'position'     => $validated['position'],
                'department'   => $validated['department'],
                'barangay'     => $barangayToStore,
                'password'     => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'is_active'    => true,
            ]);
            // Log the user creation (Spatie Activity Log)
            activity('user')
                ->causedBy(Auth::user())
                ->performedOn($user)
                ->withProperties([
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'created_at' => now()->toDateTimeString(),
                    'user_id'    => $user->id,
                    'username'   => $user->email,
                    'position'   => $user->position,
                    'department' => $user->department,
                    'barangay'   => $user->barangay,
                ])
                ->log('Created new user account');

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'user'    => $user,
            ], 201);

        } catch (\Exception $e) {
            \Log::error('User creation failed: ' . $e->getMessage(), [
                'exception' => $e,
                'input'     => $request->all(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        try {
            $user = User::withTrashed()->findOrFail($id);

            return response()->json([
                'success' => true,
                'user'    => [
                    'id'            => $user->id,
                    'first_name'    => $user->first_name,
                    'last_name'     => $user->last_name,
                    'email'         => $user->email,
                    'position'      => $user->position,
                    'department'    => $user->department,
                    'barangay'      => $user->barangay,
                    'is_active'     => $user->is_active,
                    'deleted_at'    => $user->deleted_at,
                    'created_at'    => $user->created_at,
                    'updated_at'    => $user->updated_at,
                    'last_login_at' => $user->last_login_at, // <-- added
                ],
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
                'error'   => $e->getMessage(),
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Error fetching user details: ' . $e->getMessage(), [
                'exception' => $e,
                'user_id'   => $id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching user details',
                'error'   => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'username'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id), // username must be unique in email column
            ],
            'position'   => ['nullable', 'string', Rule::in(['Administrator', 'Desk Officer'])],
            'department' => ['nullable', 'string', 'max:255'],
            'barangay'   => ['nullable', 'string', 'max:255'],
            'password'   => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['email'] = $validated['username']; // update email column with username/email

        unset($validated['username']); // remove username key

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'user'    => $user->fresh(),
        ]);
    }

    /**
     * Archive the specified user (soft delete the user).
     */
    public function archive($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === optional(auth()->user())->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot archive your own account.',
            ], 403);
        }

        try {
            $user->delete(); // Soft delete the user

            return response()->json([
                'success' => true,
                'message' => 'User archived successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to archive user: ' . $e->getMessage(), ['user_id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to archive user.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Restore the specified archived user (restore the soft-deleted user).
     */
    public function restore($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id); // Find the soft-deleted user
            $user->restore(); // Restore the user

            return response()->json([
                'success' => true,
                'message' => 'User restored successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to restore user: ' . $e->getMessage(), ['user_id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to restore user.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Permanently delete the specified user (force delete the user).
     */
    public function forceDelete($id)
    {
        try {
            $user = User::onlyTrashed()->findOrFail($id); // Find the soft-deleted user
            $user->forceDelete(); // Permanently delete the user

            return response()->json([
                'success' => true,
                'message' => 'User permanently deleted successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to permanently delete user: ' . $e->getMessage(), ['user_id' => $id]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to permanently delete user.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get active recipients from report_recipients table for case referral.
     */
    public function getRecipients()
    {
        try {
            $recipients = \App\Models\ReportRecipient::active()
                ->select('id', 'name', 'email', 'role')
                ->orderBy('name')
                ->get()
                ->map(function($recipient) {
                    return [
                        'id' => $recipient->id,
                        'name' => $recipient->name,
                        'email' => $recipient->email,
                        'role' => $recipient->role,
                    ];
                });

            return response()->json([
                'success' => true,
                'recipients' => $recipients,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error fetching recipients: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error loading recipients',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }
}
