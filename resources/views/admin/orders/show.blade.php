@extends('admin.layouts.app')

@section('title', 'Order Details')
@section('header', 'Order Details: ' . $order->order_number)

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="table-card">
            <h5 class="mb-3">Customer Information</h5>
            <table class="table table-borderless">
                <tr><th>Name:</th><td>{{ $order->customer_name }}</td></tr>
                <tr><th>Email:</th><td>{{ $order->customer_email }}</td></tr>
                <tr><th>Phone:</th><td>{{ $order->customer_phone }}</td></tr>
                <tr><th>Address:</th><td>{{ $order->customer_address }}</td></tr>
                <tr><th>Order Status:</th>
                    <td>
                        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <select name="order_status" class="form-select d-inline w-auto" onchange="this.form.submit()">
                                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="table-card">
            <h5 class="mb-3">Order Summary</h5>
            <table class="table table-borderless">
                <tr><th>Order Date:</th><td>{{ $order->created_at->format('F d, Y h:i A') }}</td></tr>
                <tr><th>Payment Method:</th><td>Cash on Delivery</td></tr>
                <tr><th>Total Amount:</th><td><strong>${{ number_format($order->total_amount, 2) }}</strong></td></tr>
            </table>
        </div>
    </div>
</div>

<div class="table-card mt-4">
    <h5 class="mb-3">Order Items</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>
                        @if($item->product_image)
                            <img src="{{ asset('storage/' . $item->product_image) }}" width="50" height="50" style="object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/50" width="50">
                        @endif
                    </td>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->size ?? 'N/A' }}</td>
                    <td>{{ $item->color ?? 'N/A' }}</td>
                    <td>${{ number_format($item->product_price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->product_price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end">Total:</th>
                    <th>${{ number_format($order->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
</div>
@endsection