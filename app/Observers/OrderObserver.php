<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     *
     * @param Order $order
     * @return void
     */
    public function created(Order $order): void
    {
        Log::info('Order created', [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'total_amount' => $order->total_amount,
        ]);
    }

    /**
     * Handle the Order "updated" event.
     *
     * @param Order $order
     * @return void
     */
    public function updated(Order $order): void
    {
        Log::info('Order updated', [
            'order_id' => $order->id,
            'status' => $order->status->value,
        ]);
    }

    /**
     * Handle the Order "deleting" event.
     *
     * @param Order $order
     * @return void
     */
    public function deleting(Order $order): void
    {
        // Log order deletion
        Log::warning('Order being deleted', [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'total_amount' => $order->total_amount,
            'status' => $order->status->value,
            'has_payments' => $order->hasPayments(),
        ]);

        // Additional cleanup or notifications can be added here
        // For example:
        // - Send notification to admin
        // - Archive order data
        // - Update related records
    }

    /**
     * Handle the Order "deleted" event.
     *
     * @param Order $order
     * @return void
     */
    public function deleted(Order $order): void
    {
        Log::info('Order deleted', [
            'order_id' => $order->id,
        ]);
    }
}
