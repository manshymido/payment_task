<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\PaymentException;
use App\Http\Requests\Payment\ProcessPaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentController extends BaseApiController
{
    public function __construct(
        private PaymentService $paymentService
    ) {
    }

    public function index(): AnonymousResourceCollection|JsonResponse
    {
        $orderId = request()->query('order_id');
        $perPage = (int) request()->query('per_page', 15);

        $payments = $this->paymentService->getPayments(
            $orderId ? (int) $orderId : null,
            $perPage
        );

        if ($payments instanceof \Illuminate\Support\Collection) {
            return $this->successResponse(PaymentResource::collection($payments));
        }

        return PaymentResource::collection($payments);
    }

    public function show(int $id): JsonResponse
    {
        $payment = $this->paymentService->getPayment($id);

        if (!$payment) {
            return $this->notFoundResponse('Payment');
        }

        return $this->resourceResponse(new PaymentResource($payment));
    }

    public function store(ProcessPaymentRequest $request): JsonResponse
    {
        try {
            $payment = $this->paymentService->processPayment($request->validated());

            return $this->resourceResponse(
                new PaymentResource($payment),
                'Payment processed successfully',
                201
            );
        } catch (PaymentException $e) {
            return $this->errorResponse($e->getMessage());
        } catch (\Exception $e) {
            return $this->errorResponse('An error occurred while processing the payment', 500);
        }
    }

    public function getByOrder(Order $order): JsonResponse
    {
        $payments = $this->paymentService->getPayments($order->id);

        return $this->successResponse(PaymentResource::collection($payments));
    }
}
