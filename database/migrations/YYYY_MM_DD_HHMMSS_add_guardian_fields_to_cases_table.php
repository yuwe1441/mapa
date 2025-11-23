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
        Schema::table('cases', function (Blueprint $table) {
            $table->string('guardian')->nullable()->after('victim_address');
            $table->string('guardian_contact')->nullable()->after('guardian');
            $table->text('guardian_address')->nullable()->after('guardian_contact');
            $table->string('relationship_to_victim')->nullable()->after('guardian_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->dropColumn(['guardian', 'guardian_contact', 'guardian_address', 'relationship_to_victim']);
        });
    }
};
