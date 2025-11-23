<?php

use App\Models\Barangay;
use App\Models\CaseModel;
use App\Models\CaseType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/debug/barangay-cases', function() {
    // Get all barangays with their cases
    $barangays = Barangay::with('cases')->get();
    
    // Get all cases with their barangay
    $cases = CaseModel::with('barangay')->get();
    
    // Get raw data from database
    $rawCases = \DB::table('cases')->get();
    $rawBarangays = \DB::table('barangays')->get();
    
    // Debug dashboard data
    Route::get('/debug/dashboard', function() {
        $user = Auth::user() ?? User::first();
        $barangayIdentifier = $user->barangay;
        
        // Get barangay
        $barangay = Barangay::where('id', $barangayIdentifier)
            ->orWhere('name', $barangayIdentifier)
            ->first();
            
        if (!$barangay) {
            return ['error' => 'Barangay not found', 'barangay_identifier' => $barangayIdentifier];
        }
        
        // Get case types with counts
        $caseTypes = CaseType::select('case_types.*')
            ->leftJoin('cases', function($join) use ($barangay) {
                $join->on('cases.abuse_type', '=', 'case_types.republic_act')
                     ->where('cases.case_designation', $barangay->id);
            })
            ->selectRaw('case_types.*, COUNT(cases.id) as cases_count')
            ->groupBy('case_types.id', 'case_types.name', 'case_types.republic_act')
            ->orderBy('case_types.name')
            ->get();
            
        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'barangay' => $user->barangay
            ],
            'barangay' => $barangay,
            'case_types' => $caseTypes,
            'sql' => DB::getQueryLog()
        ];
    });

    return [
        'barangays_with_cases' => $barangays->map(function($barangay) {
            return [
                'id' => $barangay->id,
                'name' => $barangay->name,
                'code' => $barangay->code,
                'cases_count' => $barangay->cases->count(),
                'cases' => $barangay->cases->map(function($case) {
                    return [
                        'id' => $case->id,
                        'case_number' => $case->case_number,
                        'case_designation' => $case->case_designation,
                        'victim_name' => $case->victim_name
                    ];
                })
            ];
        }),
        'cases_with_barangay' => $cases->map(function($case) {
            return [
                'id' => $case->id,
                'case_number' => $case->case_number,
                'case_designation' => $case->case_designation,
                'victim_name' => $case->victim_name,
                'barangay' => $case->barangay ? [
                    'id' => $case->barangay->id,
                    'name' => $case->barangay->name,
                    'code' => $case->barangay->code
                ] : null
            ];
        }),
        'raw_data' => [
            'cases' => $rawCases,
            'barangays' => $rawBarangays
        ]
    ];
});
