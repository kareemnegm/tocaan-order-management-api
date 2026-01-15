<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * OrderController constructor.
     *
     * @param OrderService $orderService
     */
    public function __construct(
        private OrderService $orderService
    ) {
    }

    /**
     * Display a listing of orders.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $orders = $this->orderService->listOrders($request->query());

        $orders->getCollection()->transform(function ($order) {
            return new OrderResource($order);
        });

        return $this->responseData($orders);
    }

    /**
     * Store a newly created order.
     *
     * @param CreateOrderRequest $request
     * @return JsonResponse
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $user = auth()->user();
        $order = $this->orderService->createOrder($user, $request->validated());

        return $this->responseData(new OrderResource($order), __('messages.order.created_successfully'), 201);
    }

    /**
     * Display the specified order.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $order = $this->orderService->getOrderOrFail($id);

        return $this->responseData(new OrderResource($order));
    }

    /**
     * Update the specified order.
     *
     * @param UpdateOrderRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateOrderRequest $request, int $id): JsonResponse
    {
        $order = $this->orderService->updateOrder($id, $request->validated());

        return $this->responseData(new OrderResource($order), __('messages.order.updated_successfully'));
    }

    /**
     * Remove the specified order.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $this->orderService->deleteOrder($id);

        return $this->showMessage(__('messages.order.deleted_successfully'));
    }
}
