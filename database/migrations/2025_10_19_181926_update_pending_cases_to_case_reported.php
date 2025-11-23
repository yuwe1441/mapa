<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update all "Pending" cases to "Case Reported"
        DB::table('cases')->where('status', 'Pending')->update(['status' => 'Case Reported']);
        
        // Also update any "In Progress" cases to "Case Referred" 
        DB::table('cases')->where('status', 'In Progress')->update(['status' => 'Case Referred']);
        
        // Update "Referred" cases to "Case Referred"
        DB::table('cases')->where('status', 'Referred')->update(['status' => 'Case Referred']);
        
        // Update any "Resolved" cases to "Case Filed"
        DB::table('cases')->where('status', 'Resolved')->update(['status' => 'Case Filed']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the changes if needed
        DB::table('cases')->where('status', 'Case Reported')->update(['status' => 'Pending']);
        DB::table('cases')->where('status', 'Case Referred')->update(['status' => 'In Progress']);
        DB::table('cases')->where('status', 'Case Filed')->update(['status' => 'Resolved']);
    }
};
