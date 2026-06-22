
@extends('layouts.app')

@section('title', "Sarah's Store - Handmade with Love")

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="hero-title">
                    Handmade with <br><span>Love & Care</span>
                </h1>
                <p class="hero-subtitle mt-3">
                    Discover our curated collection of handmade products, crafted with passion and attention to detail.
                    Each piece tells a unique story.
                </p>
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-primary-custom me-3">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-custom">Learn More</a>
                </div>
            </div>
            <div class="col-md-6 mt-4 mt-md-0 text-center">
                <img src="https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?w=600" 
                     alt="Handmade products" 
                     class="img-fluid rounded-4 shadow-lg" 
                     style="max-height: 400px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5">Shop by Category</h2>
        <div class="row g-4 justify-content-center">
            @forelse($categories as $category)
                <div class="col-md-2 col-4">
                    <a href="{{ route('products.category', $category) }}" class="text-decoration-none">
                        <div class="card border-0 shadow-sm text-center category-card">
                            <div class="card-body p-4">
                                <div class="mb-3" style="font-size: 2.5rem;">
                                    @if(str_contains(strtolower($category->name), 'jewelry') || str_contains(strtolower($category->name), 'jewellery'))
                                        <i class="fas fa-gem" style="color: #7B9E8F;"></i>
                                    @elseif(str_contains(strtolower($category->name), 'ceramic') || str_contains(strtolower($category->name), 'pottery'))
                                        <i class="fas fa-vial" style="color: #7B9E8F;"></i>
                                    @elseif(str_contains(strtolower($category->name), 'home decor') || str_contains(strtolower($category->name), 'decor'))
                                        <i class="fas fa-couch" style="color: #7B9E8F;"></i>
                                    @elseif(str_contains(strtolower($category->name), 'textile') || str_contains(strtolower($category->name), 'fabric'))
                                        <i class="fas fa-tshirt" style="color: #7B9E8F;"></i>
                                    @elseif(str_contains(strtolower($category->name), 'art') || str_contains(strtolower($category->name), 'print'))
                                        <i class="fas fa-palette" style="color: #7B9E8F;"></i>
                                    @elseif(str_contains(strtolower($category->name), 'wood') || str_contains(strtolower($category->name), 'craft'))
                                        <i class="fas fa-tree" style="color: #7B9E8F;"></i>
                                    @else
                                        <i class="fas fa-tag" style="color: #7B9E8F;"></i>
                                    @endif
                                </div>
                                <h6 class="card-title text-dark">{{ $category->name }}</h6>
                                <small class="text-muted">{{ $category->products_count }} Products</small>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted">No categories available.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="section-title text-center mb-5">Featured Products</h2>
        <div class="row g-4">
            @forelse($featuredProducts as $product)
                <div class="col-md-3 col-6">
                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                        <div class="product-card">
                            <div class="card-img-wrapper">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                
                                @if($product->is_discounted)
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-danger" style="font-size: 0.7rem; padding: 0.3rem 0.6rem; border-radius: 50px;">
                                            <i class="fas fa-tag me-1"></i> {{ $product->discount_percentage }}% OFF
                                        </span>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <span class="badge-custom mb-2 d-inline-block">{{ $product->category->name ?? 'Uncategorized' }}</span>
                                <h6 class="card-title" style="color: #3D2C1E;">{{ $product->name }}</h6>
                                <p class="card-text text-muted small" style="height: 40px; overflow: hidden;">
                                    {{ Str::limit($product->description, 60) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div>
                                        @if($product->is_discounted)
                                            <span class="text-decoration-line-through text-muted" style="font-size: 0.7rem;">
                                                ${{ number_format($product->price, 2) }}
                                            </span>
                                            <br>
                                            <span class="card-price" style="color: #dc2626;">
                                                ${{ number_format($product->sale_price, 2) }}
                                            </span>
                                        @else
                                            <span class="card-price">{{ $product->formatted_price }}</span>
                                        @endif
                                    </div>
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">In Stock</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">No products available.</div>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-primary-custom">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center bg-white rounded-4 shadow-sm p-5">
            <div class="col-md-5">
                <img src="https://img.drz.lazcdn.com/g/kf/S36467f7be29b4469ab3faae02f250af9g.jpg_720x720q80.jpg" 
                     alt="Handmade craft" 
                     class="img-fluid rounded-4" 
                     style="width: 100%; height: 300px; object-fit: cover;">
            </div>
            <div class="col-md-7 mt-4 mt-md-0">
                <span class="badge-custom mb-3 d-inline-block">Why Choose Us</span>
                <h2 class="section-title text-start">Quality Craftsmanship</h2>
                <p class="text-muted" style="font-size: 1.05rem; line-height: 1.8;">
                    Each product at Sarah's Store is carefully handmade by skilled artisans. We believe in 
                    creating pieces that are not only beautiful but also built to last.
                </p>
                <a href="{{ route('about') }}" class="btn btn-primary-custom mt-3">Learn Our Story</a>
            </div>
        </div>
    </div>
</section>
@endsection