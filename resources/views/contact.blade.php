@extends('layouts.app')

@section('title', 'Contact Us - FashionStore')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="text-center mb-5">
                <h2>Contact Us</h2>
                <p class="text-muted">Have questions? We'd love to hear from you!</p>
            </div>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="5" required>{{ old('message') }}</textarea>
                            @error('message') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">Send Message</button>
                    </form>
                </div>
            </div>
            
            <div class="row mt-5 text-center">
                <div class="col-md-4">
                    <i class="fas fa-map-marker-alt fa-2x text-primary mb-3"></i>
                    <h6>Address</h6>
                    <p class="text-muted">123 Fashion Street, NY 10001</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-phone fa-2x text-primary mb-3"></i>
                    <h6>Phone</h6>
                    <p class="text-muted">+1 234 567 890</p>
                </div>
                <div class="col-md-4">
                    <i class="fas fa-envelope fa-2x text-primary mb-3"></i>
                    <h6>Email</h6>
                    <p class="text-muted">info@fashionstore.com</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection