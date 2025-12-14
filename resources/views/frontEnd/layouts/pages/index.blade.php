@extends('frontEnd.layouts.master') 
@section('title', 'Home') 

@push('seo')
<meta name="app-url" content="" />
<meta name="robots" content="index, follow" />
<meta name="description" content="" />
<meta name="keywords" content="" />

<!-- Open Graph data -->
<meta property="og:title" content="" />
<meta property="og:type" content="website" />
<meta property="og:url" content="" />
<meta property="og:image" content="{{ asset(optional($generalsetting)->white_logo ?: 'images/no-image-found.png') }}" />
<meta property="og:description" content="" />
@endpush 

@push('css')
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.carousel.min.css') }}" />
<link rel="stylesheet" href="{{ asset('public/frontEnd/css/owl.theme.default.min.css') }}" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.css" rel="stylesheet" />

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

<style>
    /* hotdeal right countdown style */
    .hotdeal-countdown {
        display: inline-block;
        text-align: center;
        min-width: 190px;
    }
    
    #hotdeal_countdown {
        font-weight: 600;
        font-size: 14px;
        color: #ff5a00; /* প্রয়োজনে রং পরিবর্তন করুন */
    }

    /* small boxes for days/hours/mins/secs */
    .hotdeal-countdown .sd {
        display: inline-block;
        margin: 0 4px;
        text-align: center;
    }
    
    .hotdeal-countdown .sd .n { 
        display: block; 
        font-size: 16px; 
        font-weight: 700; 
        color: #222; 
    }
    
    .hotdeal-countdown .sd .t { 
        display: block; 
        font-size: 11px; 
        color: #666; 
    }

    /* ===== HOT DEAL প্রাইস কালার (same as category) ===== */
    .product_slider .pro_price,
    .product_slider .pro_price p,
    .product_slider .pro_price span {
        color: #FE5200 !important;
    }

    .product_slider .pro_price .new-price {
        color: #FE5200 !important;
        font-weight: 600;
    }

    .product_slider .pro_price del {
        color: #999 !important;
        text-decoration: line-through;
    }

    .product_slider .pro_price del.old-price-nv {
        color: #0000FF !important;
    }

    /* ===== CATEGORY প্রাইস কালার (existing) ===== */
    .product_sliders .pro_price,
    .product_sliders .pro_price p,
    .product_sliders .pro_price span {
        color: #FE5200 !important;
    }
    
    /* ===== MOBILE GRID প্রাইস কালার (match category/hotdeal) ===== */
    .product_grid_mobile .pro_price,
    .product_grid_mobile .pro_price p,
    .product_grid_mobile .pro_price span {
        color: #FE5200 !important;
    }

    .product_grid_mobile .pro_price .new-price {
        color: #FE5200 !important;
        font-weight: 600;
    }

    .product_grid_mobile .pro_price del {
        color: #999 !important;
        text-decoration: line-through;
    }

    .product_grid_mobile .pro_price del.old-price-nv {
        color: #0000FF !important;
    }
    /* Force display and positioning for mobile badges and buttons */
    .product_grid_mobile .product_item_inner { position: relative !important; }
    .product_grid_mobile .sale-badge { display: block !important; top: 8px !important; right: 8px !important; }
    .product_grid_mobile .sale-badge-box { --sale-badge-width: 38px; width: var(--sale-badge-width); height: var(--sale-badge-width); }
    .product_grid_mobile .pro_btn { display: block !important; margin-top: 8px; text-align: center; }
    .product_grid_mobile .pro_btn .btn { font-size: 13px; padding: 6px 10px; }
    /* Make order button in mobile grid match desktop .cart_btn.order_button style */
    .product_grid_mobile .cart_btn.order_button a,
    .product_grid_mobile .cart_btn.order_button button {
        background: #fe5200 !important;
        color: #fff !important;
        padding: 6px 0 !important;
        font-size: 16px !important;
        text-transform: uppercase !important;
        display: block !important;
        width: 100% !important;
        transition: all .25s ease !important;
        border: none !important;
        border-radius: 30px !important;
    }

    /* ensure the visible new-price gets the orange color explicitly */
    .product_sliders .pro_price .new-price {
        color: #FE5200 !important;
        font-weight: 600;
    }
    
    /* default old price color (struck) */
    .product_sliders .pro_price del {
        color: #999 !important;
        text-decoration: line-through;
    }

    /* non-variant products with discount: make old price blue */
    .product_sliders .pro_price del.old-price-nv {
        color: #0000FF !important;
    }

    /* Trust bar below hero */
    .trust-bar {
        background: #f7fbff;
        border: 1px solid #e0eefc;
        border-radius: 10px;
        padding: 14px 0;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 10px 14px;
        align-items: center;
        box-shadow: 0 6px 18px rgba(0,0,0,0.05);
        margin: 10px 0;
    }
    .trust-bar-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f4876;
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
    }
    .trust-bar-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #00c853, #20e07a);
        color: #fff;
        display: grid;
        place-items: center;
        font-size: 14px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,200,83,0.25);
    }

    /* Section spacing + title alignment */
    .homeproduct { padding: 35px 0 28px; }
    .sec_title { margin-bottom: 16px; }
    .section-title-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
    .section-title-name { font-weight: 700; }
    .section-title-action { font-size: 14px; color: #fe5200; font-weight: 600; }

    /* Card hover polish (optional subtle) */
    .product_item_inner { transition: transform .2s ease, box-shadow .2s ease; }
    .product_item_inner:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }

    /* Mobile tweaks */
    @media (max-width: 767px) {
        .trust-bar { grid-template-columns: repeat(2, minmax(0,1fr)); padding: 12px 14px; gap: 8px 10px; }
        .trust-bar-item { font-size: 13px; }
        .homeproduct { padding: 28px 0 22px; }
    }
</style>
@endpush 

@section('content')

<section class="slider-section">
    <div class="container">
        <div class="row">
            {{-- sidebar omitted --}}
            <div class="col-sm-12">
                <div class="home-slider-container">
                    <div class="main_slider owl-carousel">
                        @foreach ($sliders as $key => $value)
                            <div class="slider-item">
                                @php 
                                    $bannerLink = $value->link ?? null;
                                    $isFirstSlide = ($key === 0);
                                @endphp
                                @if($bannerLink)
                                    <a href="{{ $bannerLink }}" aria-label="Banner {{ $key + 1 }}">
                                        <img 
                                            src="{{ asset(optional($value)->image ?: 'images/no-image-found.png') }}" 
                                            alt="Banner {{ $key + 1 }}" 
                                            width="1200" 
                                            height="500"
                                            @if($isFirstSlide)
                                                fetchpriority="high" 
                                                loading="eager"
                                            @else
                                                loading="lazy"
                                            @endif
                                        />
                                    </a>
                                @else
                                    <img 
                                        src="{{ asset(optional($value)->image ?: 'images/no-image-found.png') }}" 
                                        alt="Banner {{ $key + 1 }}" 
                                        width="1200" 
                                        height="500"
                                        @if($isFirstSlide)
                                            fetchpriority="high" 
                                            loading="eager"
                                        @else
                                            loading="lazy"
                                        @endif
                                    />
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Trust / USP Bar --}}
<section class="homeproduct" style="padding-top: 10px; padding-bottom: 10px; margin: 0;">
    <div class="container">
        <div class="trust-bar">
            <div class="trust-bar-item"><span class="trust-bar-icon">✔</span> Cash on Delivery</div>
            <div class="trust-bar-item"><span class="trust-bar-icon">✔</span> 7 Days Replacement</div>
            <div class="trust-bar-item"><span class="trust-bar-icon">✔</span> Fast Delivery</div>
            <div class="trust-bar-item"><span class="trust-bar-icon">✔</span> 100% Genuine Product</div>
        </div>
    </div>
</section>

<section class="homeproduct" style="padding: 0 0 10px 0; margin: 10px 0;">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner">
                            <div class="">
                                <span class="section-title-name"> Top Categories </span>
                            </div>
                        </div>
                    </h3>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="topcategory">
                    @foreach ($menucategories as $key => $value)
                        <div class="cat_item">
                            <div class="cat_img">
                                <a href="{{ route('category', $value->slug) }}">
                                    <img src="{{ asset(optional($value)->image ?: 'images/no-image-found.png') }}" alt="" />
                                </a>
                            </div>
                            <div class="cat_name">
                                <a href="{{ route('category', $value->slug) }}">
                                    {{ $value->name }}
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= Hot Deal Section ================= --}}
@if(isset($hotdeal_top) && $hotdeal_top->count())
<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <div class="timer_inner d-flex align-items-center justify-content-between" style="width:100%;">
                            <div>
                                <span class="section-title-name"> Hot Deal </span>
                            </div>

                            <div class="d-flex align-items-center">
                                <!-- existing offer timer only -->
                                <div class="me-3">
                                    <div class="offer_timer" id="simple_timer"></div>
                                </div>
                            </div>
                        </div>
                    </h3>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="product_slider owl-carousel">
                    @foreach ($hotdeal_top as $key => $value)
                        <div class="product_item wist_item">
                            <div class="product_item_inner">

                                {{-- discount calc (safe) --}}
                                @php
                                    // determine display prices (prefer price_min if exists)
                                    $displayMin = $value->price_min ?? $value->new_price ?? 0;
                                    $displayMax = $value->price_max ?? null;

                                    $old = isset($value->old_price) && is_numeric($value->old_price) ? (float) $value->old_price : 0;
                                    $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;

                                    $discount = 0;
                                    if ($old > 0 && $old > $newForDiscount) {
                                        $discount = (($old - $newForDiscount) * 100) / $old;
                                    }
                                @endphp

                                @if($discount > 0)
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p>{{ number_format($discount, 0) }}%</p>
                                                ছাড়
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="pro_img">
                                    <a href="{{ route('product', $value->slug) }}">
                                        <img src="{{ asset(optional(optional($value)->image)->image ?: 'images/no-image-found.png') }}"
                                            alt="{{ $value->name }}" loading="lazy" width="300" height="300" />
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 80) }}</a>
                                    </div>
                                    <div class="pro_price">
                                        {{-- use price partial which shows min/max and formatting --}}
                                        @include('frontEnd.partials.price', ['product' => $value])
                                    </div>
                                </div>
                            </div>

                            @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a href="{{ route('product', $value->slug) }}" class="addcartbutton">অর্ডার করুন </a>
                                    </div>
                                </div>
                           @else
                                <div class="pro_btn">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $value->id }}" />
                                        <input type="hidden" name="qty" value="1" />
                                        <input type="hidden" name="order_now" value="1" />
                                        <button type="submit">অর্ডার করুন</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

          <div class="col-sm-12 d-flex justify-content-center" style="margin-top:5px;">
    <a href="{{ route('hotdeals') }}" class="view_more_btn" style="display:inline-block;">View More</a>
</div>
        </div>
    </div>
</section>
@endif
{{-- =============== End Hot Deal Section =============== --}}

@if(isset($trendingProducts) && $trendingProducts->count())
<section class="homeproduct" style="padding-top: 10px;">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <span class="section-title-name">Trending Now</span>
                        <a class="section-title-action" href="{{ route('hotdeals') }}">View All →</a>
                    </h3>
                </div>
            </div>
            <div class="col-sm-12">
                {{-- Mobile grid --}}
                <div class="product_grid_mobile d-block d-sm-none">
                    <div class="row">
                        @foreach($trendingProducts->take(4) as $tkey => $tvalue)
                            <div class="col-6">
                                <div class="product_item wist_item">
                                    <div class="product_item_inner">
                                        @php
                                            $displayMin = $tvalue->price_min ?? $tvalue->new_price ?? 0;
                                            $old = isset($tvalue->old_price) && is_numeric($tvalue->old_price) ? (float) $tvalue->old_price : 0;
                                            $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;
                                            $discount = ($old > 0 && $old > $newForDiscount)
                                                ? (($old - $newForDiscount) * 100) / $old
                                                : 0;
                                        @endphp

                                        @if($discount > 0)
                                            <div class="sale-badge">
                                                <div class="sale-badge-inner">
                                                    <div class="sale-badge-box">
                                                        <span class="sale-badge-text">
                                                            <p>{{ number_format($discount, 0) }}%</p>
                                                            ছাড়
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="pro_img">
                                            <a href="{{ route('product', $tvalue->slug) }}">
                                                <img src="{{ asset(optional(optional($tvalue)->image)->image ?: 'images/no-image-found.png') }}" alt="{{ $tvalue->name ?? '' }}" loading="lazy" width="300" height="300" />
                                            </a>
                                        </div>
                                        <div class="pro_des">
                                            <div class="pro_name">
                                                <a href="{{ route('product', $tvalue->slug) }}">{{ Str::limit($tvalue->name, 40) }}</a>
                                            </div>
                                            <div class="pro_price">
                                                @include('frontEnd.partials.price', ['product' => $tvalue])
                                            </div>
                                        </div>

                                        @if (!$tvalue->prosizes->isEmpty() || !$tvalue->procolors->isEmpty())
                                            <div class="pro_btn text-center mt-2">
                                                <div class="cart_btn order_button">
                                                    <a href="{{ route('product', $tvalue->slug) }}">দেখুন</a>
                                                </div>
                                            </div>
                                        @else
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <div class="pro_btn text-center mt-2">
                                                    <div class="cart_btn order_button">
                                                        <input type="hidden" name="id" value="{{ $tvalue->id }}" />
                                                        <input type="hidden" name="qty" value="1" />
                                                        <input type="hidden" name="order_now" value="1" />
                                                        <button type="submit">কার্টে যোগ করুন</button>
                                                    </div>
                                                </div>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Desktop slider --}}
                <div class="product_sliders owl-carousel d-none d-sm-block">
                    @foreach ($trendingProducts as $tkey => $tvalue)
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                @php
                                    $displayMin = $tvalue->price_min ?? $tvalue->new_price ?? 0;
                                    $displayMax = $tvalue->price_max ?? null;
                                    $old = isset($tvalue->old_price) && is_numeric($tvalue->old_price) ? (float) $tvalue->old_price : 0;
                                    $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;
                                    $discount = ($old > 0 && $old > $newForDiscount)
                                        ? (($old - $newForDiscount) * 100) / $old
                                        : 0;
                                @endphp

                                @if($discount > 0)
                                    <div class="sale-badge">
                                        <div class="sale-badge-inner">
                                            <div class="sale-badge-box">
                                                <span class="sale-badge-text">
                                                    <p>{{ number_format($discount, 0) }}%</p>
                                                    ছাড়
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="pro_img">
                                    <a href="{{ route('product', $tvalue->slug) }}">
                                        <img src="{{ asset(optional(optional($tvalue)->image)->image ?: 'images/no-image-found.png') }}"
                                            alt="{{ $tvalue->name }}" loading="lazy" width="300" height="300" />
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="{{ route('product', $tvalue->slug) }}">{{ Str::limit($tvalue->name, 80) }}</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            @include('frontEnd.partials.price', ['product' => $tvalue])
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if (!$tvalue->prosizes->isEmpty() || !$tvalue->procolors->isEmpty())
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a href="{{ route('product', $tvalue->slug) }}" class="addcartbutton">অর্ডার করুন </a>
                                    </div>
                                </div>
                            @else
                                <div class="pro_btn">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $tvalue->id }}" />
                                        <input type="hidden" name="qty" value="1" />
                                        <input type="hidden" name="order_now" value="1" />
                                        <button type="submit">অর্ডার করুন</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

@foreach ($homeproducts as $homecat)
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="sec_title">
                        <h3 class="section-title-header">
                            <span class="section-title-name">{{ $homecat->name }}</span>
                        </h3>
                    </div>
                </div>
                <div class="col-sm-12">
                    {{-- Mobile grid: show 2 columns x 2 rows (first 4 products) --}}
                    <div class="product_grid_mobile d-block d-sm-none">
                        <div class="row">
                            @foreach($homecat->products->take(4) as $mkey => $mvalue)
                                <div class="col-6">
                                    <div class="product_item wist_item">
                                        <div class="product_item_inner">

                                            {{-- discount calc for mobile grid (same logic as desktop) --}}
                                            @php
                                                $displayMin = $mvalue->price_min ?? $mvalue->new_price ?? 0;
                                                $old = isset($mvalue->old_price) && is_numeric($mvalue->old_price) ? (float) $mvalue->old_price : 0;
                                                $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;
                                                $discount = 0;
                                                if ($old > 0 && $old > $newForDiscount) {
                                                    $discount = (($old - $newForDiscount) * 100) / $old;
                                                }
                                            @endphp

                                            @if($discount > 0)
                                            <div class="sale-badge">
                                                <div class="sale-badge-inner">
                                                    <div class="sale-badge-box">
                                                        <span class="sale-badge-text">
                                                            <p>{{ number_format($discount, 0) }}%</p>
                                                            ছাড়
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif

                                            <div class="pro_img">
                                                <a href="{{ route('product', $mvalue->slug) }}">
                                                    <img src="{{ asset(optional(optional($mvalue)->image)->image ?: 'images/no-image-found.png') }}" alt="{{ $mvalue->name ?? '' }}" loading="lazy" width="300" height="300" />
                                                </a>
                                            </div>
                                            <div class="pro_des">
                                                <div class="pro_name">
                                                    <a href="{{ route('product', $mvalue->slug) }}">{{ Str::limit($mvalue->name, 40) }}</a>
                                                </div>
                                                <div class="pro_price">
                                                    @include('frontEnd.partials.price', ['product' => $mvalue])
                                                </div>
                                            </div>

                                            {{-- order button: variant -> product page, non-variant -> quick add form --}}
                                            @if (!$mvalue->prosizes->isEmpty() || !$mvalue->procolors->isEmpty())
                                                <div class="pro_btn text-center mt-2">
                                                    <div class="cart_btn order_button">
                                                        <a href="{{ route('product', $mvalue->slug) }}" class="addcartbutton">অর্ডার করুন</a>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="pro_btn text-center mt-2">
                                                    <form action="{{ route('cart.store') }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="id" value="{{ $mvalue->id }}" />
                                                        <input type="hidden" name="qty" value="1" />
                                                        <input type="hidden" name="order_now" value="1" />
                                                        <button type="submit" class="btn btn-sm btn-primary">অর্ডার করুন</button>
                                                    </form>
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Desktop / tablet carousel (hidden on extra-small screens) --}}
                    <div class="product_sliders owl-carousel d-none d-sm-block">
                        @foreach ($homecat->products as $key => $value)
                           <div class="product_item wist_item">
                            <div class="product_item_inner">

                                @php
                                    $displayMin = $value->price_min ?? $value->new_price ?? 0;
                                    $displayMax = $value->price_max ?? null;

                                    $old = isset($value->old_price) && is_numeric($value->old_price) ? (float) $value->old_price : 0;
                                    $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;

                                    $discount = 0;
                                    if ($old > 0 && $old > $newForDiscount) {
                                        $discount = (($old - $newForDiscount) * 100) / $old;
                                    }
                                @endphp

                                @if($discount > 0)
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p>{{ number_format($discount, 0) }}%</p>
                                                ছাড়
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="pro_img">
                                    <a href="{{ route('product', $value->slug) }}">
                                        <img src="{{ asset(optional(optional($value)->image)->image ?: 'images/no-image-found.png') }}"
                                            alt="{{ $value->name }}" loading="lazy" width="300" height="300" />
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="{{ route('product', $value->slug) }}">{{ Str::limit($value->name, 80) }}</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            @include('frontEnd.partials.price', ['product' => $value])
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if (!$value->prosizes->isEmpty() || !$value->procolors->isEmpty())
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a href="{{ route('product', $value->slug) }}" class="addcartbutton">অর্ডার করুন </a>
                                    </div>
                                </div>
                            @else
                                <div class="pro_btn">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $value->id }}" />
                                        <input type="hidden" name="qty" value="1" />
                                        <input type="hidden" name="order_now" value="1" />
                                        <button type="submit">অর্ডার করুন</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="show_more_btn">
                        <a href="{{ route('category', $homecat->slug) }}" class="view_more_btn">View More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endforeach

{{-- ================= All Products Section ================= --}}
<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="sec_title">
                    <h3 class="section-title-header">
                        <span class="section-title-name">All Products</span>
                    </h3>
                </div>
            </div>
            <div class="col-sm-12">
                {{-- Mobile grid (match category-section look) --}}
                <div class="product_grid_mobile d-block d-sm-none">
                    <div class="row">
                        @foreach($allproducts->take(4) as $pkey => $pvalue)
                            <div class="col-6">
                                <div class="product_item wist_item">
                                    <div class="product_item_inner">
                                        @php
                                            $displayMin = $pvalue->price_min ?? $pvalue->new_price ?? 0;
                                            $old = isset($pvalue->old_price) && is_numeric($pvalue->old_price) ? (float) $pvalue->old_price : 0;
                                            $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;
                                            $discount = 0;
                                            if ($old > 0 && $old > $newForDiscount) {
                                                $discount = (($old - $newForDiscount) * 100) / $old;
                                            }
                                        @endphp

                                        @if($discount > 0)
                                            <div class="sale-badge">
                                                <div class="sale-badge-inner">
                                                    <div class="sale-badge-box">
                                                        <span class="sale-badge-text">
                                                            <p>{{ number_format($discount, 0) }}%</p>
                                                            ছাড়
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="pro_img">
                                            <a href="{{ route('product', $pvalue->slug) }}">
                                                <img src="{{ asset(optional(optional($pvalue)->image)->image ?: 'images/no-image-found.png') }}" alt="{{ $pvalue->name ?? '' }}" loading="lazy" width="300" height="300" />
                                            </a>
                                        </div>
                                        <div class="pro_des">
                                            <div class="pro_name">
                                                <a href="{{ route('product', $pvalue->slug) }}">{{ Str::limit($pvalue->name, 40) }}</a>
                                            </div>
                                            <div class="pro_price">
                                                @include('frontEnd.partials.price', ['product' => $pvalue])
                                            </div>
                                        </div>

                                        @if (!$pvalue->prosizes->isEmpty() || !$pvalue->procolors->isEmpty())
                                            <div class="pro_btn text-center mt-2">
                                                <div class="cart_btn order_button">
                                                    <a href="{{ route('product', $pvalue->slug) }}">দেখুন</a>
                                                </div>
                                            </div>
                                        @else
                                            <form action="{{ route('cart.store') }}" method="POST">
                                                @csrf
                                                <div class="pro_btn text-center mt-2">
                                                    <div class="cart_btn order_button">
                                                        <input type="hidden" name="id" value="{{ $pvalue->id }}" />
                                                        <input type="hidden" name="qty" value="1" />
                                                        <input type="hidden" name="order_now" value="1" />
                                                        <button type="submit">কার্টে যোগ করুন</button>
                                                    </div>
                                                </div>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Desktop slider: same style as category sections --}}
                <div class="product_sliders owl-carousel d-none d-sm-block">
                    @foreach ($allproducts as $pkey => $pvalue)
                        <div class="product_item wist_item">
                            <div class="product_item_inner">
                                @php
                                    $displayMin = $pvalue->price_min ?? $pvalue->new_price ?? 0;
                                    $displayMax = $pvalue->price_max ?? null;
                                    $old = isset($pvalue->old_price) && is_numeric($pvalue->old_price) ? (float) $pvalue->old_price : 0;
                                    $newForDiscount = is_numeric($displayMin) ? (float) $displayMin : 0;
                                    $discount = 0;
                                    if ($old > 0 && $old > $newForDiscount) {
                                        $discount = (($old - $newForDiscount) * 100) / $old;
                                    }
                                @endphp

                                @if($discount > 0)
                                    <div class="sale-badge">
                                        <div class="sale-badge-inner">
                                            <div class="sale-badge-box">
                                                <span class="sale-badge-text">
                                                    <p>{{ number_format($discount, 0) }}%</p>
                                                    ছাড়
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="pro_img">
                                    <a href="{{ route('product', $pvalue->slug) }}">
                                        <img src="{{ asset(optional(optional($pvalue)->image)->image ?: 'images/no-image-found.png') }}"
                                            alt="{{ $pvalue->name }}" loading="lazy" width="300" height="300" />
                                    </a>
                                </div>
                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="{{ route('product', $pvalue->slug) }}">{{ Str::limit($pvalue->name, 80) }}</a>
                                    </div>
                                    <div class="pro_price">
                                        <p>
                                            @include('frontEnd.partials.price', ['product' => $pvalue])
                                        </p>
                                    </div>
                                </div>
                            </div>

                            @if (!$pvalue->prosizes->isEmpty() || !$pvalue->procolors->isEmpty())
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a href="{{ route('product', $pvalue->slug) }}" class="addcartbutton">অর্ডার করুন </a>
                                    </div>
                                </div>
                            @else
                                <div class="pro_btn">
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $pvalue->id }}" />
                                        <input type="hidden" name="qty" value="1" />
                                        <input type="hidden" name="order_now" value="1" />
                                        <button type="submit">অর্ডার করুন</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
{{-- =============== End All Products Section =============== --}}

@endsection 

@push('script')
<script src="{{ asset('public/frontEnd/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('public/frontEnd/js/jquery.syotimer.min.js') }}"></script>

<script>
    (function($){
        $(document).ready(function(){

            // ----- existing simple_timer init (if you use it) -----
            if ($("#simple_timer").length && typeof $.fn.syotimer === 'function') {
                $("#simple_timer").syotimer({
                    date: new Date(2015, 0, 1), // আপনার পূর্বের config অনুযায়ী থাকুক
                    layout: "hms",
                    doubleNumbers: false,
                    effectType: "opacity",
                    periodUnit: "d",
                    periodic: true,
                    periodInterval: 1,
                });
            }

            // main slider (you had this already)
            if ($.fn.owlCarousel && $(".main_slider").length) {
                $(".main_slider").owlCarousel({
                    items: 1,
                    loop: true,
                    dots: false,
                    autoplay: true,
                    nav: true,
                    autoplayHoverPause: false,
                    margin: 0,
                    mouseDrag: true,
                    smartSpeed: 8000,
                    autoplayTimeout: 3000,
                    animateOut: "fadeOutDown",
                    animateIn: "slideInDown",
                    navText: ["<i class='fa-solid fa-angle-left'></i>","<i class='fa-solid fa-angle-right'></i>"],
                });
            }

            // HOT DEAL slider init — responsive 2/3/6, with loop & autoplay, mouse drag enabled
            if ($.fn.owlCarousel && $(".product_slider").length) {
                $(".product_slider").owlCarousel({
                    margin: 15,
                    loop: true,
                    dots: false,
                    autoplay: true,
                    autoplayTimeout: 5000,
                    autoplayHoverPause: true,
                    mouseDrag: true,
                    touchDrag: true,
                    responsiveClass: true,
                    responsive: {
                        0: { items: 2, nav: false },
                        600: { items: 3, nav: false },
                        1000: { items: 6, nav: false }
                    }
                });
            }

            // product sliders for category sections — no mouse/touch drag
            if ($.fn.owlCarousel && $(".product_sliders").length) {
                $(".product_sliders").each(function(){
                    var $el = $(this);
                    if (!$el.hasClass('owl-loaded')) {
                        $el.owlCarousel({
                            margin: 15,
                            loop: false,
                            dots: false,
                            autoplay: false,
                            mouseDrag: false,
                            touchDrag: false,
                            responsiveClass: true,
                            responsive: {
                                0: { items: 2, nav: false },
                                600: { items: 3, nav: false },
                                1000: { items: 6, nav: false }
                            }
                        });
                    }
                });
            }
        });
    })(jQuery);
</script>

<style>
/* ===============================
   SLIDER SECTION HEIGHT CONTROL
   =============================== */

/* Mobile view */
@media (max-width: 767px) {
    section.slider-section {
        height: 150px;   /* 👈 এখানে কম/বেশি করবেন */
        overflow: hidden;
    }

    .home-slider-container,
    .main_slider,
    .main_slider .owl-stage-outer,
    .main_slider .owl-stage,
    .main_slider .owl-item {
        height: 100%;
    }

    .main_slider img {
        height: 100%;
        width: 100%;
        object-fit: cover;
    }
}

/* Desktop view (optional) */
@media (min-width: 768px) {
    section.slider-section {
        height: 420px;
        margin-top: 30px;
    }
}
</style>

@endpush

