<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\CaseReportMailController;
use App\Http\Controllers\Admin\ReferralInfoController;
use App\Http\Controllers\Admin\ChangePassController;
use App\Http\Controllers\DeskOfficerController;
use App\Http\Controllers\ReferralController;

// Debug routes - TODO: Remove in production
require __DIR__.'/debug.php';

Route::domain(env('APP_ROOT_DOMAIN', '127.0.0.1.nip.io'))->group(function () {
        // Client-side Routes
        Route::get('/', function () {
            return view('clientSide.home');
        })->name('home');
    });
Route::domain('admin.' . env('APP_ROOT_DOMAIN', '127.0.0.1.nip.io'))->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/', function () { 
        return redirect()->route('login'); 
    });

// Authentication Routes

Route::post('/login', [LoginController::class, 'login']);

// Public API Routes
Route::prefix('api')->group(function () {
    // Public API endpoints
    Route::get('/barangays', [BarangayController::class, 'dropdown'])->name('api.barangays.dropdown');
    Route::get('/cases/types', [CaseController::class, 'getCaseTypes'])->name('api.cases.types');
    Route::get('/cases/generate-number/{barangayId}', [CaseController::class, 'generateCaseNumber'])->name('api.cases.generate-number');
});

// Logout Route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Common routes for all authenticated users
    Route::get('/admin-dashboard', [AdminController::class, 'dashboard'])->name('admin-dashboard');
    
    // Desk Officer Routes
    Route::middleware(['auth', 'position:Desk Officer'])->prefix('desk-officer')->name('desk-officer.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DeskOfficerController::class, 'dashboard'])->name('dashboard');
        
        // Cases Management
        Route::prefix('cases')->group(function () {
            Route::get('/', [DeskOfficerController::class, 'index'])->name('cases.index');
            Route::get('/create', [DeskOfficerController::class, 'create'])->name('cases.create');
            Route::post('/', [DeskOfficerController::class, 'store'])->name('cases.store');

            // More-specific routes first (use encrypted hash for external links)
            Route::get('/{hash}/edit', [DeskOfficerController::class, 'edit'])->name('cases.edit');
            Route::put('/{hash}', [DeskOfficerController::class, 'update'])->name('cases.update');
            Route::delete('/{hash}', [DeskOfficerController::class, 'destroy'])->name('cases.destroy');

            // Print / PDF (opens inline) - use encrypted hash
            Route::get('/{hash}/print', [DeskOfficerController::class, 'print'])
                ->name('cases.print');

            // Generic view by encrypted hash (placed last to prevent catching other routes)
            Route::get('/{hash}', [DeskOfficerController::class, 'show'])
                ->name('cases.show');
        });

        // Case referral routes
        Route::get('/cases/{hash}/refer', [DeskOfficerController::class, 'showReferralForm'])->name('cases.refer');
        Route::post('/cases/{hash}/refer', [DeskOfficerController::class, 'storeReferral'])->name('cases.refer.store');
        
        // Referral Management Routes
        Route::prefix('referrals')->group(function () {
            Route::get('/', [DeskOfficerController::class, 'referrals'])->name('referrals');
            Route::get('/print-all', [ReferralController::class, 'printAll'])->name('referrals.print-all');
            Route::get('/{id}', [DeskOfficerController::class, 'showReferral'])->name('referrals.show');
            Route::get('/{id}/print', [DeskOfficerController::class, 'printReferral'])->name('referrals.print');
        });

        // Route to serve the referral details for the modal
        Route::get('/referrals/{referral}/details', [\App\Http\Controllers\ReferralController::class, 'details'])->name('desk-officer.referrals.details');

        // AJAX route to update the referral
        Route::put('/referrals/{referral}', [ReferralController::class, 'update'])->name('desk-officer.referrals.update');
    });

    // Routes for both Administrators and Desk Officers
    Route::middleware(['position:Administrator,Desk Officer'])->group(function () {
        Route::post('/notifications/mark-read', function() {
            $timestamp = time();
            session(['notifications_last_viewed' => $timestamp]);
            session()->save(); // Force session save
            
            return response()->json([
                'success' => true,
                'timestamp' => $timestamp
            ]);
        })->name('notifications.mark-read');
        
        Route::get('/admin-barangay-cases', [AdminController::class, 'casesIndexNew'])->name('admin-barangay-cases');
        
        // Case Management
        Route::prefix('admin/cases')->group(function () {
            Route::get('/add', [CaseController::class, 'create'])->name('admin-add-new-case');
            Route::post('/store', [CaseController::class, 'store'])->name('cases.store');
            Route::get('/{id}', [CaseController::class, 'show'])->name('cases.show')->where('id', '[0-9]+');
            Route::get('/{id}/edit', [CaseController::class, 'edit'])->name('cases.edit')->where('id', '[0-9]+');
            Route::put('/{id}', [CaseController::class, 'update'])->name('cases.update')->where('id', '[0-9]+');
            Route::post('/{id}/update', [CaseController::class, 'update'])->name('cases.inline-update')->where('id', '[0-9]+');
            Route::post('/{id}/refer', [CaseController::class, 'referCase'])->name('cases.refer')->where('id', '[0-9]+');
            Route::get('/{id}/refer', [CaseController::class, 'showReferralForm'])->name('cases.refer.form');
            Route::post('/{id}/refer', [CaseController::class, 'storeReferral'])->name('cases.refer.store');
        });
        
        // Referral Management Routes
        Route::prefix('admin/referrals')->group(function () {
            Route::get('/', [CaseController::class, 'referrals'])->name('admin.referrals.index');
            Route::get('/print-all', [CaseController::class, 'printAllReferrals'])->name('admin.referrals.print-all');
            Route::get('/{id}', [CaseController::class, 'showReferral'])->name('admin.referrals.show');
            Route::get('/{id}/print', [CaseController::class, 'printReferral'])->name('admin.referrals.print');
            Route::get('/{id}/details', [CaseController::class, 'showReferral'])->name('admin.referrals.details');
        });

        // API route to get recipients for case referral
        Route::get('/api/recipients', [UserController::class, 'getRecipients'])->name('api.recipients');

        // Barangay Cases API
        Route::get('/api/barangay-cases/{barangay?}', [AdminController::class, 'getBarangayCases'])->name('api.barangay-cases');
        
        // Dedicated Barangay Cases View
        Route::get('/admin-barangay-cases/{barangay}', [AdminController::class, 'showBarangayCases'])->name('admin.barangay-cases.show');
        
        // Print All Barangay Cases
        Route::get('/admin-barangay-cases-print', [AdminController::class, 'printAllBarangayCases'])->name('admin.barangay-cases.print');
        
        // Print Individual Barangay Cases
        Route::get('/admin-barangay-cases/{barangay}/print', [AdminController::class, 'printBarangayCases'])->name('admin.barangay-cases.print-individual');
        
        // Print Individual Case Report
        Route::get('/admin/case/{case}/print', [CaseController::class, 'print'])->name('admin.case.print');

        // Consistent victim copy route (moved & path aligned)
        Route::post('/admin/cases/{id}/send-copy', [CaseController::class, 'sendCopy'])->name('admin.case.sendCopy'); // moved here
    });

    // Administrator-only Routes
    Route::middleware(['position:Administrator'])->group(function () {
        // User Management
        Route::prefix('admin/users')->group(function () {
            Route::get('/', [AdminController::class, 'usersIndex'])->name('admin.users.index');
            Route::get('/create', [AdminController::class, 'create'])->name('admin.users.create');
            Route::get('/{user}/edit', [AdminController::class, 'edit'])->name('admin.users.edit');
            Route::get('/{user}/logs', [AdminController::class, 'userLogs'])->name('admin.users.logs');
            Route::get('/archived', [AdminController::class, 'archivedUsers'])->name('admin.users.archived');
            
            // User API Routes - Nested under admin/users
            Route::prefix('api')->group(function () {
                Route::get('/{user}/details', [UserController::class, 'show'])->name('api.users.details');
                Route::post('/', [UserController::class, 'store'])->name('api.users.store');
                Route::put('/{user}', [UserController::class, 'update'])->name('api.users.update');
                Route::delete('/{user}', [UserController::class, 'archive'])->name('api.users.destroy');
                Route::post('/{user}', [UserController::class, 'forceDelete']); // for method spoofing permanent delete
                Route::delete('/{user}', [UserController::class, 'forceDelete']); // ensure DELETE also works
                Route::post('/{user}/restore', [UserController::class, 'restore'])->name('api.users.restore');
            });

            // Add this route for AJAX archive (soft delete) support
            Route::post('/api/{user}/archive', [UserController::class, 'archive'])->name('api.users.archive');

            // Add this route for direct archive via /admin/users/{user}/archive
            Route::post('/{user}/archive', [UserController::class, 'archive'])->name('admin.users.archive');
            
        });
        
        // Referral Info Management
        Route::prefix('admin/referral-info')->group(function () {
            Route::get('/', [ReferralInfoController::class, 'index'])->name('admin.referral-info.index');
            Route::post('/', [ReferralInfoController::class, 'store'])->name('admin.referral-info.store');
            Route::put('/{id}', [ReferralInfoController::class, 'update'])->name('admin.referral-info.update');
            Route::delete('/{id}', [ReferralInfoController::class, 'destroy'])->name('admin.referral-info.destroy');
            Route::post('/{id}/toggle-status', [ReferralInfoController::class, 'toggleStatus'])->name('admin.referral-info.toggle-status');
        });
    });

    // Route to send case report via email
    Route::post('/admin/cases/{id}/email', [CaseReportMailController::class, 'send'])
        ->name('admin.case.email');
        
    // Route to mark notifications as read
    Route::post('/admin/notifications/mark-read', function() {
        session(['notifications_last_viewed' => time()]);
        return response()->json(['success' => true]);
    })->name('admin.notifications.mark-read');

    // Secure delete (moved inside auth; was outside)
    Route::delete('/admin/cases/{id}', [CaseController::class, 'destroy'])->name('cases.destroy');

    // Change password for admin users (for modal AJAX)
    Route::post('/admin/users/{id}/change-password', [ChangePassController::class, 'changePassword'])->name('admin.users.change-password');
    // Optionally, add a route to check password (for AJAX validation if needed)
    Route::post('/admin/users/{id}/check-password', function(\Illuminate\Http\Request $request, $id) {
        $user = \App\Models\User::find($id);
        $valid = \Illuminate\Support\Facades\Hash::check($request->input('password'), $user->password);
        return response()->json(['valid' => $valid]);
    })->name('admin.users.check-password');
});

// Logout route is already defined above

});
