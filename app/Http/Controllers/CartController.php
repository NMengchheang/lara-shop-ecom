<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\FeaturedDeal;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use KHQR\BakongKHQR;
use KHQR\Helpers\KHQRData;
use KHQR\Models\IndividualInfo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class CartController extends Controller
{
    public function cart(Request $request)
    {
        return view('frontend.cart');
    }

    public function add(Request $request, Product $product)
    {
        $user = Auth::user();

        // Calculate the correct price in backend only
        $price = $product->price;
        $isDeal = false;

        // Check if product has an active featured deal
        if ($product->featuredDeal && $product->featuredDeal->deal_ends_at > now()) {
            $deal = $product->featuredDeal;
            $discountPercentage = $deal->discount_percentage;

            // Use original_price from deal if available, otherwise use product price
            $basePrice = $deal->original_price ?? $product->price;
            $price = $basePrice - ($basePrice * ($discountPercentage / 100));
            $isDeal = true;
        }

        $cartItem = Cart::where('user_id', $user->id)
                        ->where('product_id', $product->id)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity += 1;
            $cartItem->price = $price; // Store unit price, not total
            $cartItem->is_deal = $isDeal;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'price' => $price, // Store unit price
                'is_deal' => $isDeal,
            ]);
        }

        return redirect()->back()
            ->with('cart_success', 'Product added to cart!');
    }
    public function showCart()
    {
        $user = Auth::user();

        $cartItems = Cart::with('product.featuredDeal')
            ->where('user_id', $user->id)
            ->get();

        // Calculate all prices in backend
        $subtotal = $cartItems->sum(function($item) {
            return $item->price * $item->quantity; // Use stored price from database
        });

        $shipping = 0.01;
        $total = $subtotal + $shipping;

        return view('frontend.cart', compact('cartItems', 'subtotal', 'shipping', 'total'));
    }
    public function increase($id)
    {
        $cartItem = Cart::with('product.featuredDeal')->findOrFail($id);

        // Recalculate price from backend to prevent manipulation
        $price = $this->calculateProductPrice($cartItem->product);

        $cartItem->quantity += 1;
        $cartItem->price = $price; // Update with recalculated price
        $cartItem->save();

        return response()->json([
            'success' => true,
            'quantity' => $cartItem->quantity,
            'price' => $price,
        ]);
    }
    public function decrease($id)
    {
        $cartItem = Cart::with('product.featuredDeal')->findOrFail($id);

        if ($cartItem->quantity > 1) {
            // Recalculate price from backend
            $price = $this->calculateProductPrice($cartItem->product);

            $cartItem->quantity -= 1;
            $cartItem->price = $price; // Update with recalculated price
            $cartItem->save();
        }

        return response()->json([
            'success' => true,
            'quantity' => $cartItem->quantity,
            'price' => $cartItem->price,
        ]);
    }
    // Add this helper method to recalculate prices securely
    private function calculateProductPrice(Product $product)
    {
        $price = $product->price;

        // Check if product has an active featured deal
        if ($product->featuredDeal && $product->featuredDeal->deal_ends_at > now()) {
            $deal = $product->featuredDeal;
            $discountPercentage = $deal->discount_percentage;
            $basePrice = $deal->original_price ?? $product->price;
            $price = $basePrice - ($basePrice * ($discountPercentage / 100));
        }
        return $price;
    }
    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();
        return back();
    }

    public function checkout(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('cart_error', 'Please login to proceed to checkout.');
        }
        if ($request->isMethod('post')) {
            $request->session()->put('from_cart', true);
            return redirect()->route('checkout');
        }
        if (!$request->session()->get('from_cart', false)) {
            $request->session()->put('url.intended', $request->url());
            return redirect()->route('cart')->with('cart_error', 'Please use the "Proceed to Checkout" button from your cart page.');
        }
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product.featuredDeal')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('cart_error', 'Your cart is empty. Please add items before checkout.');
        }
        // ✅ SECURE: Recalculate all prices from backend
        $subtotal = $cartItems->sum(function($item) {
            $price = $this->calculateProductPrice($item->product);
            return $price * $item->quantity;
        });
        $shipping = 0.01;
        $total = $subtotal + $shipping;
        // ✅ SECURE: Validate that stored prices match recalculated prices
        $isPriceValid = $this->validateCartPrices($cartItems);
        if (!$isPriceValid) {
            // If prices were manipulated, reset them
            $this->resetCartPrices($cartItems);
            return redirect()->route('cart')->with('cart_error', 'Cart prices have been updated. Please review your order.');
        }

        $khqrData = null;
        $khqrQrString = null;
        $orderReference = null;
        try {
            $orderReference = 'order_' . Str::random(32) . '_' . time();
            $individualInfo = new IndividualInfo(
                bakongAccountID: 'neangmengchheang@aclb',
                merchantName: 'Chheang Store',
                merchantCity: 'PHNOM PENH',
                currency: KHQRData::CURRENCY_USD,
                amount: $total
            );
            $khqrResponse = BakongKHQR::generateIndividual($individualInfo);
            if ($khqrResponse && isset($khqrResponse->data['qr'])) {
                $khqrQrString = $khqrResponse->data['qr'];
                Cache::put('order_data_' . $orderReference, [
                    'user_id' => $user->id,
                    'subtotal' => $subtotal,
                    'shipping' => $shipping,
                    'total' => $total,
                    'khqr_reference' => $khqrResponse->data['md5'] ?? Str::random(16),
                    'khqr_qr_data' => $khqrQrString,
                    'cart_items' => $cartItems->toArray(),
                    'created_at' => now()
                ], 300);

                Cache::put('qr_valid_' . $orderReference, true, 300);
            }
            $khqrData = $khqrResponse;

        } catch (\Exception $e) {
            Log::error("KHQR Generation Error: " . $e->getMessage());
        }
        $request->session()->forget('from_cart');
        return view('frontend.checkout', compact(
            'user',
            'cartItems',
            'subtotal',
            'shipping',
            'total',
            'khqrData',
            'khqrQrString',
            'orderReference'
        ));
    }
    // Add price validation method
    private function validateCartPrices($cartItems)
    {
        foreach ($cartItems as $item) {
            $calculatedPrice = $this->calculateProductPrice($item->product);
            if (abs($item->price - $calculatedPrice) > 0.01) { // Allow small floating point differences
                Log::warning('Price manipulation detected', [
                    'cart_id' => $item->id,
                    'stored_price' => $item->price,
                    'calculated_price' => $calculatedPrice,
                    'user_id' => $item->user_id
                ]);
                return false;
            }
        }
        return true;
    }
    // Add method to reset manipulated prices
    private function resetCartPrices($cartItems)
    {
        foreach ($cartItems as $item) {
            $correctPrice = $this->calculateProductPrice($item->product);
            $item->price = $correctPrice;
            $item->save();
        }
    }

    public function checkoutStore(Request $request)
    {
        try {
            $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'address' => 'required',
                'city' => 'required',
                'country' => 'required',
                'mobile' => 'required',
                'email' => 'required|email',
                'payment_method' => 'required|in:khqr,cod',
                'order_reference' => 'required_if:payment_method,khqr',
                'submit_token' => 'required_if:payment_method,khqr',
            ]);
            $user = Auth::user();
            $cartItems = $user->cartItems()->with('product.featuredDeal')->get();
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart')->with('error', 'Your cart is empty.');
            }
            // ✅ SECURE: Always recalculate from source
            $subtotal = $cartItems->sum(function($item) {
                $price = $this->calculateProductPrice($item->product);
                return $price * $item->quantity;
            });
            $shipping = 0.01;
            $total = $subtotal + $shipping;
            $storedSubtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
            if (abs($subtotal - $storedSubtotal) > 0.01) {
                return redirect()->route('cart')->with('error', 'Price validation failed. Please try again.');
            }
            if ($request->payment_method === 'khqr') {
                if (!$this->validateSubmitToken($request->submit_token)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('cart_error', 'Invalid submission. Please try again.');
                }
                return $this->handleKHQRPayment($request, $user, $cartItems, $total);
            } else {
                return $this->handleCODPayment($request, $user, $cartItems, $total);
            }
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('cart_error', 'Failed to place order: ' . $e->getMessage());
        }
    }
    public function generateSubmitToken(Request $request)
    {
        $user = Auth::user();
        $request->validate(['order_reference' => 'required|string']);
        $isPaid = Cache::get('payment_verified_' . $request->order_reference, false);
        if (!$isPaid) {
            return response()->json(['error' => 'Payment not verified'], 403);
        }
        $submitToken = Str::random(32);
        Cache::put('submit_token_' . $submitToken, [
            'user_id' => $user->id,
            'order_reference' => $request->order_reference,
            'created_at' => now()
        ], 120);
        return response()->json(['submit_token' => $submitToken]);
    }
    private function validateSubmitToken($token)
    {
        $tokenData = Cache::get('submit_token_' . $token);
        if (!$tokenData) {
            return false;
        }
        Cache::forget('submit_token_' . $token);
        return true;
    }
    public function startPaymentSession(Request $request)
    {
        $request->validate([
            'order_reference' => 'required|string',
            'session_id' => 'required|string'
        ]);
        $user = Auth::user();
        $orderData = Cache::get('order_data_' . $request->order_reference);
        if (!$orderData || $orderData['user_id'] !== $user->id) {
            return response()->json(['error' => 'Order not found'], 404);
        }
        $sessionKey = 'payment_session_' . $request->session_id;
        Cache::put($sessionKey, [
            'user_id' => $user->id,
            'order_reference' => $request->order_reference,
            'started_at' => now(),
            'ip_address' => $request->ip()
        ], 300);
        return response()->json(['status' => 'session_created']);
    }
    public function checkQRValidity(Request $request)
    {
        $request->validate(['order_reference' => 'required|string']);
        $user = Auth::user();
        $orderData = Cache::get('order_data_' . $request->order_reference);
        if (!$orderData || $orderData['user_id'] !== $user->id) {
            return response()->json(['valid' => false, 'reason' => 'Order not found']);
        }
        $isValid = Cache::get('qr_valid_' . $request->order_reference, false);
        $isPaid = Cache::get('payment_verified_' . $request->order_reference, false);
        if ($isPaid) {
            return response()->json(['valid' => false, 'reason' => 'already_paid']);
        }
        if (now()->diffInMinutes($orderData['created_at']) > 5) {
            Cache::forget('qr_valid_' . $request->order_reference);
            Cache::forget('order_data_' . $request->order_reference);
            return response()->json(['valid' => false, 'reason' => 'expired']);
        }
        return response()->json(['valid' => $isValid]);
    }
    public function invalidateQRCode(Request $request)
    {
        $request->validate(['order_reference' => 'required|string']);
        Cache::forget('qr_valid_' . $request->order_reference);
        return response()->json(['status' => 'invalidated']);
    }
    public function checkPaymentStatusSecure(Request $request)
    {
        $request->validate([
            'order_hash' => 'required|string',
            'session_id' => 'required|string'
        ]);
        $user = Auth::user();
        $sessionKey = 'payment_session_' . $request->session_id;
        $sessionData = Cache::get($sessionKey);
        if (!$sessionData || $sessionData['user_id'] !== $user->id) {
            return response()->json(['status' => 'invalid_session'], 403);
        }
        $orderData = Cache::get('order_data_' . $request->order_hash);
        if (!$orderData || $orderData['user_id'] !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Order not found.'], 404);
        }
        $isQRValid = Cache::get('qr_valid_' . $request->order_hash, false);
        if (!$isQRValid) {
            Cache::forget($sessionKey);
            return response()->json(['status' => 'qr_expired']);
        }
        $isPaid = Cache::get('payment_verified_' . $request->order_hash, false);
        if ($isPaid) {
            Cache::forget($sessionKey);
            Cache::forget('qr_valid_' . $request->order_hash);
            return response()->json(['status' => 'paid']);
        }
        if (now()->diffInMinutes($orderData['created_at']) > 5) {
            Cache::forget($sessionKey);
            Cache::forget('qr_valid_' . $request->order_hash);
            Cache::forget('order_data_' . $request->order_hash);
            return response()->json(['status' => 'expired']);
        }
        if (empty($orderData['khqr_reference'])) {
            Log::error("Order reference {$request->order_hash} is missing khqr_reference");
            return response()->json(['status' => 'error', 'message' => 'Order reference data missing.'], 500);
        }
        $token = config('services.khqr.access_token');
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$token,
                'Content-Type' => 'application/json',
            ])
            ->timeout(10)
            ->retry(2, 100)
            ->withoutVerifying()
            ->post(config('services.khqr.endpoint'), [
                'md5' => $orderData['khqr_reference'],
            ]);
            if ($response->successful()) {
                $api_data = $response->json();
                if (isset($api_data['responseCode']) &&
                    $api_data['responseCode'] === 0 &&
                    isset($api_data['data'])) {
                    $transactionId = $api_data['data']['externalRef'] ?? $api_data['data']['hash'] ?? 'N/A';
                    Cache::put('payment_verified_' . $request->order_hash, [
                        'transaction_id' => $transactionId,
                        'paid_at' => now(),
                        'order_data' => $orderData
                    ], 3600);

                    Cache::forget($sessionKey);
                    Cache::forget('qr_valid_' . $request->order_hash);
                    return response()->json(['status' => 'paid']);
                }
            }
            return response()->json(['status' => 'pending']);

        } catch (\Throwable $e) {
            return response()->json(['status' => 'pending']);
        }
    }
    private function handleKHQRPayment($request, $user, $cartItems, $total)
    {
        $paymentData = Cache::get('payment_verified_' . $request->order_reference);
        if (!$paymentData) {
            return redirect()->back()
                ->withInput()
                ->with('cart_error', 'Payment verification failed or is still pending. Please wait for the modal to close automatically.');
        }
        $orderData = Cache::get('order_data_' . $request->order_reference);
        if (!$orderData) {
            return redirect()->back()
                ->withInput()
                ->with('cart_error', 'Order data expired. Please try again.');
        }
        // ✅ SECURE: Recalculate total from source to prevent manipulation
        $calculatedTotal = $cartItems->sum(function($item) {
            $price = $this->calculateProductPrice($item->product);
            return $price * $item->quantity;
        }) + 0.01;
        if (abs($orderData['total'] - $calculatedTotal) > 0.01) {
            return redirect()->back()
                ->withInput()
                ->with('cart_error', 'Order validation failed. Please try again.');
        }
        $order = Order::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'notes' => $request->notes,
            'payment_method' => 'khqr',
            'payment_status' => 'paid',
            'order_status' => 'confirmed',
            'subtotal' => $orderData['subtotal'],
            'shipping' => $orderData['shipping'],
            'total' => $orderData['total'],
            'transaction_id' => $paymentData['transaction_id'],
            'khqr_reference' => $orderData['khqr_reference'],
            'khqr_qr_data' => $orderData['khqr_qr_data'],
            'paid_at' => $paymentData['paid_at'],
            'order_hash' => $request->order_reference,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'is_deal' => $item->is_deal,
            ]);
        }
        $user->cartItems()->delete();
        Cache::forget('order_data_' . $request->order_reference);
        Cache::forget('payment_verified_' . $request->order_reference);
        $this->sendTelegramNotification($order);
        return redirect()->route('order.history')->with('cart_success', 'Order placed successfully! Payment verified.');
    }
    private function handleCODPayment($request, $user, $cartItems, $total)
    {
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 0.01;
        $order = Order::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'address' => $request->address,
            'city' => $request->city,
            'country' => $request->country,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'notes' => $request->notes,
            'payment_method' => 'cod',
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ]);
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'is_deal' => $item->is_deal,
            ]);
        }
        $user->cartItems()->delete();
        $this->sendTelegramNotification($order);
        return redirect()->route('order.history')->with('cart_success', 'Order placed successfully! Pay on delivery.');
    }
    public function khqrWebhook(Request $request)
    {
        $signature = $request->header('X-KHQR-Signature');
        if (!$this->verifyWebhookSignature($signature, $request->getContent())) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }
        $payload = $request->all();
        $order = Order::where('khqr_reference', $payload['reference'] ?? '')
                     ->orWhere('transaction_id', $payload['transaction_id'] ?? '')
                     ->first();

        if ($order && $payload['status'] === 'success') {
            $order->markAsPaid($payload['transaction_id']);
        }
        return response()->json(['status' => 'processed']);
    }
    private function verifyWebhookSignature($signature, $payload)
    {
        return true;
    }

    protected function sendTelegramNotification(Order $order)
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');
        $telegramApiBase = "https://api.telegram.org/bot{$token}/sendMessage";
        if (!$token || !$chatId) {
            return;
        }
        $emoji = $order->payment_method === 'cod' ? 'ðŸ’µ' : 'ðŸ’³';
        $title = $order->payment_method === 'cod' ? 'NEW CASH ON DELIVERY ORDER' : 'NEW KHQR PAID ORDER';
        $status = $order->payment_method === 'cod' ? 'Pending (COD)' : 'Paid';
        $message = "
            <b>{$emoji} {$title} {$emoji}</b>
            ----------------------------------------\n
            <b>ORDER SUMMARY</b>
            ID: <code>#{$order->id}</code>
            Total: \${$order->total}
            Payment: <b>{$status}</b>
            ----------------------------------------\n
            <b>CUSTOMER</b>
            {$order->first_name} {$order->last_name}
            Mobile: <a href='tel:{$order->mobile}'>{$order->mobile}</a>
            Email: {$order->email}
            ----------------------------------------\n
            <b>SHIPPING</b>
            {$order->address}
            {$order->city}, {$order->country}
            ----------------------------------------
            <b>NOTES:</b> " . ($order->notes ?: 'None') . "
        ";

        try {
            $response = Http::timeout(10)
                            ->withoutVerifying()
                            ->post($telegramApiBase, [
                                'chat_id' => $chatId,
                                'text' => $message,
                                'parse_mode' => 'HTML',
                            ]);
            if ($response->successful()) {
                Log::info("Telegram notification sent successfully for Order ID: {$order->id}");
            } else {
                Log::error("Telegram API Error for Order ID {$order->id}. Status: {$response->status()}. Response: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Failed to connect to Telegram API for Order ID: {$order->id}. Error: " . $e->getMessage());
        }
    }
}
