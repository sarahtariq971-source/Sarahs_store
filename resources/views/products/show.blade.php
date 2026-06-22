@extends('layouts.app')

@section('title', $product->name . ' - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none" style="color: #7B9E8F;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none" style="color: #7B9E8F;">Shop</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>
        
        <div class="row g-5">
            <!-- Product Image -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid" style="width: 100%; height: 500px; object-fit: cover;">
                    
                    {{-- 🔥 SALE BADGE ON DETAIL PAGE --}}
                    @if($product->is_discounted)
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-danger" style="font-size: 1rem; padding: 0.6rem 1.2rem; border-radius: 50px;">
                                <i class="fas fa-tag me-2"></i> {{ $product->discount_percentage }}% OFF
                            </span>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Product Details -->
            <div class="col-md-6">
                <span class="badge-custom mb-3 d-inline-block">{{ $product->category->name ?? 'Uncategorized' }}</span>
                <h1 class="display-5 fw-bold" style="font-family: 'Playfair Display', serif; color: #3D2C1E;">{{ $product->name }}</h1>
                
                <!-- Rating -->
                <div class="d-flex align-items-center gap-2 mt-2">
                    <div>
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($product->average_rating))
                                <i class="fas fa-star" style="color: #f59e0b;"></i>
                            @else
                                <i class="far fa-star" style="color: #d1d5db;"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-muted small">({{ $product->rating_count }} reviews)</span>
                </div>
                
                <!-- 🔥 Price with Sale -->
                <div class="mt-3">
                    @if($product->is_discounted)
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <div>
                                <span class="text-decoration-line-through text-muted" style="font-size: 1.2rem;">
                                    {{ $product->formatted_price }}
                                </span>
                                <br>
                                <span class="display-6 fw-bold" style="color: #dc2626;">
                                    ${{ number_format($product->sale_price, 2) }}
                                </span>
                            </div>
                            <span class="badge bg-danger" style="font-size: 0.9rem; padding: 0.4rem 0.8rem; border-radius: 50px;">
                                <i class="fas fa-tag me-1"></i> {{ $product->discount_percentage }}% OFF
                            </span>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                            @if($product->stock > 0)
                                <span class="text-muted small">{{ $product->stock }} available</span>
                            @endif
                        </div>
                    @else
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <span class="display-6 fw-bold" style="color: #7B9E8F;">
                                {{ $product->formatted_price }}
                            </span>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                            @if($product->stock > 0)
                                <span class="text-muted small">{{ $product->stock }} available</span>
                            @endif
                        </div>
                    @endif
                </div>
                
                <!-- Description -->
                <div class="mt-4">
                    <h5 class="fw-semibold">Description</h5>
                    <p class="text-muted" style="line-height: 1.8;">
                        {{ $product->description }}
                    </p>
                </div>
                
                <!-- Add to Cart -->
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row g-3 align-items-center">
                            <div class="col-auto">
                                <label for="quantity" class="fw-semibold">Quantity:</label>
                            </div>
                            <div class="col-3">
                                <input type="number" name="quantity" id="quantity" class="form-control" 
                                       value="1" min="1" max="{{ $product->stock }}">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-primary-custom">
                                    <i class="fas fa-shopping-bag me-2"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </form>
                @else
                    <div class="alert alert-warning mt-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This product is currently out of stock. Please check back later.
                    </div>
                @endif
            </div>
        </div>

        <!-- ============================================================ -->
        <!-- 🔥 REVIEWS SECTION -->
        <!-- ============================================================ -->
        <div class="mt-5 pt-5 border-top">
            <h3 class="section-title text-start">Customer Reviews</h3>
            
            @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif
            
            <!-- Average Rating Summary -->
            <div class="d-flex align-items-center gap-4 mb-4 p-4 bg-light rounded-4">
                <div class="text-center">
                    <div class="display-1 fw-bold" style="color: #7B9E8F;">
                        {{ number_format($product->average_rating, 1) }}
                    </div>
                    <div>
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($product->average_rating))
                                <i class="fas fa-star" style="color: #f59e0b;"></i>
                            @else
                                <i class="far fa-star" style="color: #d1d5db;"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-muted">{{ $product->rating_count }} reviews</span>
                </div>
            </div>
            
            <!-- Write Review Form -->
            @auth
                @php
                    $userReview = $product->reviews()->where('user_id', auth()->id())->first();
                @endphp
                
                @if(!$userReview)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold">Write a Review</h5>
                            <form method="POST" action="{{ route('reviews.store', $product) }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Rating</label>
                                    <div class="d-flex gap-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            <label class="btn btn-outline-warning">
                                                <input type="radio" name="rating" value="{{ $i }}" required>
                                                ⭐ {{ $i }}
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Review</label>
                                    <textarea name="review" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary-custom">Submit Review</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">You already reviewed this product. ⭐</div>
                @endif
            @else
                <div class="alert alert-info">
                    <a href="{{ route('login') }}">Login</a> to write a review.
                </div>
            @endauth
            
            <!-- Reviews List -->
            @if($product->reviews->count() > 0)
                @foreach($product->reviews as $review)
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <div>
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="fas fa-star" style="color: #f59e0b;"></i>
                                            @else
                                                <i class="far fa-star" style="color: #d1d5db;"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    @if($review->review)
                                        <p class="mt-2 text-muted">{{ $review->review }}</p>
                                    @endif
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                                @auth
                                    @if($review->user_id == auth()->id())
                                        <form method="POST" action="{{ route('reviews.destroy', $review) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete review?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted">No reviews yet. Be the first to review!</p>
            @endif
        </div>
        
        <!-- ============================================================ -->
        <!-- RELATED PRODUCTS -->
        <!-- ============================================================ -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-5 pt-5">
                <h3 class="section-title text-start">You May Also Like</h3>
                <div class="row g-4 mt-2">
                    @foreach($relatedProducts as $related)
                        <div class="col-md-3 col-6">
                            <a href="{{ route('products.show', $related) }}" class="text-decoration-none">
                                <div class="product-card">
                                    <div class="card-img-wrapper">
                                        <img src="{{ $related->image_url }}" alt="{{ $related->name }}">
                                        @if($related->is_discounted)
                                            <div class="position-absolute top-0 start-0 m-2">
                                                <span class="badge bg-danger" style="font-size: 0.6rem; padding: 0.2rem 0.5rem;">
                                                    {{ $related->discount_percentage }}% OFF
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title" style="color: #3D2C1E;">{{ $related->name }}</h6>
                                        @if($related->is_discounted)
                                            <span class="text-decoration-line-through text-muted" style="font-size: 0.7rem;">
                                                ${{ number_format($related->price, 2) }}
                                            </span>
                                            <br>
                                            <span class="card-price" style="color: #dc2626;">
                                                ${{ number_format($related->sale_price, 2) }}
                                            </span>
                                        @else
                                            <span class="card-price">{{ $related->formatted_price }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection