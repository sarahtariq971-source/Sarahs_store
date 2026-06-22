@extends('layouts.app')

@section('title', 'My Orders - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="section-title text-start">My Orders</h1>
        
        @if(session('success'))
            <div class="alert alert-success alert-custom mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        
        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-box" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">No orders yet</h4>
                <p class="text-muted">Start shopping and create your first order.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom mt-3">
                    <i class="fas fa-shopping-bag me-2"></i>Shop Now
                </a>
            </div>
        @else
            <div class="row">
                @foreach($orders as $order)
                    <div class="col-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-3">
                                        <span class="text-muted small">Order #</span>
                                        <div class="fw-bold">{{ $order->order_number }}</div>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-muted small">Date</span>
                                        <div>{{ $order->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-muted small">Total</span>
                                        <div class="fw-bold" style="color: #7B9E8F;">
                                            ${{ number_format($order->total_amount, 2) }}
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <span class="text-muted small">Status</span>
                                        <div>
                                            <span class="badge bg-{{ $order->status_color }}">
                                                {{ $order->status_label }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3 text-md-end mt-2 mt-md-0">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-primary-custom btn-sm">
                                            <i class="fas fa-eye me-1"></i>View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection