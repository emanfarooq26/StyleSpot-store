@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('header', 'Edit Product')

@section('content')
<div class="table-card">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Brand Name *</label>
                <input type="text" name="brand_name" class="form-control @error('brand_name') is-invalid @enderror" value="{{ old('brand_name', $product->brand_name) }}" required>
                @error('brand_name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name *</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category', $product->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('category') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Color *</label>
                <select name="color" class="form-select @error('color') is-invalid @enderror" required>
                    <option value="">Select Color</option>
                    @foreach($colors as $col)
                    <option value="{{ $col }}" {{ old('color', $product->color) == $col ? 'selected' : '' }}>{{ $col }}</option>
                    @endforeach
                </select>
                @error('color') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Sizes (Check all that apply) *</label>
                <div class="row">
                    @foreach($sizesOptions as $size)
                    <div class="col-md-2 col-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="sizes[]" value="{{ $size }}" id="size_{{ $size }}" {{ in_array($size, old('sizes', $product->sizes ?? [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="size_{{ $size }}">{{ $size }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
                @error('sizes') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Description *</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Price *</label>
                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                @error('price') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Current Images</label>
                <div class="row">
                    @if($product->images)
                        @foreach($product->images as $image)
                        <div class="col-md-3">
                            <img src="{{ asset('storage/' . $image) }}" class="img-fluid rounded" style="height: 80px; object-fit: cover;">
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
            
            <div class="col-md-12 mb-3">
                <label class="form-label">Upload New Images (Optional)</label>
                <input type="file" name="images[]" class="form-control @error('images') is-invalid @enderror" multiple accept="image/*">
                <small class="text-muted">Upload new images to replace existing ones. Leave empty to keep current images.</small>
                @error('images') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="mt-3">
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection