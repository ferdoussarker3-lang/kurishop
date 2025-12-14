@extends('frontEnd.layouts.master')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">📦 Track Your Order</h2>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('customer.tracking') }}">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="invoice_id" class="form-label">Invoice ID</label>
                                <input type="text" class="form-control" id="invoice_id" name="invoice_id" 
                                    placeholder="e.g., 2512-001" value="{{ request('invoice_id') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                    placeholder="Your phone number" value="{{ request('phone') }}" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3 w-100">
                            <i class="fas fa-search"></i> Track Order
                        </button>
                    </form>
                </div>
            </div>

            @if(isset($orders) && $orders->count() > 0)
                <div class="row">
                    @foreach($orders as $order)
                        <div class="col-12 mb-4">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Order #{{ $order->invoice_id }}</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <p><strong>Order Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                                            <p><strong>Status:</strong> 
                                                <span class="badge bg-{{ $order->status->color ?? 'secondary' }}">
                                                    {{ $order->status->name ?? 'Unknown' }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Amount:</strong> <strong>৳{{ $order->amount }}</strong></p>
                                            <p><strong>Payment Status:</strong> 
                                                @if($order->payment)
                                                    <span class="badge bg-{{ $order->payment->payment_status === 'paid' ? 'success' : 'warning' }}">
                                                        {{ ucfirst($order->payment->payment_status) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">Pending</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Shipping Info -->
                                    @if($order->shipping)
                                        <hr>
                                        <h6>📍 Shipping Information</h6>
                                        <p class="mb-1"><strong>Name:</strong> {{ $order->shipping->name }}</p>
                                        <p class="mb-1"><strong>Phone:</strong> {{ $order->shipping->phone }}</p>
                                        <p class="mb-1"><strong>Address:</strong> {{ $order->shipping->address }}</p>
                                        <p class="mb-1"><strong>Area:</strong> {{ $order->shipping->area }}</p>
                                    @endif

                                    <!-- Steadfast Tracking -->
                                    @if($order->shipping_provider === 'steadfast' && $order->steadfast_tracking_code)
                                        <hr>
                                        <h6>🚚 Courier Information (Steadfast)</h6>
                                        <p class="mb-1"><strong>Consignment ID:</strong> 
                                            <code>{{ $order->steadfast_consignment_id }}</code>
                                        </p>
                                        <p class="mb-1"><strong>Tracking Code:</strong> 
                                            <code>{{ $order->steadfast_tracking_code }}</code>
                                        </p>
                                        <p class="mb-3">
                                            <a href="https://portal.steadfast.com.bd/tracking/{{ $order->steadfast_tracking_code }}" 
                                                target="_blank" class="btn btn-sm btn-info">
                                                <i class="fas fa-external-link-alt"></i> Track on Steadfast
                                            </a>
                                        </p>
                                    @endif

                                    <!-- Order Items -->
                                    <hr>
                                    <h6>📦 Order Items</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Product</th>
                                                    <th style="width: 80px;">Qty</th>
                                                    <th style="width: 100px;">Price</th>
                                                    <th style="width: 100px;">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($order->orderdetails as $detail)
                                                    <tr>
                                                        <td>
                                                            {{ $detail->product_name }}
                                                            @if($detail->size_name)
                                                                <br><small class="text-muted">Size: {{ $detail->size_name }}</small>
                                                            @endif
                                                            @if($detail->color_name)
                                                                <br><small class="text-muted">Color: {{ $detail->color_name }}</small>
                                                            @endif
                                                        </td>
                                                        <td>{{ $detail->qty }}</td>
                                                        <td>৳{{ $detail->sale_price }}</td>
                                                        <td>৳{{ $detail->qty * $detail->sale_price }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Summary -->
                                    <div class="row mt-3 justify-content-end">
                                        <div class="col-md-4">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Subtotal:</span>
                                                <span>৳{{ $order->amount - $order->shipping_charge + ($order->discount ?? 0) }}</span>
                                            </div>
                                            @if($order->discount)
                                                <div class="d-flex justify-content-between mb-2 text-success">
                                                    <span>Discount:</span>
                                                    <span>-৳{{ $order->discount }}</span>
                                                </div>
                                            @endif
                                            <div class="d-flex justify-content-between mb-2">
                                                <span>Shipping:</span>
                                                <span>৳{{ $order->shipping_charge }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between fw-bold border-top pt-2">
                                                <span>Total:</span>
                                                <span>৳{{ $order->amount }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @elseif(request()->has('invoice_id') && request()->has('phone'))
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> No order found with the provided information. Please check your Invoice ID and phone number.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
