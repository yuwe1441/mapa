<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportRecipient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReferralInfoController extends Controller
{
    public function index()
    {
        $recipients = ReportRecipient::orderBy('created_at', 'desc')->get();
        return view('admin.admin_referral_info', compact('recipients'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:report_recipients,email',
            'role' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $recipient = ReportRecipient::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'active' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Referral recipient added successfully',
            'recipient' => $recipient
        ]);
    }

    public function update(Request $request, $id)
    {
        $recipient = ReportRecipient::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:report_recipients,email,' . $id,
            'role' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $recipient->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Referral recipient updated successfully',
            'recipient' => $recipient
        ]);
    }

    public function destroy($id)
    {
        $recipient = ReportRecipient::findOrFail($id);
        $recipient->delete();

        return response()->json([
            'success' => true,
            'message' => 'Referral recipient deleted successfully'
        ]);
    }

    public function toggleStatus($id)
    {
        $recipient = ReportRecipient::findOrFail($id);
        $recipient->update(['active' => !$recipient->active]);

        return response()->json([
            'success' => true,
            'message' => 'Recipient status updated successfully',
            'recipient' => $recipient
        ]);
    }
}
