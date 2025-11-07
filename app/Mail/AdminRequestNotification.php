<?php
// ==============================================
// File: app/Mail/AdminRequestNotification.php
// ==============================================
namespace App\Mail;

use App\Models\Request as SupplyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminRequestNotification extends Mailable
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
        return $this->subject('New Supply Request - Request #' . $this->supplyRequest->id)
                    ->view('emails.admin-request-notification');
    }
}