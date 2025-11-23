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
        // Update all "Referred" cases to "Case Referred"
        DB::table('cases')->where('status', 'Referred')->update(['status' => 'Case Referred']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse the change if needed
        DB::table('cases')->where('status', 'Case Referred')->update(['status' => 'Referred']);
    }
};
