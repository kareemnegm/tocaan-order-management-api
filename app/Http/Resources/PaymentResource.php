<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'payment_id' => $this->payment_id,
            'order_id' => $this->order_id,
            'payment_gateway_id' => $this->payment_gateway_id,
            'status' => $this->status->value,
            'payment_method' => $this->payment_method,
            'amount' => (float) $this->amount,
            'metadata' => $this->metadata,
            'order' => $this->whenLoaded('order', fn () => new OrderResource($this->order)),
            'payment_gateway' => $this->whenLoaded('paymentGateway', fn () => new PaymentGatewayResource($this->paymentGateway)),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
