<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use DB;
use Illuminate\Http\Request;
use App\Models\Promocode;

class OrderController extends Controller
{
    public function __construct(protected OrderService $service){}
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->paginate(15);
        return response()->json(
            [
                'status' => 'success',
                'data' => $orders
                ]
        );
    }
    public function store(Request $request)
    {
        $request->validate([
            'collection_ids' => 'required|array',
            'promocode' => 'nullable|string|max:20'
        ]);
        $this->service->createOrder($request->all());
        return response()->json(
            [
                'status' => 'success',
                'message' => 'Order created successfully.'
            ]
        );
    }
}
