<?php
// ==============================================
// File: app/Mail/RequestApproved.php
// ==============================================
namespace App\Mail;

use App\Models\Request as SupplyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $supplyRequest;
    public $hasPartialApproval;

    public function __construct(SupplyRequest $supplyRequest, $hasPartialApproval = false)
    {
        $this->supplyRequest = $supplyRequest;
        $this->hasPartialApproval = $hasPartialApproval;
    }

    public function build()
    {
        $subject = $this->hasPartialApproval 
            ? 'Supply Request Partially Approved - Request #' . $this->supplyRequest->id
            : 'Supply Request Approved - Request #' . $this->supplyRequest->id;

        return $this->subject($subject)
                    ->view('emails.request-approved');
    }
}
