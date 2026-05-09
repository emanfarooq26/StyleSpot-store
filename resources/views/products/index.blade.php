@extends('layouts.app')

@section('title', 'All Products - FashionStore')

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Filter Products</h5>
                        <form method="GET" action="{{ route('products') }}">
                            <div class="mb-3">
                                <label class="form-label">Search</label>
                                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                    placeholder="Search products...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                            <a href="{{ route('products') }}" class="btn btn-outline-secondary w-100 mt-2">Reset</a>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-md-9">
                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-md-4 col-6">
                            <div class="card border-0 shadow-sm h-100">
                                <img src="{{ $product->images ? asset('storage/' . $product->images[0]) : 'https://via.placeholder.com/300' }}"
                                    class="card-img-top" style="height: 200px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <h6 class="card-title" style="color: #667eea;">{{ $product->name }}</h6>
                                    <p class="small" style="color: #667eea;">{{ $product->brand_name }}</p>
                                    <p class="fw-bold" style="color: #667eea;">${{ number_format($product->price, 2) }}</p>
                                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-sm"
                                        style="background-color: #667eea; color: white; border-color: #667eea;">View Details</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <h4>No products found!</h4>
                        </div>
                    @endforelse
                </div>

                <div class="mt-5">
                    {{ $products->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection