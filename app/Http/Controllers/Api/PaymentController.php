<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * PaymentController constructor.
     *
     * @param PaymentService $paymentService
     */
    public function __construct(
        private PaymentService $paymentService
    ) {
    }

    /**
     * Display a listing of payments.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $payments = $this->paymentService->listPayments($request->query());

        return $this->responseData(PaymentResource::collection($payments));
    }

    /**
     * Process a payment for an order.
     *
     * @param ProcessPaymentRequest $request
     * @return JsonResponse
     */
    public function store(ProcessPaymentRequest $request): JsonResponse
    {
        $payment = $this->paymentService->processPayment($request->validated());

        $statusCode = $payment->isSuccessful() ? 201 : 400;
        $message = $payment->isSuccessful()
            ? __('messages.payment.processed_successfully')
            : __('errors.payment.processing_failed');

        return $this->responseData(new PaymentResource($payment), $message, $statusCode);
    }

    /**
     * Display the specified payment.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $payment = $this->paymentService->getPaymentOrFail($id);

        return $this->responseData(new PaymentResource($payment));
    }

    /**
     * Get payments for a specific order.
     *
     * @param int $orderId
     * @return JsonResponse
     */
    public function getByOrder(int $orderId): JsonResponse
    {
        $payments = $this->paymentService->getPaymentsByOrderId($orderId);

        return $this->responseData(PaymentResource::collection($payments));
    }
}
