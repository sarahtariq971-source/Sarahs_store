@extends('layouts.app')

@section('title', 'Shop - Sarah\'s Store')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="section-title text-start">Our Collection</h1>
                <p class="text-muted">Explore our handmade products, crafted with love and care.</p>
            </div>
        </div>
        
        <div class="row mt-4">
            <!-- Filters -->
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm p-3 sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-3" style="color: #7B9E8F;">Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('products.index') }}" class="text-decoration-none {{ !isset($category) ? 'fw-bold' : '' }}" style="color: {{ !isset($category) ? '#7B9E8F' : '#8A7A6A' }};">
                                All Products
                            </a>
                        </li>
                        @foreach($categories as $cat)
                            <li class="mb-2">
                                <a href="{{ route('products.category', $cat) }}" 
                                   class="text-decoration-none {{ isset($category) && $category->id == $cat->id ? 'fw-bold' : '' }}" 
                                   style="color: {{ isset($category) && $category->id == $cat->id ? '#7B9E8F' : '#8A7A6A' }};">
                                    {{ $cat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-md-9">
                @if(isset($category))
                    <div class="mb-4">
                        <h4 class="fw-semibold">{{ $category->name }}</h4>
                        <p class="text-muted">{{ $category->description ?? 'Handmade products in this category.' }}</p>
                    </div>
                @endif
                
                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-md-4 col-6">
                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                                <div class="product-card">
                                    <div class="card-img-wrapper">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                        
                                        {{-- 🔥 SALE BADGE --}}
                                        @if($product->is_discounted)
                                            <div class="position-absolute top-0 start-0 m-2">
                                                <span class="badge bg-danger" style="font-size: 0.8rem; padding: 0.4rem 0.8rem; border-radius: 50px;">
                                                    <i class="fas fa-tag me-1"></i> {{ $product->discount_percentage }}% OFF
                                                </span>
                                            </div>
                                        @endif
                                        
                                        @if($product->stock == 0)
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge bg-dark" style="border-radius: 50px;">Out of Stock</span>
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
                                                    <span class="text-decoration-line-through text-muted" style="font-size: 0.8rem;">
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
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-box-open" style="font-size: 3rem; color: #ddd;"></i>
                            <h4 class="mt-3 text-muted">No products found</h4>
                            <p class="text-muted">Check back later for new handmade products.</p>
                        </div>
                    @endforelse
                </div>
                
                <div class="mt-5">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection