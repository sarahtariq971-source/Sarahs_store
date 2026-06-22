@extends('layouts.admin')

@section('title', 'Order Details - Admin Panel')
@section('page-title', 'Order Details')

@section('admin-content')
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
                    <small class="text-muted d-block">Customer</small>
                    <span class="fw-semibold">{{ $order->user->name ?? 'Guest' }}</span>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted d-block">Email</small>
                    <span>{{ $order->user->email ?? 'N/A' }}</span>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted d-block">Phone</small>
                    <span>{{ $order->phone ?? 'N/A' }}</span>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted d-block">Shipping Address</small>
                    <span>{{ $order->shipping_address ?? 'N/A' }}</span>
                </div>
                
                <div class="mb-2">
                    <small class="text-muted d-block">Order Date</small>
                    <span>{{ $order->created_at->format('M d, Y h:i A') }}</span>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <small class="text-muted d-block">Current Status</small>
                    <span class="badge bg-{{ $order->status_color }} fs-6">
                        {{ $order->status_label }}
                    </span>
                </div>
                
                {{-- 🔥 FIX: Only 3 statuses - No 'pending' --}}
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Update Status</label>
                        <select name="status" class="form-control">
                            <option value="placed" {{ $order->status == 'placed' ? 'selected' : '' }}>Placed ✅</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped 🚚</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered 📦</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled ❌</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-sync me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Orders
    </a>
</div>
@endsection