@extends('frontEnd.layouts.master') 
@section('title',$subcategory->meta_title) 
@push('css')
<link rel="stylesheet" href="{{asset('public/frontEnd/css/jquery-ui.css')}}" />
<style>
    /* Subcategory page price colors */
    .category-product .pro_price,
    .category-product .pro_price p,
    .category-product .pro_price span {
        color: #FE5200 !important;
    }

    .category-product .pro_price .new-price {
        color: #FE5200 !important;
        font-weight: 600;
    }

    .category-product .pro_price del {
        color: #999 !important;
        text-decoration: line-through;
    }

    .category-product .pro_price del.old-price-nv {
        color: #0000FF !important;
    }

    /* Layout refinements */
    .sorting-section { margin-bottom: 14px; }
    .sorting-row { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
    .category-breadcrumb { font-size: 13px; color: #666; gap: 6px; }
    .category-title { font-size: 22px; font-weight: 700; margin: 4px 0 6px; }
    .category-short { font-size: 14px; color: #444; margin: 0 0 10px; line-height: 1.5; }
    .sorting-inline { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-left: auto; }
    .showing-data span { font-size: 13px; color: #555; }
    .page-sort select { min-width: 170px; }

    /* Sidebar + grid width tweaks */
    @media (min-width: 992px) {
        .filter_sidebar { flex: 0 0 22%; max-width: 22%; }
        .category-grid-col { flex: 0 0 78%; max-width: 78%; }
    }

    /* Filter card styling */
    .filter_sidebar .wraper__item { background: #f9fbff; border: 1px solid #e5edf7; border-radius: 10px; box-shadow: 0 6px 14px rgba(0,0,0,0.04); padding: 6px 10px; margin-bottom: 12px; }
    .filter_sidebar .accordion-button { border-radius: 8px; font-weight: 600; color: #0f4876; background: #eef4ff; }
    .cust_according_body { padding: 10px 0 2px; }
    .subcategory-filter-label { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #333; cursor: pointer; }
    .subcategory-filter-label input { accent-color: #fe5200; width: 16px; height: 16px; }
    .size-filter-label { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #333; cursor: pointer; }
    .size-filter-label input { accent-color: #fe5200; width: 16px; height: 16px; }
    .slider-box { padding: 6px 0; }
    /* Make jQuery UI slider easier to drag on mobile */
    #price-range.ui-slider { height: 6px; background: #e6edf7; border-radius: 6px; border: 1px solid #d5e0ef; }
    #price-range .ui-slider-range { background: #fe5200; }
    #price-range .ui-slider-handle { width: 22px; height: 22px; top: -8px; border-radius: 50%; background: #fff; border: 2px solid #fe5200; box-shadow: 0 2px 6px rgba(0,0,0,0.2); }

    /* Product card hover */
    .product_item_inner { transition: transform .2s ease, box-shadow .2s ease; }
    .product_item_inner:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(0,0,0,0.1); }

    /* Breadcrumb spacing */
    .category-breadcrumb a { color: #666; }
    .category-breadcrumb strong { color: #222; }

    /* Mobile filter toggle */
    .filter_btn { display: none; cursor: pointer; align-items: center; gap: 6px; color: #0f4876; font-weight: 600; }
    @media (max-width: 767px) {
        .filter_btn { display: inline-flex; margin-bottom: 10px; }
        .filter_sidebar { display: none; }
        .filter_sidebar.active { display: block; margin-bottom: 16px; }
        .sorting-inline { width: 100%; justify-content: flex-start; }
        .category-title { font-size: 20px; }
        .category-short { font-size: 13px; }
    }
</style>
@endpush 
@push('seo')
<meta name="app-url" content="{{route('subcategory',$subcategory->slug)}}" />
<meta name="robots" content="index, follow" />
<meta name="description" content="{{ $subcategory->meta_description}}" />
<meta name="keywords" content="{{ $subcategory->slug }}" />

<!-- Twitter Card data -->
<meta name="twitter:card" content="product" />
<meta name="twitter:site" content="{{$subcategory->subcategoryName}}" />
<meta name="twitter:title" content="{{$subcategory->subcategoryName}}" />
<meta name="twitter:description" content="{{ $subcategory->meta_description}}" />
<meta name="twitter:creator" content="gomobd.com" />
<meta property="og:url" content="{{route('subcategory',$subcategory->slug)}}" />
<meta name="twitter:image" content="{{asset($subcategory->image)}}" />

<!-- Open Graph data -->
<meta property="og:title" content="{{$subcategory->subcategoryName}}" />
<meta property="og:type" content="product" />
<meta property="og:url" content="{{route('subcategory',$subcategory->slug)}}" />
<meta property="og:image" content="{{asset($subcategory->image)}}" />
<meta property="og:description" content="{{ $subcategory->meta_description}}" />
<meta property="og:site_name" content="{{$subcategory->subcategoryName}}" />
@endpush 
@section('content')
<section class="product-section">
    <div class="container">
        <div class="sorting-section">
            <div class="row">
                <div class="col-sm-6">
                    <div class="category-breadcrumb d-flex align-items-center">
                        <a href="{{ route('home') }}">Home</a>
                        <span>/</span>
                        <strong>{{ $subcategory->subcategoryName }}</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="showing-data">
                                <span>Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of {{ $products->total() }} Results</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="filter_sort">
                                <div class="filter_btn">
                                    <i class="fa fa-list-ul"></i>
                                </div>
                                <div class="page-sort">
                                    <form action="" class="sort-form">
                                        <select name="sort" class="form-control form-select sort">
                                            <option value="1" @if(request()->get('sort')==1)selected @endif>Product: Latest</option>
                                            <option value="2" @if(request()->get('sort')==2)selected @endif>Product: Oldest</option>
                                            <option value="3" @if(request()->get('sort')==3)selected @endif>Price: High To Low</option>
                                            <option value="4" @if(request()->get('sort')==4)selected @endif>Price: Low To High</option>
                                            <option value="5" @if(request()->get('sort')==5)selected @endif>Name: A-Z</option>
                                            <option value="6" @if(request()->get('sort')==6)selected @endif>Name: Z-A</option>
                                        </select>
                                        <input type="hidden" name="min_price" value="{{request()->get('min_price')}}" />
                                        <input type="hidden" name="max_price" value="{{request()->get('max_price')}}" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-sm-3 filter_sidebar">
                
                <div class="filter_close"><i class="fa fa-long-arrow-left"></i> Filter</div>
                <form action="" class="attribute-submit">
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="category_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCat" aria-expanded="true" aria-controls="collapseOne">
                                        {{ $subcategory->subcategoryName }}
                                    </button>
                                </h2>
                                <div id="collapseCat" class="accordion-collapse collapse show"
                                    data-bs-parent="#category_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <ul>
                                            @foreach ($subcategory->childcategories as $key => $childcat)
                                                <li>
                                                    <a
                                                        href="{{ url('product/' . $childcat->slug) }}">{{ $childcat->childcategoryName }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="price_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapsePrice" aria-expanded="true" aria-controls="collapseOne">
                                        Price
                                    </button>
                                </h2>
                                <div id="collapsePrice" class="accordion-collapse collapse show"
                                    data-bs-parent="#price_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <div class="category-filter-box category__wraper" id="categoryFilterBox">
                                            <div class="category-filter-item">
                                                <div class="filter-body">
                                                    <div class="slider-box">
                                                        <form action="" class="price-submit">
                                                            <div class="filter-price-inputs">
                                                                <p class="min-price">৳<input type="text"
                                                                        name="min_price" id="min_price" readonly="" />
                                                                </p>
                                                                <p class="max-price">৳<input type="text"
                                                                        name="max_price" id="max_price" readonly="" />
                                                                </p>
                                                            </div>
    
                                                            <div id="price-range" class="slider form-attribute"></div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="size_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseSize" aria-expanded="true" aria-controls="collapseOne">
                                        Size
                                    </button>
                                </h2>
                                <div id="collapseSize" class="accordion-collapse collapse show"
                                    data-bs-parent="#size_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <div class="filter-body">
                                            <form action="" class="size-submit">
                                                <ul class="space-y-3">
                                                    @forelse ($sizes as $size)
                                                        <li class="size-filter-list">
                                                            <label for="{{ $size->sizeName . '-' . $size->id }}"
                                                                class="size-filter-label">
                                                                <input class="form-checkbox form-attribute"
                                                                    id="{{ $size->sizeName . '-' . $size->id }}"
                                                                    name="size[]" value="{{ $size->id }}"
                                                                    type="checkbox"
                                                                    @if (is_array(request()->get('size')) && in_array($size->id, request()->get('size'))) checked @endif />
                                                                <p class="size-filter-name">{{ $size->sizeName }}</p>
                                                            </label>
                                                        </li>
                                                    @empty
                                                        <li style="color: #999;">No sizes available</li>
                                                    @endforelse
                                                </ul>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                    <div class="sidebar_item wraper__item">
                        <div class="accordion" id="filter_sidebar">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFilter" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        Filter
                                    </button>
                                </h2>
                                <div id="collapseFilter" class="accordion-collapse collapse show"
                                    data-bs-parent="#filter_sidebar">
                                    <div class="accordion-body cust_according_body">
                                        <div class="filter-body">
                                            <form action="" class="subcategory-submit">
                                                <ul class="space-y-3">
                                                    @foreach ($childcategories as $childcategory)
                                                        <li class="subcategory-filter-list">
                                                            <label for="{{ $childcategory->slug . '-' . $childcategory->id }}"
                                                                class="subcategory-filter-label">
                                                                <input class="form-checkbox form-attribute"
                                                                    id="{{ $childcategory->slug . '-' . $childcategory->id }}"
                                                                    name="childcategory[]" value="{{ $childcategory->id }}"
                                                                    type="checkbox"
                                                                    @if (is_array(request()->get('childcategory')) && in_array($childcategory->id, request()->get('childcategory'))) checked @endif />
                                                                <p class="subcategory-filter-name">
                                                                    {{ $childcategory->childcategoryName }}</p>
                                                            </label>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--sidebar item end-->
                </form>
            </div>
            <div class="col-sm-9">
                <div class="category-product main_product_inner">
                    @foreach($products as $key=>$value)
                    <div class="product_item wist_item  wow fadeInDown" data-wow-duration="1.5s" data-wow-delay="0.{{$key}}s">
                        <div class="product_item_inner">
                            @php
                                // use price_min when available for discount calculation
                                $displayMin = $value->price_min ?? $value->new_price ?? null;
                                $displayMax = $value->price_max ?? null;
                                $old = isset($value->old_price) ? (float) $value->old_price : 0;
                                $newForDiscount = $displayMin !== null ? (float) $displayMin : (isset($value->new_price) ? (float)$value->new_price : 0);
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
                                           <p>{{ number_format($discount,0) }}%</p>
                                            ছাড়
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="pro_img">
                                <a href="{{ route('product',$value->slug) }}">
                                    <img src="{{ asset($value->image ? $value->image->image : '') }}" alt="{{$value->name}}" loading="lazy" width="300" height="300" />
                                </a>
                              
                            </div>
                            <div class="pro_des">
                                <div class="pro_name">
                                    <a href="{{ route('product',$value->slug) }}">{{Str::limit($value->name,80)}}</a>
                                </div>
                                <div class="pro_price">
                                    {{-- include standardized price partial. pass current product as 'product' --}}
                                    @include('frontEnd.partials.price', ['product' => $value])
                                </div>
                            </div>
                        </div>

                         @if(! $value->prosizes->isEmpty() || ! $value->procolors->isEmpty())
                        <div class="pro_btn">
                           
                            <div class="cart_btn order_button">
                                <a href="{{ route('product',$value->slug) }}" class="addcartbutton">অর্ডার</a>
                            </div>
                            
                        </div>
                        @else

                        <div class="pro_btn">
                            
                            <form action="{{route('cart.store')}}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{$value->id}}" />
                                <input type="hidden" name="qty" value="1" />
                                <button type="submit">অর্ডার</button>
                            </form>
                        </div>
                        @endif
                        
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="custom_paginate">
                    {{$products->links('pagination::bootstrap-4')}}
                   
                </div>
            </div>
        </div>
    </div>
</section>

<section class="homeproduct">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="meta_des">
                    {!!$subcategory->meta_description!!}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
@push('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-touch-punch/0.0.7/jquery.ui.touch-punch.min.js"></script>
    <script>
        // Mobile filter toggle (instant, no animation)
        $(document).ready(function() {
            $('.filter_btn').on('pointerdown touchstart', function(e) {
                e.preventDefault();
                $('.filter_sidebar').toggleClass('active');
                if ($('.filter_sidebar').hasClass('active')) {
                    setTimeout(() => {
                        if ($('#price-range').length) {
                            $('#price-range').slider('refresh');
                        }
                    }, 50);
                }
            });

            $('.filter_close').on('pointerdown touchstart', function(e) {
                e.preventDefault();
                $('.filter_sidebar').removeClass('active');
            });
        });

        // Initialize jQuery UI slider
        $(function() {
            $('#price-range').slider({
                step: 5,
                range: true,
                min: {{ $min_price }},
                max: {{ $max_price }},
                values: [
                    {{ request()->get('min_price') ? request()->get('min_price') : $min_price }},
                    {{ request()->get('max_price') ? request()->get('max_price') : $max_price }}
                ],
                stop: function(event, ui) {
                    $('#min_price').val(ui.values[0]);
                    $('#max_price').val(ui.values[1]);
                    $('.price-submit').submit();
                },
                slide: function(event, ui) {
                    $('#min_price').val(ui.values[0]);
                    $('#max_price').val(ui.values[1]);
                }
            });

            $('#min_price').val($('#price-range').slider('values', 0));
            $('#max_price').val($('#price-range').slider('values', 1));
        });

        // Form submissions
        $('.form-attribute').on('change', function() {
            $(".attribute-submit").submit();
        });

        $('.sort').change(function() {
            $(".sort-form").submit();
        });

        $('.form-checkbox').change(function() {
            $(".attribute-submit").submit();
        });

        // Add URL parameters handling for size filters
        $(document).on('click', '.size-filter-label input', function() {
            updateFilters();
        });

        function updateFilters() {
            var form = $(".attribute-submit");
            form.submit();
        }
    </script>
@endpush
