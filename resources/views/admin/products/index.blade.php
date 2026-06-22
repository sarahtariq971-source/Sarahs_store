@extends('layouts.admin')

@section('title', 'Products - Admin Panel')
@section('page-title', 'Products Management')

@section('admin-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
                <i class="fas fa-plus me-2"></i>Add New Product
            </a>
        </div>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Sale</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" 
                                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                </td>
                                <td class="fw-semibold">{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                                <td>
                                    @if($product->is_discounted)
                                        <span class="text-decoration-line-through text-muted">${{ number_format($product->price, 2) }}</span>
                                        <br>
                                        <span class="fw-bold text-danger">${{ number_format($product->sale_price, 2) }}</span>
                                        <span class="badge bg-danger ms-1">{{ $product->discount_percentage }}% OFF</span>
                                    @else
                                        ${{ number_format($product->price, 2) }}
                                    @endif
                                </td>
                                <td>
                                    @if($product->is_on_sale && $product->sale_price)
                                        <span class="badge bg-danger">
                                            <i class="fas fa-tag me-1"></i> Sale
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">No Sale</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->stock > 10)
                                        <span class="badge bg-success">{{ $product->stock }}</span>
                                    @elseif($product->stock > 0)
                                        <span class="badge bg-warning">{{ $product->stock }}</span>
                                    @else
                                        <span class="badge bg-danger">0</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->stock > 0)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> In Stock
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i> Out of Stock
                                        </span>
                                    @endif
                                    <br>
                                    @if($product->is_active)
                                        <span class="badge bg-info mt-1">Active</span>
                                    @else
                                        <span class="badge bg-secondary mt-1">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted mb-0">No products found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection