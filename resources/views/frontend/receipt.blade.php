@extends('frontend.layouts.master')
@section('title', 'Order Receipt #' . $order->id)

<style>
    :root {
        --primary: #2c3e50;
        --secondary: #3498db;
        --accent: #e74c3c;
        --light: #f8f9fa;
        --dark: #343a40;
        --success: #28a745;
        --border: #e9ecef;
    }
    body {
        font-family: 'Courier New', monospace;
        background-color: white;
        color: #000;
        line-height: 1.2;
        font-size: 12px;
        margin: 0;
        padding: 0;
    }
    .invoice-container {
        max-width: 80mm;
        margin: 0 auto;
        background: white;
        padding: 5px;
    }
    .invoice-header {
        text-align: center;
        padding: 8px 0;
        border-bottom: 2px dashed #000;
        margin-bottom: 8px;
    }
    .brand-logo {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 3px;
        text-transform: uppercase;
    }
    .invoice-title {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 3px;
    }
    .invoice-id {
        font-size: 11px;
        margin-bottom: 3px;
    }
    .status-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 10px;
        font-weight: bold;
        margin-bottom: 5px;
    }
    .status-paid {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .invoice-body {
        padding: 0;
    }
    .section {
        margin-bottom: 10px;
    }
    .section-title {
        font-size: 11px;
        font-weight: bold;
        margin-bottom: 5px;
        padding-bottom: 3px;
        border-bottom: 1px solid #000;
        text-transform: uppercase;
    }
    .company-info, .customer-info {
        font-size: 10px;
        margin-bottom: 8px;
    }
    .info-label {
        font-weight: bold;
        margin-bottom: 1px;
    }
    .info-value {
        margin-bottom: 2px;
    }
    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 8px;
        font-size: 10px;
    }
    .table th {
        background-color: #f8f9fa;
        font-weight: bold;
        padding: 4px 2px;
        border-bottom: 1px solid #000;
        text-align: left;
    }
    .table td {
        padding: 3px 2px;
        border-bottom: 1px dashed #ccc;
        vertical-align: top;
    }
    .amount-cell {
        text-align: right;
        font-weight: bold;
    }
    .text-center {
        text-align: center;
    }
    .text-end {
        text-align: right;
    }
    .text-start {
        text-align: left;
    }
    .total-section {
        margin-top: 8px;
        padding-top: 5px;
        border-top: 2px dashed #000;
    }
    .total-row {
        display: flex;
        justify-content: space-between;
        padding: 2px 0;
        font-size: 11px;
    }
    .total-row:last-child {
        font-weight: bold;
        font-size: 12px;
        border-top: 1px solid #000;
        padding-top: 4px;
        margin-top: 4px;
    }
    .payment-details {
        font-size: 10px;
        margin: 8px 0;
        padding: 5px;
        background-color: #f8f9fa;
        border: 1px dashed #000;
    }
    .notes-box {
        font-size: 9px;
        font-style: italic;
        margin: 8px 0;
        padding: 5px;
        background-color: #fff9e6;
        border: 1px dashed #ffc107;
    }
    .footer {
        text-align: center;
        padding: 8px 0;
        border-top: 2px dashed #000;
        margin-top: 8px;
        font-size: 9px;
    }
    .contact-info {
        margin-top: 3px;
    }
    .divider {
        height: 1px;
        background: #000;
        margin: 5px 0;
        border: none;
    }
    .double-divider {
        height: 3px;
        background: #000;
        margin: 8px 0;
        border: none;
    }
    @media print {
        body {
            font-family: 'Courier New', monospace !important;
            font-size: 12px !important;
            background: white !important;
            color: black !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .invoice-container {
            max-width: 80mm !important;
            width: 80mm !important;
            margin: 0 !important;
            padding: 5px !important;
            box-shadow: none !important;
            border: none !important;
        }
        .action-buttons, .btn, .no-print {
            display: none !important;
        }
        .table th {
            background-color: #f8f9fa !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
        }
        .status-paid {
            background-color: #d4edda !important;
            color: #155724 !important;
            -webkit-print-color-adjust: exact;
        }
        .notes-box {
            background-color: #fff9e6 !important;
            -webkit-print-color-adjust: exact;
        }
        .payment-details {
            background-color: #f8f9fa !important;
            -webkit-print-color-adjust: exact;
        }
    }
    @media screen {
        body {
            background-color: #f5f7fa;
            padding: 20px 0;
        }
        .invoice-container {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border: 1px solid #ddd;
        }
    }
</style>

@section('content')
<div class="invoice-container">
    <div class="invoice-header">
        <div class="brand-logo">BRAND</div>
        <div class="invoice-title">INVOICE RECEIPT</div>
        <div class="invoice-id">#{{ $order->id }}</div>
        <div class="status-badge status-paid">
            <i class="fas fa-check-circle me-1"></i>Payment - {{ Illuminate\Support\Str::ucfirst($order->payment_status) }}
        </div>
        <div>
            <strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}
        </div>
    </div>
    <div class="invoice-body">
        <div class="section">
            <div class="section-title">From</div>
            <div class="company-info">
                <div class="info-label">Supplier Company INC</div>
                <div>VAT: 23456789</div>
                <div>6622 Abshire Mills</div>
                <div>Port Orlofurt, 05820</div>
            </div>
        </div>
        <div class="section">
            <div class="section-title">Bill To</div>
            <div class="customer-info">
                <div class="info-label">{{ $order->first_name }} {{ $order->last_name }}</div>
                <div>{{ $order->email }}</div>
                <div>{{ $order->mobile }}</div>
                <div>{{ $order->address }}, {{ $order->city }}</div>
                <div>{{ $order->country }}</div>
            </div>
        </div>
        <div class="double-divider"></div>
        <div class="section">
            <div class="section-title">Order Details</div>
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-start">Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Price</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                    <tr>
                        <td class="text-start">{{ $item->product->name ?? 'Product' }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">${{ number_format($item->price, 2) }}</td>
                        <td class="text-end">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="total-section">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>${{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="total-row">
                <span>Shipping:</span>
                <span>${{ number_format($order->shipping, 2) }}</span>
            </div>
            @if($order->tax > 0)
            <div class="total-row">
                <span>Tax:</span>
                <span>${{ number_format($order->tax, 2) }}</span>
            </div>
            @endif
            <div class="total-row">
                <span>TOTAL:</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
        </div>
        <div class="divider"></div>
        <div class="section">
            <div class="section-title">Payment Info</div>
            <div class="payment-details">
                <div><strong>Method:</strong> {{ $order->payment_method === 'khqr' ? 'Bakong KHQR' : 'Cash on Delivery' }}</div>
                <div><strong>Ref:</strong> {{ $order->id }}</div>
                <div><strong>Date:</strong> {{ $order->created_at->format('M d, Y H:i') }}</div>
            </div>
        </div>
        <div class="section">
            <div class="section-title">Thank You</div>
            <div class="notes-box">
                Thank you for your business! We appreciate your trust in our services.
            </div>
        </div>
    </div>
    <div class="footer">
        <div><strong>Supplier Company</strong></div>
        <div class="contact-info">
            info@company.com | +1-202-555-0106
        </div>
        <div>www.company.com</div>
    </div>


</div>
    <div class="action-buttons no-print" style="text-align: center; margin-top: 15px;">
        <a href="{{ route('order.history') }}" class="btn-home" style="background: white; color: #2c3e50; border: 1px solid #2c3e50; padding: 8px 15px; border-radius: 4px; text-decoration: none; margin: 5px;">
            <i class="fas fa-home me-2"></i>Back to History
        </a>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-print functionality (optional)
    document.addEventListener('DOMContentLoaded', function() {
        // Uncomment the line below if you want the receipt to auto-print
        // window.print();
    });
</script>
