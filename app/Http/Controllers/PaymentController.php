<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentProcessRequest;
use App\Interfaces\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentGatewayInterface $paymentGateway;

    public function __construct(PaymentGatewayInterface $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }

    public function paymentProcess(PaymentProcessRequest $request)
    {
        $validatedData = $request->validated();
        return $this->paymentGateway->sendPayment($validatedData);
    }

    public function callBack(Request $request): JsonResponse
    {
        $isSuccess = $this->paymentGateway->callBack($request);
        $data = $request->all();
        if ($isSuccess) {
            return response()->json([
                'message' => 'Payment successful',
                'data' => $data
            ], 200);
        }
        return response()->json([
            'message' => 'Payment failed',
            'data' => $data
        ], 400);
    }
}
