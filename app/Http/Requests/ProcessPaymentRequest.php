<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'payment_gateway_id' => ['required', 'integer', 'exists:payment_gateways,id'],
            'payment_method' => ['required', 'string', 'max:50'],
            'payment_id' => ['sometimes', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_id.required' => 'Order ID is required to process payment.',
            'order_id.exists' => 'The specified order does not exist.',
            'payment_gateway_id.required' => 'Payment gateway ID is required.',
            'payment_gateway_id.exists' => 'The specified payment gateway does not exist.',
            'payment_method.required' => 'Payment method is required.',
        ];
    }
}
