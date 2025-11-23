<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CaseReferral extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'case_id',
        'referral_number',
        'date_of_referral',
        'referred_by_name',
        'referred_by_designation',
        'referred_by_address',
        'referred_by_contact',
        'referred_by_email',
        'recipient_name',
        'recipient_address',
        'recipient_contact',
        'recipient_email',
        'client_name',
        'client_age',
        'client_sex',
        'client_address',
        'client_contact',
        'family_guardian_name',
        'family_guardian_contact',
        'family_guardian_address',
        'reason_for_referral',
        'specific_services_requested',
        'additional_notes',
        'status',
        'feedback',
        'feedback_received_at',
        'referred_by_user_id',
    ];

    protected $casts = [
        'date_of_referral' => 'date',
        'feedback_received_at' => 'datetime',
    ];

    // Relationships
    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by_user_id');
    }

    // Generate unique referral number
    public static function generateReferralNumber()
    {
        $date = now()->format('Ymd');
        $prefix = "REF-{$date}-";
        
        $lastReferral = self::where('referral_number', 'LIKE', "{$prefix}%")
            ->orderBy('referral_number', 'desc')
            ->first();
        
        if ($lastReferral) {
            $lastNumber = intval(substr($lastReferral->referral_number, -3));
            $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '001';
        }
        
        return $prefix . $newNumber;
    }
}
