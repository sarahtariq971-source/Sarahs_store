@extends('layouts.app')

@section('title', 'Register - Sarah\'s Store')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="rounded-circle d-inline-flex p-3 mb-3" style="background: linear-gradient(135deg, #7B9E8F, #C4A882);">
                            <i class="fas fa-user-plus fa-2x text-white"></i>
                        </div>
                        <h3 class="fw-bold" style="font-family: 'Playfair Display', serif; color: #3D2C1E;">Create Account</h3>
                        <p class="text-muted">Join Sarah's Store family</p>
                    </div>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label fw-semibold">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" required placeholder="Your full name">
                                </div>
                                @error('name')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-envelope text-muted"></i>
                                </span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required placeholder="your@email.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                           name="password" required placeholder="Min 8 chars">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="password-confirm" class="form-label fw-semibold">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="fas fa-check text-muted"></i>
                                    </span>
                                    <input id="password-confirm" type="password" class="form-control" 
                                           name="password_confirmation" required placeholder="Confirm password">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">Phone (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-phone text-muted"></i>
                                </span>
                                <input id="phone" type="text" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="+92 300 1234567">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label fw-semibold">Address (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fas fa-location-dot text-muted"></i>
                                </span>
                                <textarea id="address" class="form-control" name="address" rows="2" placeholder="Your address">{{ old('address') }}</textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-semibold" style="color: #7B9E8F;">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection