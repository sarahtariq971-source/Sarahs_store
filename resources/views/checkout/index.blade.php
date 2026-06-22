@extends('layouts.app')

@section('title', 'Checkout - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <h1 class="section-title text-start">Checkout</h1>
        
        <div class="row g-4">
            <div class="col-lg-7">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3" style="color: #7B9E8F;">Shipping Information</h5>
                            
                            <div class="mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address</label>
                                <textarea name="shipping_address" id="shipping_address" 
                                          class="form-control @error('shipping_address') is-invalid @enderror" 
                                          rows="3" required>{{ old('shipping_address', $user->address ?? '') }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" name="phone" id="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       value="{{ old('phone', $user->phone ?? '') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-0">
                                <label for="notes" class="form-label">Order Notes (Optional)</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3" style="color: #7B9E8F;">Payment Method</h5>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-money-bill-wave me-2" style="color: #7B9E8F; font-size: 1.5rem;"></i>
                                <span class="fw-semibold">Cash on Delivery</span>
                                <span class="badge bg-success ms-2">Available</span>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary-custom w-100 py-3">
                        <i class="fas fa-check-circle me-2"></i>Place Order (Cash on Delivery)
                    </button>
                </form>
            </div>
            
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-4">Order Summary</h5>
                        
                        <div class="mb-3">
                            @foreach($cartItems as $item)
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="fw-semibold">{{ $item->product->name }}</span>
                                        <span class="text-muted small d-block">× {{ $item->quantity }}</span>
                                    </div>
                                    <span class="fw-semibold">${{ number_format($item->subtotal, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-0">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold" style="color: #7B9E8F; font-size: 1.3rem;">
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection