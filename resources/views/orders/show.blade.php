@extends('layouts.app')

@section('title', 'Order Details - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="section-title text-start">Order Details</h1>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Orders
            </a>
        </div>
        
        {{-- 🔥 Order Status Banner --}}
        <div class="alert alert-{{ $order->status_color }} mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle me-2 fs-4"></i>
                <div>
                    <strong>Order Status:</strong> {{ $order->status_label }}
                    @if($order->status == 'placed')
                        <span class="d-block small">✅ Your order has been placed successfully!</span>
                    @elseif($order->status == 'shipped')
                        <span class="d-block small">🚚 Your order is on the way!</span>
                    @elseif($order->status == 'delivered')
                        <span class="d-block small">📦 Your order has been delivered!</span>
                    @elseif($order->status == 'cancelled')
                        <span class="d-block small">❌ This order has been cancelled.</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-3">
                        <h5 class="fw-bold mb-0">Order Items</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                                                         style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                                                    {{ $item->product->name }}
                                                </div>
                                            </td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->price, 2) }}</td>
                                            <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total:</td>
                                        <td class="fw-bold" style="color: #7B9E8F;">
                                            ${{ number_format($order->total_amount, 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Information</h5>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block">Order Number</small>
                            <span class="fw-semibold">{{ $order->order_number }}</span>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block">Status</small>
                            <span class="badge bg-{{ $order->status_color }} fs-6">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block">Order Date</small>
                            <span>{{ $order->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block">Shipping Address</small>
                            <span>{{ $order->shipping_address }}</span>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted d-block">Phone</small>
                            <span>{{ $order->phone }}</span>
                        </div>
                        
                        @if($order->notes)
                            <div class="mb-2">
                                <small class="text-muted d-block">Notes</small>
                                <span>{{ $order->notes }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection