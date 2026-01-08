<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\OrderException;
use App\Http\Requests\Order\CreateOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends BaseApiController
{
    public function __construct(
        private OrderService $orderService
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        $status = request()->query('status');
        $perPage = request()->query('per_page', 15);

        $orders = $this->orderService->getOrders($status, (int) $perPage);

        return OrderResource::collection($orders);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load(['user', 'items', 'payments']);

        return $this->resourceResponse(new OrderResource($order));
    }

    public function store(CreateOrderRequest $request): JsonResponse
    {
        try {
            $order = $this->orderService->createOrder($request->validated());

            return $this->resourceResponse(
                new OrderResource($order),
                'Order created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        try {
            $order = $this->orderService->updateOrder($order, $request->validated());

            return $this->resourceResponse(
                new OrderResource($order),
                'Order updated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    public function destroy(Order $order): JsonResponse
    {
        try {
            $this->orderService->deleteOrder($order);

            return $this->successResponse(null, 'Order deleted successfully');
        } catch (OrderException $e) {
            return $this->errorResponse($e->getMessage(), 403);
        } catch (\Exception $e) {
            return $this->errorResponse('An error occurred while deleting the order', 500);
        }
    }
}
