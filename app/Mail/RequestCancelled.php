<?php
// ==============================================
// File: app/Mail/RequestCancelled.php
// ==============================================
namespace App\Mail;

use App\Models\Request as SupplyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public $supplyRequest;
    public $teacher;

    public function __construct(SupplyRequest $supplyRequest)
    {
        $this->supplyRequest = $supplyRequest;
        $this->teacher = $supplyRequest->teacher;
    }

    public function build()
    {
        return $this->subject('Supply Request Cancelled - Request #' . $this->supplyRequest->id)
                    ->view('emails.request-cancelled');
    }
}