<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function showReceipt(Order $order)
    {
        if (Auth::id() !== $order->user_id) {
            abort(403, 'Unauthorized action.');
        }
        $order->load('orderItems.product');
        return view('frontend.receipt', compact('order'));
    }
}
