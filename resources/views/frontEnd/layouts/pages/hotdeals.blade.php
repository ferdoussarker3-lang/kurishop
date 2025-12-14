@extends('frontEnd.layouts.master') 
@section('title','Hot Deals')
@push('css')
<link rel="stylesheet" href="{{asset('public/frontEnd/css/jquery-ui.css')}}" />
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
                        <strong>Hot Deals</strong>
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
                            <div class="mobile-filter-toggle">
                                <i class="fa fa-list-ul"></i><span>filter</span>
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
        
        <div class="row">
            <div class="col-sm-12">
                 <div class="offer_timer" id="simple_timer"></div>
            </div>
            <div class="col-sm-12">
                <div class="category-product main_product_inner">
                    @foreach($products as $key=>$value)
                    <div class="product_item wist_item  wow fadeInDown" data-wow-duration="1.5s" data-wow-delay="0.{{$key}}s">
                        <div class="product_item_inner">

                            {{-- ============================
                                SAFE price & discount logic
                                - use variant prices if available
                                - fallback to product new_price
                                - avoid division by zero
                            ============================ --}}
                            @php
                                // product-level old price
                                $oldPrice = (isset($value->old_price) && is_numeric($value->old_price)) ? (float)$value->old_price : 0;

                                // collect candidate prices from multiple possible sources
                                $candidatePrices = [];

                                // 1) precomputed price_min/price_max (if present)
                                if (isset($value->price_min) && is_numeric($value->price_min) && (float)$value->price_min > 0) {
                                    $candidatePrices[] = (float)$value->price_min;
                                }
                                if (isset($value->price_max) && is_numeric($value->price_max) && (float)$value->price_max > 0) {
                                    $candidatePrices[] = (float)$value->price_max;
                                }

                                // 2) variant relations — try several common relation names
                                $variantRelations = ['prosizes','product_variants','variants','prodetails','procolors','prices'];
                                foreach ($variantRelations as $rel) {
                                    if (isset($value->$rel) && is_iterable($value->$rel)) {
                                        foreach ($value->$rel as $vr) {
                                            // check object properties
                                            if (is_object($vr)) {
                                                foreach (['price','new_price','selling_price','mrp'] as $k) {
                                                    if (isset($vr->$k) && is_numeric($vr->$k) && (float)$vr->$k > 0) {
                                                        $candidatePrices[] = (float)$vr->$k;
                                                    }
                                                }
                                                // pivot sometimes stores price
                                                if (isset($vr->pivot) && is_object($vr->pivot)) {
                                                    foreach (['price','new_price','selling_price','mrp'] as $k) {
                                                        if (isset($vr->pivot->$k) && is_numeric($vr->pivot->$k) && (float)$vr->pivot->$k > 0) {
                                                            $candidatePrices[] = (float)$vr->pivot->$k;
                                                        }
                                                    }
                                                }
                                            } elseif (is_array($vr)) {
                                                foreach (['price','new_price','selling_price','mrp'] as $k) {
                                                    if (isset($vr[$k]) && is_numeric($vr[$k]) && (float)$vr[$k] > 0) {
                                                        $candidatePrices[] = (float)$vr[$k];
                                                    }
                                                }
                                                if (isset($vr['pivot']) && is_array($vr['pivot'])) {
                                                    foreach (['price','new_price','selling_price','mrp'] as $k) {
                                                        if (isset($vr['pivot'][$k]) && is_numeric($vr['pivot'][$k]) && (float)$vr['pivot'][$k] > 0) {
                                                            $candidatePrices[] = (float)$vr['pivot'][$k];
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                                // 3) fallback: product->new_price if nothing from variants
                                if (empty($candidatePrices)) {
                                    if (isset($value->new_price) && is_numeric($value->new_price) && (float)$value->new_price > 0) {
                                        $candidatePrices[] = (float)$value->new_price;
                                    }
                                }

                                // finalize min/max
                                $displayMin = null;
                                $displayMax = null;
                                if (!empty($candidatePrices)) {
                                    $candidatePrices = array_values(array_unique($candidatePrices));
                                    sort($candidatePrices);
                                    $displayMin = $candidatePrices[0];
                                    $displayMax = end($candidatePrices);
                                } else {
                                    $displayMin = 0;
                                    $displayMax = 0;
                                }

                                // safe discount calc
                                $discount = 0;
                                if ($oldPrice > 0 && $displayMin !== null && $oldPrice > $displayMin) {
                                    $discount = (($oldPrice - $displayMin) * 100) / $oldPrice;
                                }
                            @endphp

                            {{-- sale badge --}}
                            @if(!empty($discount) && $discount > 0)
                            <div class="sale-badge">
                                <div class="sale-badge-inner">
                                    <div class="sale-badge-box">
                                        <span class="sale-badge-text">
                                           <p>{{ number_format($discount,0) }}%</p>
                                            ছাড়
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="pro_img">
                                <a href="{{ route('product',$value->slug) }}">
                                    <img src="{{ asset(optional($value->image)->image ?: 'images/no-image-found.png') }}" alt="{{ $value->name }}" loading="lazy" width="300" height="300" />
                                </a>
                            </div>
                            <div class="pro_des">
                                <div class="pro_name">
                                    <a href="{{ route('product',$value->slug) }}">{{ Str::limit($value->name,80) }}</a>
                                </div>
                                <div class="pro_price">
                                    <p>
                                        @if($oldPrice > 0)
                                            <del>৳ {{ number_format($oldPrice,0) }}</del>
                                        @endif

                                        @if($displayMin !== null && $displayMax !== null && $displayMin != $displayMax)
                                            ৳ {{ number_format($displayMin,0) }} - ৳ {{ number_format($displayMax,0) }}
                                        @else
                                            ৳ {{ number_format($displayMin ?? 0, 0) }}
                                        @endif
                                    </p>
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


@endsection
@push('script')
<script>
    $(".sort").change(function(){
       $('#loading').show();
       $(".sort-form").submit();
    })
</script>
<script>
    $("#simple_timer").syotimer({
        date: new Date(2015, 0, 1),
        layout: "hms",
        doubleNumbers: false,
        effectType: "opacity",

        periodUnit: "d",
        periodic: true,
        periodInterval: 1,
    });
</script>
@endpush
