<?php
// ==============================================
// File: app/Mail/RequestDenied.php
// ==============================================
namespace App\Mail;

use App\Models\Request as SupplyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestDenied extends Mailable
{
    use Queueable, SerializesModels;

    public $supplyRequest;
    public $addedToPriority;

    public function __construct(SupplyRequest $supplyRequest, $addedToPriority = false)
    {
        $this->supplyRequest = $supplyRequest;
        $this->addedToPriority = $addedToPriority;
    }

    public function build()
    {
        $subject = $this->addedToPriority
            ? 'Supply Request Added to Priority Queue - Request #' . $this->supplyRequest->id
            : 'Supply Request Denied - Request #' . $this->supplyRequest->id;

        return $this->subject($subject)
                    ->view('emails.request-denied');
    }
}