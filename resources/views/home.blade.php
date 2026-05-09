@extends('layouts.app')

@section('title', 'Home - FashionStore')

@section('content')
    <!-- Hero Banner -->
    <section class="hero" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 80px 0;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white">
                    <h1 class="display-4 fw-bold">Welcome to StyleSpot</h1>
                    <p class="lead my-4">Discover the latest trends in fashion. Quality clothing, exclusive designs.</p>
                    <a href="{{ route('products') }}" class="btn btn-light btn-lg">Shop Now <i
                            class="fas fa-arrow-right ms-2"></i></a>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('asset/WhatsApp Image 2026-03-07 at 3.20.38 PM.jpeg') }}" alt="Fashion"
                        class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="categories py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Shop by <span style="color: #667eea;">Categories</span></h2>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm text-center p-4"
                        style="transition: transform 0.3s ease; cursor: pointer;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-tshirt fa-3x mb-3" style="color: #667eea;"></i>
                        <h5>Men's Fashion</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm text-center p-4"
                        style="transition: transform 0.3s ease; cursor: pointer;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-female fa-3x mb-3" style="color: #f06292;"></i>
                        <h5>Women's Fashion</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm text-center p-4"
                        style="transition: transform 0.3s ease; cursor: pointer;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-child fa-3x mb-3" style="color: #4caf50;"></i>
                        <h5>Kids Wear</h5>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="card border-0 shadow-sm text-center p-4"
                        style="transition: transform 0.3s ease; cursor: pointer;"
                        onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        <i class="fas fa-shoe-prints fa-3x mb-3" style="color: #ff9800;"></i>
                        <h5>Footwear</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Featured <span style="color: #667eea;">Products</span></h2>
            </div>
            <div class="row g-4">
                @forelse($featuredProducts as $product)
                    <div class="col-md-3 col-6">
                        <div class="card border-0 shadow-sm h-100">
                            <img src="{{ $product->images ? asset('storage/' . $product->images[0]) : 'https://via.placeholder.com/300' }}"
                                class="card-img-top" style="height: 250px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h6 style="color: #667eea;">{{ $product->name }}</h6>
                                <p class="fw-bold" style="color: #667eea;">${{ number_format($product->price, 2) }}</p>
                                <button class="btn btn-sm add-to-cart"
                                    style="background-color: #667eea; color: white; border-color: #667eea;"
                                    data-id="{{ $product->id }}">
                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">No products available.</div>
                @endforelse
            </div>
        </div>
    </section>

    @push('scripts')
        <script>
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', function () {
                    fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ product_id: this.dataset.id, quantity: 1 })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) location.reload();
                        });
                });
            });
        </script>
    @endpush
@endsection