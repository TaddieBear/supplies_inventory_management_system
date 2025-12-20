<?php

namespace App\Mail;

use App\Models\Request as SupplyRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TeacherRequestSubmitted extends Mailable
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
        return $this->subject('Supply Request Submitted - Request #' . $this->supplyRequest->id)
                    ->view('emails.teacher-request-submitted');
    }
}