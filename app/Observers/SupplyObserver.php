<?php

namespace App\Observers;

use App\Models\Supply;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockAlert;
use Illuminate\Support\Facades\Log;

/**
 * Supply Observer - Automatically monitors stock levels
 * Sends alerts when stock reaches threshold (10 or below)
 * 
 * Register this in App\Providers\AppServiceProvider:
 * 
 * public function boot()
 * {
 *     Supply::observe(SupplyObserver::class);
 * }
 */
class SupplyObserver
{
    /**
     * Handle the Supply "updated" event.
     * Triggered whenever a supply quantity changes
     */
    public function updated(Supply $supply)
    {
        // Check if quantity field was changed
        if ($supply->isDirty('quantity')) {
            $oldQuantity = $supply->getOriginal('quantity');
            $newQuantity = $supply->quantity;

            // Only send alert if:
            // 1. New quantity is 10 or below
            // 2. Quantity decreased (to avoid alerts when restocking)
            if ($newQuantity <= 10 && $newQuantity < $oldQuantity) {
                $this->sendStockAlert($supply);
            }

            // Special case: Alert when crossing the threshold from above
            if ($oldQuantity > 10 && $newQuantity <= 10) {
                $this->sendStockAlert($supply);
            }
        }
    }

    /**
     * Send low stock alert email to admin
     */
    private function sendStockAlert(Supply $supply)
    {
        try {
            // Load category relationship
            $supply->load('category');

            Mail::to('lalahmikay@gmail.com')->send(new LowStockAlert($supply));
            
            Log::info('Stock alert sent via observer', [
                'supply_id' => $supply->id,
                'item_name' => $supply->item_name,
                'quantity' => $supply->quantity,
                'is_out_of_stock' => $supply->quantity <= 0
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send stock alert from observer:', [
                'error' => $e->getMessage(),
                'supply_id' => $supply->id,
                'item_name' => $supply->item_name
            ]);
        }
    }
}