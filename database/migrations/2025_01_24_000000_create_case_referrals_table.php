<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('case_referrals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('case_id');
            $table->string('referral_number')->unique(); // Format: REF-YYYYMMDD-XXX
            $table->date('date_of_referral');
            
            // Referring Party Info
            $table->string('referred_by_name');
            $table->string('referred_by_designation');
            $table->string('referred_by_address');
            $table->string('referred_by_contact')->nullable();
            $table->string('referred_by_email')->nullable();
            
            // Recipient Info
            $table->string('recipient_name');
            $table->string('recipient_address');
            $table->string('recipient_contact')->nullable();
            $table->string('recipient_email')->nullable();
            
            // Client/Victim Info (auto-filled from case)
            $table->string('client_name');
            $table->integer('client_age');
            $table->string('client_sex');
            $table->string('client_address');
            $table->string('client_contact')->nullable();
            
            // Family/Guardian Info
            $table->string('family_guardian_name')->nullable();
            $table->string('family_guardian_contact')->nullable();
            $table->text('family_guardian_address')->nullable();
            
            // Referral Details
            $table->text('reason_for_referral');
            $table->text('specific_services_requested');
            $table->text('additional_notes')->nullable();
            
            // Status tracking
            $table->enum('status', ['Pending', 'Accepted', 'Rejected', 'Completed'])->default('Pending');
            $table->text('feedback')->nullable();
            $table->timestamp('feedback_received_at')->nullable();
            
            // Audit fields
            $table->unsignedBigInteger('referred_by_user_id');
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign keys
            $table->foreign('case_id')->references('id')->on('cases')->onDelete('cascade');
            $table->foreign('referred_by_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('case_referrals');
    }
};
