@extends('layouts.app')

@section('title', 'Checkout - FashionStore')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Checkout</h2>
    
    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Billing Details</h5>
                    <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                        @csrf
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror" required>
                                @error('customer_name') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="customer_email" class="form-control @error('customer_email') is-invalid @enderror" required>
                                @error('customer_email') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="customer_phone" class="form-control @error('customer_phone') is-invalid @enderror" required>
                                @error('customer_phone') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label class="form-label">Address *</label>
                                <textarea name="customer_address" class="form-control @error('customer_address') is-invalid @enderror" rows="3" required></textarea>
                                @error('customer_address') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="create_account" id="create_account" value="1">
                                    <label class="form-check-label" for="create_account">
                                        Create an account for faster checkout next time
                                    </label>
                                </div>
                            </div>
                            
                            <div id="passwordField" style="display: none;">
                                <div class="col-12 mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Your Order</h5>
                    
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                        <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                    @endforeach
                    
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total</strong>
                        <strong>${{ number_format($total, 2) }}</strong>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-truck"></i> Payment Method: <strong>Cash on Delivery</strong>
                    </div>
                    
                    <button type="submit" form="checkoutForm" class="btn btn-primary w-100 btn-lg">
                        Place Order (Cash on Delivery)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('create_account').addEventListener('change', function() {
        document.getElementById('passwordField').style.display = this.checked ? 'block' : 'none';
    });
</script>
@endpush
@endsection