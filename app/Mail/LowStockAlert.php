<?php
// ==============================================
// File: app/Mail/LowStockAlert.php
// ==============================================
namespace App\Mail;

use App\Models\Supply;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LowStockAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $supply;
    public $isOutOfStock;

    public function __construct(Supply $supply)
    {
        $this->supply = $supply;
        $this->isOutOfStock = $supply->quantity <= 0;
    }

    public function build()
    {
        $subject = $this->isOutOfStock
            ? 'URGENT: Out of Stock Alert - ' . $this->supply->item_name
            : 'Low Stock Alert - ' . $this->supply->item_name;

        return $this->subject($subject)
                    ->view('emails.low-stock-alert');
    }
}