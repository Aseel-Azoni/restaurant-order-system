<?php

namespace App\Http\Controllers;

use App\Services\WebServiceDemoService;
use Illuminate\Http\Request;

class WebServiceDemoController extends Controller
{
    public function __construct(protected WebServiceDemoService $demo)
    {
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'order_id'  => ['nullable', 'integer', 'min:1'],
            'operation' => ['nullable', 'in:GetOrderStatus,GetOrderItems'],
        ]);

        $orderId   = $data['order_id'] ?? null;
        $operation = $data['operation'] ?? 'GetOrderStatus';
        $rest      = $soap = null;

        if ($orderId) {
            $rest = $this->demo->rest((int) $orderId);
            $soap = $this->demo->soap($operation, (int) $orderId);
        }

        return view('webservices.index', compact('orderId', 'operation', 'rest', 'soap'));
    }
}
