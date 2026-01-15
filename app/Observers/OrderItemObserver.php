<?php

namespace App\Observers;

use App\Models\OrderItem;

class OrderItemObserver
{
    /**
     * Handle the OrderItem "created" event.
     * Recalculate order total when a new item is added.
     */
    public function created(OrderItem $orderItem): void
    {
        if ($orderItem->order) {
            $orderItem->order->calculateTotal();
        }
    }

    /**
     * Handle the OrderItem "updated" event.
     * Recalculate order total when item quantity or price changes.
     */
    public function updated(OrderItem $orderItem): void
    {
        if ($orderItem->order) {
            $orderItem->order->calculateTotal();
        }
    }

    /**
     * Handle the OrderItem "deleted" event.
     * Recalculate order total when an item is removed.
     */
    public function deleted(OrderItem $orderItem): void
    {
        if ($orderItem->order) {
            $orderItem->order->calculateTotal();
        }
    }

    /**
     * Handle the OrderItem "restored" event.
     */
    public function restored(OrderItem $orderItem): void
    {
        if ($orderItem->order) {
            $orderItem->order->calculateTotal();
        }
    }

    /**
     * Handle the OrderItem "force deleted" event.
     */
    public function forceDeleted(OrderItem $orderItem): void
    {
        if ($orderItem->order) {
            $orderItem->order->calculateTotal();
        }
    }
}
