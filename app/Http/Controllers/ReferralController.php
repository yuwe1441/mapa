<?php

namespace App\Http\Controllers;

use App\Models\CaseReferral as Referral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class ReferralController extends Controller
{
    

    public function index()
    {
        $referrals = Referral::with(['referredBy'])->orderBy('date_of_referral', 'desc')->get();
        return view('desk-officer.referrals.index', compact('referrals'));
    }

    public function details($id)
    {
        $referral = Referral::with(['referredBy'])->findOrFail($id);
        return view('desk-officer.partials.referral-details', compact('referral'));
    }

    public function print($id)
    {
        $referral = Referral::with(['referredBy'])->findOrFail($id);
        return view('desk-officer.referrals.print', compact('referral'));
    }

    public function printAll()
    {
        $referrals = Referral::with(['referredBy'])->orderBy('date_of_referral', 'desc')->get();
        
        $pdf = Pdf::loadView('desk-officer.referrals.print-all', compact('referrals'))
            ->setPaper('a4', 'landscape');
        
        return $pdf->download('referral-registry-' . date('Y-m-d') . '.pdf');
    }

    public function update(Request $request, $id)
    {
        try {
            Log::info('Referral update request received', [
                'id' => $id,
                'data' => $request->all()
            ]);
            
            $referral = Referral::findOrFail($id);
            
            $referral->client_name = $request->input('client_name');
            $referral->client_age = $request->input('client_age');
            $referral->client_sex = $request->input('client_sex');
            $referral->specific_services_requested = $request->input('specific_services_requested');
            $referral->recipient_name = $request->input('recipient_name');
            $referral->referred_by_name = $request->input('referred_by_name');
            $referral->date_of_referral = $request->input('date_of_referral');
            $referral->feedback_received_at = $request->input('received_at');
            $referral->feedback = $request->input('action_taken');
            $referral->additional_notes = $request->input('remarks');
            $referral->status = $request->input('status');
            
            $saved = $referral->save();
            
            Log::info('Referral save result', [
                'saved' => $saved,
                'referral' => $referral->toArray()
            ]);
            
            // Only return JSON if it's an AJAX request
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true
                ]);
            }
            
            // Otherwise redirect
            return redirect()->route('desk-officer.referrals')->with('success', 'Referral updated successfully');
            
        } catch (\Exception $e) {
            Log::error('Referral update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}