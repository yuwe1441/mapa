<?php

namespace App\Mail;

use App\Models\CaseReferral;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CaseReferralNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $referral;

    public function __construct(CaseReferral $referral)
    {
        $this->referral = $referral;
    }

    public function build()
    {
        return $this->subject('New Case Referral - ' . $this->referral->referral_number)
                    ->view('emails.case-referral')
                    ->with([
                        'referral' => $this->referral,
                        'case' => $this->referral->case,
                    ]);
    }
}
