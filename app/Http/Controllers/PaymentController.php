<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected MidtransService $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Midtrans Payment Webhook Handler
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $result = $this->midtransService->handleNotification($payload);

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}
