<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            // If column exists and is NOT NULL, make it nullable
            if (Schema::hasColumn('cases', 'victim_email')) {
                $table->string('victim_email')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            // Revert only if column exists (will fail if rows contain NULLs)
            if (Schema::hasColumn('cases', 'victim_email')) {
                $table->string('victim_email')->default('')->change();
            }
        });
    }
};
