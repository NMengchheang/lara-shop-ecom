<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems')
                        ->where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('frontend.order_history', compact('orders'));
    }
}
