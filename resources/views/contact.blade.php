@extends('layouts.app')

@section('title', 'Contact - Sarah\'s Store')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 fw-bold" style="font-family: 'Playfair Display', serif; color: #7B9E8F;">Contact Us</h1>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #D4A5A5; margin: 1rem auto; border-radius: 10px;"></div>
            <p class="text-muted">We'd love to hear from you!</p>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h4 class="fw-bold" style="font-family: 'Playfair Display', serif; color: #7B9E8F;">Send us a Message</h4>
                
                @if(session('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" 
                               placeholder="Your name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                               placeholder="Your email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Subject</label>
                        <input type="text" name="subject" class="form-control rounded-3" 
                               placeholder="Subject" value="{{ old('subject') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Message</label>
                        <textarea name="message" class="form-control rounded-3 @error('message') is-invalid @enderror" 
                                  rows="4" placeholder="Your message" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100">
                        <i class="fas fa-paper-plane me-2"></i>Send Message
                    </button>
                </form>
            </div>
        </div>
        <div class="col-md-6 mt-4 mt-md-0">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                <h4 class="fw-bold" style="font-family: 'Playfair Display', serif; color: #7B9E8F;">Get in Touch</h4>
                <div class="mt-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle p-3 me-3">
                            <i class="fas fa-location-dot" style="color: #7B9E8F;"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Address</h6>
                            <small class="text-muted">123 Craft Street, Artisan City</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle p-3 me-3">
                            <i class="fas fa-envelope" style="color: #7B9E8F;"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Email</h6>
                            <small class="text-muted">hello@sarahsstore.com</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle p-3 me-3">
                            <i class="fas fa-phone" style="color: #7B9E8F;"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold">Phone</h6>
                            <small class="text-muted">+92 300 1234567</small>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h6 class="fw-bold">Follow Us</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-secondary"><i class="fab fa-instagram fa-2x"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-pinterest fa-2x"></i></a>
                            <a href="#" class="text-secondary"><i class="fab fa-facebook fa-2x"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection