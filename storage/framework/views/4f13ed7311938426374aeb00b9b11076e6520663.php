 
<?php $__env->startSection('title','Hot Deals'); ?>
<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/jquery-ui.css')); ?>" />
<?php $__env->stopPush(); ?> 
<?php $__env->startSection('content'); ?>
<section class="product-section">
    <div class="container">
        <div class="sorting-section">
            <div class="row">
                <div class="col-sm-6">
                    <div class="category-breadcrumb d-flex align-items-center">
                        <a href="<?php echo e(route('home')); ?>">Home</a>
                        <span>/</span>
                        <strong>Hot Deals</strong>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="showing-data">
                                <span>Showing <?php echo e($products->firstItem()); ?>-<?php echo e($products->lastItem()); ?> of <?php echo e($products->total()); ?> Results</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="mobile-filter-toggle">
                                <i class="fa fa-list-ul"></i><span>filter</span>
                            </div>
                            <div class="page-sort">
                                <form action="" class="sort-form">
                                    <select name="sort" class="form-control form-select sort">
                                        <option value="1" <?php if(request()->get('sort')==1): ?>selected <?php endif; ?>>Product: Latest</option>
                                        <option value="2" <?php if(request()->get('sort')==2): ?>selected <?php endif; ?>>Product: Oldest</option>
                                        <option value="3" <?php if(request()->get('sort')==3): ?>selected <?php endif; ?>>Price: High To Low</option>
                                        <option value="4" <?php if(request()->get('sort')==4): ?>selected <?php endif; ?>>Price: Low To High</option>
                                        <option value="5" <?php if(request()->get('sort')==5): ?>selected <?php endif; ?>>Name: A-Z</option>
                                        <option value="6" <?php if(request()->get('sort')==6): ?>selected <?php endif; ?>>Name: Z-A</option>
                                    </select>
                                    <input type="hidden" name="min_price" value="<?php echo e(request()->get('min_price')); ?>" />
                                    <input type="hidden" name="max_price" value="<?php echo e(request()->get('max_price')); ?>" />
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
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="product_item wist_item  wow fadeInDown" data-wow-duration="1.5s" data-wow-delay="0.<?php echo e($key); ?>s">
                        <div class="product_item_inner">

                            
                            <?php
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
                            ?>

                            
                            <?php if(!empty($discount) && $discount > 0): ?>
                            <div class="sale-badge">
                                <div class="sale-badge-inner">
                                    <div class="sale-badge-box">
                                        <span class="sale-badge-text">
                                           <p><?php echo e(number_format($discount,0)); ?>%</p>
                                            ছাড়
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="pro_img">
                                <a href="<?php echo e(route('product',$value->slug)); ?>">
                                    <img src="<?php echo e(asset(optional($value->image)->image ?: 'images/no-image-found.png')); ?>" alt="<?php echo e($value->name); ?>" loading="lazy" width="300" height="300" />
                                </a>
                            </div>
                            <div class="pro_des">
                                <div class="pro_name">
                                    <a href="<?php echo e(route('product',$value->slug)); ?>"><?php echo e(Str::limit($value->name,80)); ?></a>
                                </div>
                                <div class="pro_price">
                                    <p>
                                        <?php if($oldPrice > 0): ?>
                                            <del>৳ <?php echo e(number_format($oldPrice,0)); ?></del>
                                        <?php endif; ?>

                                        <?php if($displayMin !== null && $displayMax !== null && $displayMin != $displayMax): ?>
                                            ৳ <?php echo e(number_format($displayMin,0)); ?> - ৳ <?php echo e(number_format($displayMax,0)); ?>

                                        <?php else: ?>
                                            ৳ <?php echo e(number_format($displayMin ?? 0, 0)); ?>

                                        <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                         <?php if(! $value->prosizes->isEmpty() || ! $value->procolors->isEmpty()): ?>
                        <div class="pro_btn">
                            
                            <div class="cart_btn order_button">
                                <a href="<?php echo e(route('product',$value->slug)); ?>" class="addcartbutton">অর্ডার</a>
                            </div>
                            
                        </div>
                        <?php else: ?>

                        <div class="pro_btn">
                           
                            <form action="<?php echo e(route('cart.store')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="id" value="<?php echo e($value->id); ?>" />
                                <input type="hidden" name="qty" value="1" />
                                <button type="submit">অর্ডার</button>
                            </form>
                        </div>
                        <?php endif; ?>
                        
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="custom_paginate">
                    <?php echo e($products->links('pagination::bootstrap-4')); ?>

                   
                </div>
            </div>
        </div>
    </div>
</section>


<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/kurishop/public_html/resources/views/frontEnd/layouts/pages/hotdeals.blade.php ENDPATH**/ ?>