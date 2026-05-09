@extends('layouts.app')

@section('title', $product->name . ' - FashionStore')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->images)
            <img src="{{ asset('storage/' . $product->images[0]) }}" class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
            @endif
        </div>
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">Brand: {{ $product->brand_name }}</p>
            <h3 class="text-primary">${{ number_format($product->price, 2) }}</h3>
            
            <div class="my-4">
                <label class="form-label fw-bold">Size:</label>
                <div class="d-flex gap-2">
                    @foreach($product->sizes as $size)
                    <div class="form-check">
                        <input class="form-check-input size-option" type="radio" name="size" value="{{ $size }}" id="size_{{ $size }}">
                        <label class="form-check-label" for="size_{{ $size }}">{{ $size }}</label>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="my-4">
                <label class="form-label fw-bold">Color:</label>
                <select class="form-select w-50" id="color">
                    <option value="{{ $product->color }}">{{ $product->color }}</option>
                </select>
            </div>
            
            <div class="my-4">
                <label class="form-label fw-bold">Quantity:</label>
                <input type="number" id="quantity" class="form-control w-25" value="1" min="1">
            </div>
            
            <button class="btn btn-primary btn-lg add-to-cart" data-id="{{ $product->id }}">
                <i class="fas fa-shopping-cart"></i> Add to Cart
            </button>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <h4>Description</h4>
            <p>{{ $product->description }}</p>
        </div>
    </div>
    
    @if($relatedProducts->count())
    <div class="row mt-5">
        <div class="col-12">
            <h4>Related Products</h4>
        </div>
        @foreach($relatedProducts as $related)
        <div class="col-md-3 col-6 mt-3">
            <div class="card border-0 shadow-sm">
                <img src="{{ $related->images ? asset('storage/' . $related->images[0]) : 'https://via.placeholder.com/150' }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                <div class="card-body text-center">
                    <h6>{{ $related->name }}</h6>
                    <p class="text-primary">${{ number_format($related->price, 2) }}</p>
                    <a href="{{ route('product.show', $related->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.querySelector('.add-to-cart').addEventListener('click', function() {
        const size = document.querySelector('input[name="size"]:checked');
        if(!size) { alert('Please select a size'); return; }
        
        fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ 
                product_id: this.dataset.id, 
                quantity: document.getElementById('quantity').value,
                size: size.value,
                color: document.getElementById('color').value
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) location.reload();
        });
    });
</script>
@endpush
@endsection