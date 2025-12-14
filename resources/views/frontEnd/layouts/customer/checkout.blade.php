@extends('frontEnd.layouts.master') @section('title', 'Customer Checkout') @push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/select2.min.css') }}" />
<style>
    /* Prevent horizontal dragging/overflow on mobile detail page */
    html, body {
        overflow-x: hidden !important;
        -ms-touch-action: pan-y;
        touch-action: pan-y;
    }

    /* Ensure main containers don't cause horizontal overflow */
    .homeproduct, .main-details-page, .product-section, .details_slider, .indicator_thumb {
        max-width: 100% !important;
        box-sizing: border-box;
    }

    /* Make sure images can't exceed their container width (avoid overflow) */
    .details_slider img, .indicator_thumb img, .dimage_item img, .block__pic {
        max-width: 100% !important;
        height: auto !important;
        display: block;
    }

    /* If there is a bottom fixed menu, ensure it doesn't force horizontal scroll */
    .mobile-bottom-nav, .bottom-nav, .floating-home {
        max-width: 100% !important;
        left: 0 !important;
        right: 0 !important;
    }
</style>
@endpush @section('content')
<section class="chheckout-section">
    @php
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace(',', '', $subtotal);
        $subtotal = str_replace('.00', '', $subtotal);
        $shipping = Session::get('shipping') ? Session::get('shipping') : 0;
    @endphp
    <div class="container">
        <div class="row">
            <div class="col-sm-5 cus-order-2">
                <div class="checkout-shipping">
                    <form action="{{ route('customer.ordersave') }}" method="POST" data-parsley-validate="">
                        @csrf
                        <div class="card">
                           <div class="card-header">
                                <h6>আপনার অর্ডারটি কনফার্ম করতে তথ্যগুলো পূরণ করে <span style="color:#fe5200;">"অর্ডার করুন"</span> বাটন এ ক্লিক করুন</h6>
                                
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="name">আপনার নাম লিখুন *</label>
                                            <input type="text" id="name"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                value="{{ old('name') }}"
                                                required/>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- col-end -->
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="phone">আপনার নাম্বার লিখুন *</label>
                                            <input type="text" minlength="11" id="number" maxlength="11"
                                                pattern="0[0-9]+"
                                                title="please enter number only and 0 must first character"
                                                title="Please enter an 11-digit number." id="phone"
                                                class="form-control @error('phone') is-invalid @enderror" name="phone"
                                                value="{{ old('phone') }}"
                                                required/>
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- col-end -->
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="address">ঠিকানা লিখুন * জেলা,উপজেলা,থানা,পৌরসভা</label>
                                            <input type="address" id="address"
                                                class="form-control @error('address') is-invalid @enderror"
                                                name="address"
                                                value="{{ old('address') }}"
                                                required/>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group mb-3">
                                            <label for="area">ডেলিভারি চার্জ *</label>
                                            <select type="area" id="area"
                                                class="form-control @error('area') is-invalid @enderror" name="area"
                                                required>
                                                @foreach ($shippingcharge as $key => $value)
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- col-end -->

                                    <!-------------------->
                                    <!-- col-end -->
                                    <div class="col-sm-12">

                                        <div class="radio_payment">
                                            <label id="payment_method">পেমেন্ট মেথড</label>
                                            <div class="payment_option">
                                                
                                            </div>
                                        </div>
                                        <div class="payment-methods">
                                            
                                            <div class="form-check p_cash">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                id="inlineRadio1" value="Cash On Delivery" checked required />
                                                <label class="form-check-label" for="inlineRadio1">
                                                    Cash On Delivery
                                                </label>
                                            </div>
                                            @if($bkash_gateway)
                                            <div class="form-check p_bkash">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                id="inlineRadio2" value="bkash" required/>
                                                <label class="form-check-label" for="inlineRadio2">
                                                    Bkash
                                                </label>
                                            </div>
                                            @endif
                                            
                                            @if($shurjopay_gateway)
                                            <div class="form-check p_shurjo">
                                                <input class="form-check-input" type="radio" name="payment_method"
                                                id="inlineRadio3" value="shurjopay" required/>
                                                <label class="form-check-label" for="inlineRadio3">
                                                    Shurjopay
                                               </label>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-------------------->
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <button class="order_place" type="submit">অর্ডার করুন</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- card end -->

                    </form>
                </div>
            </div>
            <!-- col end -->
            <div class="col-sm-7 cust-order-1">
                <div class="cart_details table-responsive-sm">
                    <div class="card">
                        <div class="card-header">
                            <h5>অর্ডারের তথ্য</h5>
                        </div>
                        <div class="card-body cartlist">
                            <style>
                                .amount-text { white-space: nowrap; text-align: right; }
                                .table td, .table th { vertical-align: middle; }
                                .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
                            </style>
                            <div class="table-responsive">
                            <table class="cart_table table table-bordered table-striped text-center mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 15%;">ডিলিট</th>
                                        <th style="width: 30%;">প্রোডাক্ট</th>
                                        <th style="width: 12%;">সাইজ</th>
                                        <th class="d-none d-sm-table-cell" style="width: 12%;">কালার</th>
                                        <th style="width: 15%;">পরিমাণ</th>
                                        <th style="width: 16%;">মূল্য</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach (Cart::instance('shopping')->content() as $value)
                                        <tr>
                                            <td>
                                                <a class="cart_remove" data-id="{{ $value->rowId }}"><i
                                                        class="fas fa-trash text-danger"></i></a>
                                            </td>
                                            <td class="text-left">
                                                <a href="{{ route('product', $value->options->slug) }}"> <img
                                                        src="{{ asset($value->options->image) }}" />
                                                    {{ Str::limit($value->name, 20) }}</a>
                                            </td>
                                            <td>
                                                <strong>{{ $value->options->size_name ?? $value->options->product_size ?? '-' }}</strong>
                                            </td>
                                            <td class="d-none d-sm-table-cell">
                                                <strong>{{ $value->options->color_name ?? $value->options->product_color ?? '-' }}</strong>
                                            </td>
                                            <td class="cart_qty">
                                                <div class="qty-cart vcart-qty">
                                                    <div class="quantity">
                                                        <button class="minus cart_decrement"
                                                            data-id="{{ $value->rowId }}">-</button>
                                                        <input type="text" value="{{ $value->qty }}" readonly />
                                                        <button class="plus cart_increment"
                                                            data-id="{{ $value->rowId }}">+</button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="amount-text"><span class="alinur">৳ </span><strong>{{ $value->price }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                    
                                    <!-- Totals: use colspan so layout doesn't break -->
                                    <!-- Desktop totals (color column visible) -->
                                    <tr class="d-none d-sm-table-row">
                                        <th colspan="5" class="text-end px-4">মোট</th>
                                        <th class="amount-text"><span id="subtotal_amount">৳ {{ $subtotal }}</span></th>
                                    </tr>
                                    <tr class="d-none d-sm-table-row">
                                        <th colspan="5" class="text-end px-4">ডেলিভারি চার্জ</th>
                                        <th class="amount-text"><span id="shipping_amount">৳ {{ $shipping }}</span></th>
                                    </tr>
                                    <tr class="d-none d-sm-table-row">
                                        <th colspan="5" class="text-end px-4">সর্বমোট</th>
                                        <th class="amount-text"><span id="grand_total_amount">৳ {{ $subtotal + $shipping }}</span></th>
                                    </tr>

                                    <!-- Mobile totals (color column hidden) -->
                                    <tr class="d-table-row d-sm-none">
                                        <th colspan="4" class="text-end px-3">মোট</th>
                                        <th class="amount-text"><span id="subtotal_amount_m">৳ {{ $subtotal }}</span></th>
                                    </tr>
                                    <tr class="d-table-row d-sm-none">
                                        <th colspan="4" class="text-end px-3">ডেলিভারি চার্জ</th>
                                        <th class="amount-text"><span id="shipping_amount_m">৳ {{ $shipping }}</span></th>
                                    </tr>
                                    <tr class="d-table-row d-sm-none">
                                        <th colspan="4" class="text-end px-3">সর্বমোট</th>
                                        <th class="amount-text"><span id="grand_total_amount_m">৳ {{ $subtotal + $shipping }}</span></th>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                    </div>
                </div>
            </div>
            <!-- col end -->
        </div>
    </div>
</section>
@endsection @push('script')
<script src="{{ asset('public/frontEnd/') }}/js/parsley.min.js"></script>
<script src="{{ asset('public/frontEnd/') }}/js/form-validation.init.js"></script>
<script src="{{ asset('public/frontEnd/') }}/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $(".select2").select2();
    });
</script>
<script>
    $(document).ready(function() {
        $("#area").on("change", function() {
            var id = $(this).val();
            if (!id) {
                toastr.error('কোনো জেলা নির্বাচন করুন');
                return;
            }

            $.ajax({
                type: "GET",
                data: { id: id },
                url: "{{ route('shipping.charge') }}",
                dataType: "json",
                success: function(response) {
                    if (!response || !response.success) {
                        console.log('Invalid response:', response);
                        toastr.error('ডেলিভারি চার্জ আপডেট করতে পারলাম না');
                        return;
                    }

                    var shippingVal = parseInt(response.shipping) || 0;
                    var subtotalVal = parseInt(response.subtotal) || 0;
                    var totalVal = subtotalVal + shippingVal;

                    // Desktop totals আপডেট
                    $("#subtotal_amount").html('৳ ' + subtotalVal);
                    $("#shipping_amount").html('৳ ' + shippingVal);
                    $("#grand_total_amount").html('৳ ' + totalVal);
                    
                    // Mobile totals আপডেট
                    $("#subtotal_amount_m").html('৳ ' + subtotalVal);
                    $("#shipping_amount_m").html('৳ ' + shippingVal);
                    $("#grand_total_amount_m").html('৳ ' + totalVal);
                    
                    toastr.success('ডেলিভারি চার্জ আপডেট হয়েছে');
                    console.log('Shipping updated:', { subtotal: subtotalVal, shipping: shippingVal, total: totalVal });
                },
                error: function(xhr) {
                    console.error('Shipping charge AJAX failed', xhr);
                    toastr.error('ডেলিভারি চার্জ আপডেট ব্যর্থ হয়েছে');
                }
            });
        });
    });
</script>
<script>
    // Cart operations with aggressive protection
    (function() {
        var lastAction = 0;
        var debounceMs = 800;
        var processing = false;

        // Cart remove with one-time binding
        function bindRemove() {
            $(document).off('click', '.cart_remove');
            $('.cart_remove').off('click');

            $('.cart_remove').one('click', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();

                var now = Date.now();
                if (processing || now - lastAction < debounceMs) {
                    bindRemove();
                    return false;
                }
                lastAction = now;
                processing = true;

                var id = $(this).data('id');
                if (!id) {
                    toastr.error('Invalid item ID');
                    processing = false;
                    bindRemove();
                    return false;
                }

                $('.cart_remove, .cart_increment, .cart_decrement').prop('disabled', true);

                $.ajax({
                    type: "POST",
                    dataType: 'json',
                    data: { id: id },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: "{{ route('cart.remove') }}",
                    success: function(res) {
                        if (res.success || res.items !== undefined) {
                            toastr.success('Item removed');
                            location.reload();
                        } else {
                            toastr.error('Unable to remove');
                            $('.cart_remove, .cart_increment, .cart_decrement').prop('disabled', false);
                            processing = false;
                            bindRemove();
                        }
                    },
                    error: function() {
                        toastr.error('Unable to remove item. Try again.');
                        $('.cart_remove, .cart_increment, .cart_decrement').prop('disabled', false);
                        processing = false;
                        bindRemove();
                    },
                    timeout: 8000
                });
                return false;
            });
        }

        bindRemove();
    })();

    // Cart increment/decrement with aggressive debounce
    (function() {
        var lastAction = 0;
        var debounceMs = 800;

        function bindHandlers() {
            // Remove ALL existing handlers first
            $(document).off('click', '.cart_increment');
            $(document).off('click', '.cart_decrement');
            $('.cart_increment').off('click');
            $('.cart_decrement').off('click');

            // Bind new handlers
            $('.cart_increment').one('click', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                
                var now = Date.now();
                if (now - lastAction < debounceMs) {
                    bindHandlers();
                    return false;
                }
                lastAction = now;
                
                var id = $(this).data('id');
                if (!id) {
                    bindHandlers();
                    return false;
                }

                $('.cart_increment, .cart_decrement').prop('disabled', true);
                
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{ route('cart.increment') }}",
                    success: function() { location.reload(); },
                    error: function() {
                        toastr.error('Unable to update');
                        $('.cart_increment, .cart_decrement').prop('disabled', false);
                        bindHandlers();
                    },
                    timeout: 8000
                });
                return false;
            });

            $('.cart_decrement').one('click', function(e) {
                e.preventDefault();
                e.stopImmediatePropagation();
                
                var now = Date.now();
                if (now - lastAction < debounceMs) {
                    bindHandlers();
                    return false;
                }
                lastAction = now;
                
                var id = $(this).data('id');
                if (!id) {
                    bindHandlers();
                    return false;
                }

                $('.cart_increment, .cart_decrement').prop('disabled', true);
                
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "{{ route('cart.decrement') }}",
                    success: function() { location.reload(); },
                    error: function() {
                        toastr.error('Unable to update');
                        $('.cart_increment, .cart_decrement').prop('disabled', false);
                        bindHandlers();
                    },
                    timeout: 8000
                });
                return false;
            });
        }

        bindHandlers();
    })();
</script>
<script type = "text/javascript">
    dataLayer.push({ ecommerce: null });  // Clear the previous ecommerce object.
    dataLayer.push({
        event    : "view_cart",
        ecommerce: {
            items: [@foreach (Cart::instance('shopping')->content() as $cartInfo){
                item_name     : "{{$cartInfo->name}}",
                item_id       : "{{$cartInfo->id}}",
                price         : "{{$cartInfo->price}}",
                item_brand    : "{{$cartInfo->options->brand}}",
                item_category : "{{$cartInfo->options->category}}",
                item_size     : "{{$cartInfo->options->size}}",
                item_color     : "{{$cartInfo->options->color}}",
                currency      : "BDT",
                quantity      : {{$cartInfo->qty ?? 0}}
            },@endforeach]
        }
    });
</script>
<script type="text/javascript">
    // Clear the previous ecommerce object.
    dataLayer.push({ ecommerce: null });

    // Push the begin_checkout event to dataLayer.
    dataLayer.push({
        event: "begin_checkout",
        ecommerce: {
            items: [@foreach (Cart::instance('shopping')->content() as $cartInfo)
                {
                    item_name: "{{$cartInfo->name}}",
                    item_id: "{{$cartInfo->id}}",
                    price: "{{$cartInfo->price}}",
                    item_brand: "{{$cartInfo->options->brands}}",
                    item_category: "{{$cartInfo->options->category}}",
                    item_size: "{{$cartInfo->options->size}}",
                    item_color: "{{$cartInfo->options->color}}",
                    currency: "BDT",
                    quantity: {{$cartInfo->qty ?? 0}}
                },
            @endforeach]
        }
    });
</script>
@endpush
