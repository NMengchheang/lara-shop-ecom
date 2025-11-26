@extends('frontend.layouts.master')

@section('title', 'Order History')

@section('content')

@php
    function getStatusColor($status, $type = 'order') {
        $status = strtolower($status);
        if ($type === 'payment') {
            return match ($status) {
                'paid' => '#28a745',
                'pending' => '#ffc107',
                'failed', 'refunded' => '#dc3545',
                default => '#6c757d',
            };
        }
        return match ($status) {
            'pending' => '#ffc107',
            'confirmed' => '#17a2b8',
            'processing' => '#17a2b8',
            'shipped' => '#007bff',
            'delivered' => '#28a745',
            'cancelled', 'refunded' => '#dc3545',
            default => '#6c757d',
        };
    }
    function getOrderProgressPercentage($status) {
        $statuses = ['pending' => 1, 'confirmed' => 2, 'processing' => 3, 'shipped' => 4, 'delivered' => 5];
        $current = $statuses[strtolower($status)] ?? 0;
        if ($current === 5) return 100;
        if ($current <= 1) return 0;
        return (($current - 1) / (count($statuses) - 1)) * 100;
    }
@endphp

<div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50 d-flex align-items-center justify-content-center" style="z-index: 9999;">
    <div class="spinner-grow text-primary" role="status"></div>
</div>
@include('frontend.layouts.navbar')
<div class="container-fluid bg-gradient-primary py-5 mb-5" style="margin-top: 145px">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="text-white display-5 fw-bold mb-3">Order History</h1>
                <p class="text-white-50 mb-0">View and manage your order history</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="bg-white rounded-3 p-3 shadow-sm">
                    <div class="text-muted small">TOTAL ORDERS</div>
                    <div class="h3 mb-0 text-primary fw-bold">{{ $orders->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-primary mb-3">
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                    <h3 class="card-title text-dark">{{ $orders->where('order_status', 'pending')->count() }}</h3>
                    <p class="card-text text-muted">Pending Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-success mb-3">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h3 class="card-title text-dark">{{ $orders->where('order_status', 'delivered')->count() }}</h3>
                    <p class="card-text text-muted">Completed Orders</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-warning mb-3">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h3 class="card-title text-dark">{{ $orders->where('payment_status', 'pending')->count() }}</h3>
                    <p class="card-text text-muted">Pending Payments</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="text-info mb-3">
                        <i class="fas fa-chart-line fa-2x"></i>
                    </div>
                    <h3 class="card-title text-dark">${{ number_format($orders->sum('total'), 2) }}</h3>
                    <p class="card-text text-muted">Total Spent</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h4 class="mb-0 text-dark">
                        <i class="fas fa-list-alt me-2 text-primary"></i>
                        Your Orders ({{ $orders->count() }})
                    </h4>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="text-muted">
                        <i class="fas fa-filter me-1"></i>
                        Sorted by: Most Recent
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @forelse($orders as $order)
            <div class="order-card border-bottom">
                <div class="p-4 bg-light">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-2 p-3 me-3">
                                    <i class="fas fa-receipt fa-lg"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1 text-dark">Order #{{ $orders->count() - $loop->iteration + 1 }}</h5>
                                    <p class="text-muted mb-0">
                                        <i class="far fa-calendar me-1"></i>
                                        {{ $order->created_at->format('F d, Y - h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="d-flex flex-column flex-md-row justify-content-md-end align-items-md-center gap-3">
                                <div class="text-end">
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background-color: {{ getStatusColor($order->order_status, 'order') }}; color: white;">
                                        {{ ucfirst($order->order_status) }}
                                    </span>
                                    <div class="text-muted small mt-1">Order Status</div>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background-color: {{ getStatusColor($order->payment_status, 'payment') }}; color: white;">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                    <div class="text-muted small mt-1">Payment</div>
                                </div>
                                <div class="text-end">
                                    <h4 class="text-success mb-0">${{ number_format($order->total, 2) }}</h4>
                                    <div class="text-muted small">Total Amount</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-4 bg-white">
                    @php
                        $percentage = getOrderProgressPercentage($order->order_status);
                        $currentStatus = strtolower($order->order_status);
                    @endphp

                    @if (!in_array($currentStatus, ['cancelled', 'refunded']))
                    <div class="progress-container mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Order Progress</span>
                            <span class="text-primary fw-bold">{{ round($percentage) }}% Complete</span>
                        </div>
                        <div class="progress" style="height: 10px; border-radius: 10px;">
                            <div class="progress-bar bg-primary" role="progressbar"
                                 style="width: {{ $percentage }}%; border-radius: 10px;"
                                 aria-valuenow="{{ $percentage }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered'] as $step)
                            <span class="small {{ $percentage >= (array_search($step, ['pending', 'confirmed', 'processing', 'shipped', 'delivered']) * 25) ? 'text-primary fw-bold' : 'text-muted' }}">
                                {{ ucfirst($step) }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    @else
                    <div class="alert alert-danger text-center py-3" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Order Status: <strong>{{ ucfirst($currentStatus) }}</strong>
                    </div>
                    @endif
                </div>
                <div class="p-4 bg-white">
                    <h6 class="text-secondary mb-3">
                        <i class="fas fa-boxes me-2"></i>
                        Order Items ({{ $order->orderItems->count() }})
                    </h6>

                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Product</th>
                                    <th class="border-0 text-center">Quantity</th>
                                    <th class="border-0 text-end">Unit Price</th>
                                    <th class="border-0 text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-2 p-2 me-3">
                                                <i class="fas fa-cube text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium text-dark">{{ $item->product->name ?? 'Product Unavailable' }}</div>
                                                @if($item->product && $item->product->sku)
                                                <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                                @endif
                                                @if($item->is_deal)
                                                <div>
                                                    <small class="text-success">
                                                        <i class="fas fa-tag me-1"></i>Purchased with Deal
                                                    </small>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge bg-primary rounded-pill px-3 py-2">{{ $item->quantity }}</span>
                                    </td>
                                    <td class="text-end align-middle">
                                        @if($item->is_deal && $item->product)
                                            <div class="text-dark fw-medium">${{ number_format($item->price, 2) }}</div>
                                            <small class="text-muted text-decoration-line-through">
                                                ${{ number_format($item->product->price, 2) }}
                                            </small>
                                        @else
                                            <div class="text-dark fw-medium">${{ number_format($item->price, 2) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end align-middle text-success fw-bold">
                                        ${{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                    <td class="text-end fw-bold">${{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Shipping:</td>
                                    <td class="text-end fw-bold">${{ number_format($order->shipping, 2) }}</td>
                                </tr>
                                @if($order->tax > 0)
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Tax:</td>
                                    <td class="text-end fw-bold">${{ number_format($order->tax, 2) }}</td>
                                </tr>
                                @endif
                                @php
                                    $totalDealSavings = 0;
                                    foreach($order->orderItems as $item) {
                                        if($item->is_deal && $item->product) {
                                            $originalTotal = $item->product->price * $item->quantity;
                                            $dealTotal = $item->price * $item->quantity;
                                            $totalDealSavings += ($originalTotal - $dealTotal);
                                        }
                                    }
                                @endphp
                                @if($totalDealSavings > 0)
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-success">
                                        <i class="fas fa-tag me-1"></i>Deal Savings:
                                    </td>
                                    <td class="text-end fw-bold text-success">-${{ number_format($totalDealSavings, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="text-end fw-bold text-success">Grand Total:</td>
                                    <td class="text-end fw-bold text-success fs-5">${{ number_format($order->total, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row mt-4 pt-3 border-top">
                        <div class="col-md-6">
                            <h6 class="text-secondary mb-3">
                                <i class="fas fa-user me-2"></i>
                                Customer Information
                            </h6>
                            <div class="bg-light rounded-3 p-3">
                                <p class="mb-1"><strong>Name:</strong> {{ $order->first_name }} {{ $order->last_name }}</p>
                                <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                                <p class="mb-1"><strong>Phone:</strong> {{ $order->mobile }}</p>
                                <p class="mb-0"><strong>Address:</strong> {{ $order->address }}, {{ $order->city }}, {{ $order->country }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-secondary mb-3">
                                <i class="fas fa-credit-card me-2"></i>
                                Payment Method
                            </h6>
                            <div class="bg-light rounded-3 p-3">
                                <p class="mb-2"><strong>Method:</strong> {{ $order->payment_method === 'khqr' ? 'Bakong KHQR' : 'Cash On Delivery' }}</p>
                                <p class="mb-0 text-success">
                                    <strong>Status:</strong>
                                    <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                        {{ strtoupper($order->payment_status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end align-items-center mt-4 pt-3 border-top">
                        <div class="btn-group" role="group">
                            <a href="{{ route('order.receipt', $order->id) }}"
                               class="btn btn-outline-primary px-4">
                                <i class="fas fa-receipt me-2"></i>View Receipt
                            </a>
                            <button class="btn btn-outline-secondary px-4" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print
                            </button>
                            @if($order->order_status === 'shipped')
                            <button class="btn btn-outline-info px-4">
                                <i class="fas fa-truck me-2"></i>Track Order
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                </div>
                <h4 class="text-muted mb-3">No Orders Found</h4>
                <p class="text-muted mb-4">You haven't placed any orders yet.</p>
                <a href="{{ route('home') }}" class="btn btn-primary px-5">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
            @endforelse
        </div>
        <div class="card-footer bg-white py-4">
            <div class="text-center text-muted">
                <i class="fas fa-info-circle me-2"></i>
                Showing all {{ $orders->count() }} orders
            </div>
        </div>
    </div>
</div>
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .order-card {
        transition: all 0.3s ease;
    }
    .order-card:hover {
        background-color: #f8f9fa;
    }
    .progress-container {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.875rem;
        letter-spacing: 0.5px;
    }
    .btn-group .btn {
        border-radius: 6px;
        margin: 0 2px;
    }
    @media (max-width: 768px) {
        .btn-group {
            flex-direction: column;
            width: 100%;
        }
        .btn-group .btn {
            margin: 2px 0;
            width: 100%;
        }
    }
</style>
@endsection
