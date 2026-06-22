@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page-title', 'Dashboard')

@section('admin-content')
    {{-- 🔥 New Order Notification --}}
    @if(session('admin_notification'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-bell me-2"></i> {{ session('admin_notification') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🔥 New Orders Alert --}}
    @if($newOrders > 0)
        <div class="alert alert-warning alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i> 
            You have <strong>{{ $newOrders }}</strong> new order(s) that need attention!
            <a href="{{ route('admin.orders.index') }}" class="alert-link">View Orders</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Row 1 --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Orders</span>
                        <h3 class="fw-bold mb-0">{{ $totalOrders }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #7B9E8F;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Revenue</span>
                        <h3 class="fw-bold mb-0">${{ number_format($revenue, 0) }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #10b981;">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Products</span>
                        <h3 class="fw-bold mb-0">{{ $totalProducts }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #6366f1;">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Total Customers</span>
                        <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #f59e0b;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Row 2 - Order Status Breakdown --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Placed ✅</span>
                        <h3 class="fw-bold mb-0">{{ $placedOrders }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #22c55e;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Shipped 🚚</span>
                        <h3 class="fw-bold mb-0">{{ $shippedOrders }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #3b82f6;">
                        <i class="fas fa-truck"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Delivered 📦</span>
                        <h3 class="fw-bold mb-0">{{ $deliveredOrders }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #8b5cf6;">
                        <i class="fas fa-check-double"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small">Cancelled ❌</span>
                        <h3 class="fw-bold mb-0">{{ $cancelledOrders }}</h3>
                    </div>
                    <div class="stat-icon" style="background: #ef4444;">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Recent Orders Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0 pt-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">Recent Orders</h5>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-primary-custom">View All</a>
        </div>
        <div class="card-body p-0">
            @if($recentOrders->isNotEmpty())
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr>
                                    <td class="fw-semibold">{{ $order->order_number }}</td>
                                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                                    <td>${{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $order->status_color }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <p class="text-muted mb-0">No orders yet.</p>
                </div>
            @endif
        </div>
    </div>
@endsection