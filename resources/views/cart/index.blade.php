@extends('layouts.app')

@section('title', 'Cart - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="section-title text-start">Shopping Cart</h1>
        
        @if($cartItems->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">Your cart is empty</h4>
                <p class="text-muted">Browse our collection and add some beautiful handmade products.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary-custom mt-3">
                    <i class="fas fa-arrow-left me-2"></i>Start Shopping
                </a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-0">
                            @foreach($cartItems as $item)
                                <div class="cart-item p-4 border-bottom">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 col-3">
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                                                 class="img-fluid rounded-3" style="height: 80px; width: 80px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-4 col-9">
                                            <h6 class="fw-semibold mb-1">{{ $item->product->name }}</h6>
                                            <span class="text-muted small">{{ $item->product->category->name ?? '' }}</span>
                                        </div>
                                        <div class="col-md-3 col-6 mt-2 mt-md-0">
                                            <form action="{{ route('cart.update', $item) }}" method="POST" id="cart-form-{{ $item->id }}">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                                       min="1" max="{{ $item->product->stock }}" 
                                                       class="form-control form-control-sm" style="width: 70px;"
                                                       onchange="document.getElementById('cart-form-{{ $item->id }}').submit();">
                                            </form>
                                        </div>
                                        <div class="col-md-2 col-6 mt-2 mt-md-0">
                                            <span class="fw-bold" style="color: #7B9E8F;">
                                                ${{ number_format($item->subtotal, 2) }}
                                            </span>
                                        </div>
                                        <div class="col-md-1 col-12 mt-2 mt-md-0 text-md-end">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-0">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash me-2"></i>Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4">Order Summary</h5>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold">${{ number_format($total, 2) }}</span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="text-success">Free</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold" style="color: #7B9E8F; font-size: 1.2rem;">
                                    ${{ number_format($total, 2) }}
                                </span>
                            </div>
                            
                            <a href="{{ route('checkout.index') }}" class="btn btn-primary-custom w-100">
                                <i class="fas fa-lock me-2"></i>Proceed to Checkout
                            </a>
                            
                            <a href="{{ route('products.index') }}" class="btn btn-link d-block text-center mt-2">
                                <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection