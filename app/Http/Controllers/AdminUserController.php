<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    // ...existing code...

    public function ajaxTable(Request $request)
    {
        try {
            $query = User::query();

            if ($request->filled('search')) {
                $search = $request->input('search');
                $query->where(function($q) use ($search) {
                    $q->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('email', 'like', "%$search%");
                });
            }

            if ($request->filled('role')) {
                $query->where('position', $request->input('role'));
            }
            if ($request->filled('status')) {
                $query->where('is_active', $request->input('status'));
            }
            if ($request->filled('department')) {
                $query->where('department', $request->input('department'));
            }

            // Only select columns that exist in the users table
            $users = $query->select([
                'id',
                'first_name',
                'last_name',
                'email',
                'position',
                'department',
                'barangay',
                'is_active',
                // 'addtl_info', // Make sure this is NOT present
            ])->paginate(15);

            return view('admin.admin_users_table', compact('users'))->render();
        } catch (\Exception $e) {
            \Log::error('AJAX user table failed: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);
            // Show a simple error for AJAX
            return response()->json([
                'success' => false,
                'message' => 'AJAX user table failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = User::query();
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
            });
        }
        
        $users = $query->where('is_active', 1)
                   ->orderBy('created_at', 'desc')
                   ->paginate(10)
                   ->appends(['search' => $search]);
        
        // Check if this is an AJAX request
        if ($request->ajax() || $request->input('ajax')) {
            return view('admin.admin_users_table', compact('users'));
        }
        
        return view('admin.admin_users_table', compact('users'));
    }

    public function archive($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = false;
        $user->archived_at = now();
        $user->save();

        return response()->json(['success' => true]);
    }
}