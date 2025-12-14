 
<?php $__env->startSection('title', $category->meta_title); ?>
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/jquery-ui.css')); ?>" />
    <style>
        /* Category page price colors */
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
<?php $__env->stopPush(); ?>
<?php $__env->startPush('seo'); ?>
    <meta name="app-url" content="<?php echo e(route('category', $category->slug)); ?>" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="<?php echo e($category->meta_description); ?>" />
    <meta name="keywords" content="<?php echo e($category->slug); ?>" />

    <!-- Twitter Card data -->
    <meta name="twitter:card" content="product" />
    <meta name="twitter:site" content="<?php echo e($category->name); ?>" />
    <meta name="twitter:title" content="<?php echo e($category->name); ?>" />
    <meta name="twitter:description" content="<?php echo e($category->meta_description); ?>" />
    <meta name="twitter:creator" content="gomobd.com" />
    <meta property="og:url" content="<?php echo e(route('category', $category->slug)); ?>" />
    <meta name="twitter:image" content="<?php echo e(asset($category->image)); ?>" />

    <!-- Open Graph data -->
    <meta property="og:title" content="<?php echo e($category->name); ?>" />
    <meta property="og:type" content="product" />
    <meta property="og:url" content="<?php echo e(route('category', $category->slug)); ?>" />
    <meta property="og:image" content="<?php echo e(asset($category->image)); ?>" />
    <meta property="og:description" content="<?php echo e($category->meta_description); ?>" />
    <meta property="og:site_name" content="<?php echo e($category->name); ?>" />
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <section class="product-section">
        <div class="container">
            <div class="sorting-section">
                <div class="sorting-row">
                    <div>
                        <div class="category-breadcrumb d-flex align-items-center">
                            <a href="<?php echo e(route('home')); ?>">Home</a>
                            <span>/</span>
                            <strong><?php echo e($category->name); ?></strong>
                        </div>
                        <div class="category-title"><?php echo e($category->name); ?></div>
                        <?php
                            $shortMeta = strip_tags($category->meta_description ?? '');
                            $shortMeta = Str::limit($shortMeta, 180, '...');
                        ?>
                        <?php if(!empty($shortMeta)): ?>
                            <div class="category-short"><?php echo e($shortMeta); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="sorting-inline">
                        <div class="showing-data">
                            <span>Showing <?php echo e($products->firstItem()); ?>-<?php echo e($products->lastItem()); ?> of <?php echo e($products->total()); ?> Results</span>
                        </div>
                        <div class="filter_sort d-flex align-items-center gap-2">
                            <div class="filter_btn"><i class="fa fa-filter"></i> Filter</div>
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
                                            <?php echo e($category->name); ?>

                                        </button>
                                    </h2>
                                    <div id="collapseCat" class="accordion-collapse collapse show"
                                        data-bs-parent="#category_sidebar">
                                        <div class="accordion-body cust_according_body">
                                            <ul>
                                                <?php $__currentLoopData = $category->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $subcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <li>
                                                        <a
                                                            href="<?php echo e(url('subcategory/' . $subcat->slug)); ?>"><?php echo e($subcat->subcategoryName); ?></a>
                                                    </li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                                            <div class="filter-price-inputs">
                                                                <p class="min-price">৳<input type="text"
                                                                        name="min_price" id="min_price" readonly="" />
                                                                </p>
                                                                <p class="max-price">৳<input type="text"
                                                                        name="max_price" id="max_price" readonly="" />
                                                                </p>
                                                            </div>
                                                            <div id="price-range" class="slider form-attribute"></div>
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
                                                <ul class="space-y-3">
                                                    <?php $__currentLoopData = $subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li class="subcategory-filter-list">
                                                            <label for="<?php echo e($subcategory->slug . '-' . $subcategory->id); ?>"
                                                                class="subcategory-filter-label">
                                                                <input class="form-checkbox form-attribute"
                                                                    id="<?php echo e($subcategory->slug . '-' . $subcategory->id); ?>"
                                                                    name="subcategory[]" value="<?php echo e($subcategory->id); ?>"
                                                                    type="checkbox"
                                                                    <?php if(is_array(request()->get('subcategory')) && in_array($subcategory->id, request()->get('subcategory'))): ?> checked <?php endif; ?> />
                                                                <p class="subcategory-filter-name">
                                                                    <?php echo e($subcategory->subcategoryName); ?></p>
                                                            </label>
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                                <?php if(!empty($sizes) && $sizes->count()): ?>
                                                <hr />
                                                <div class="mt-2">
                                                    <strong style="font-size:14px;">Size</strong>
                                                    <ul class="space-y-2" style="margin-top:8px;">
                                                        <?php $__currentLoopData = $sizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sz): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li>
                                                                <label class="subcategory-filter-label" for="size-<?php echo e($sz->id); ?>">
                                                                    <input class="form-checkbox form-attribute" id="size-<?php echo e($sz->id); ?>" name="size[]" value="<?php echo e($sz->id); ?>" type="checkbox" <?php if(is_array(request()->get('size')) && in_array($sz->id, request()->get('size'))): ?> checked <?php endif; ?> />
                                                                    <span><?php echo e($sz->sizeName); ?></span>
                                                                </label>
                                                            </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--sidebar item end-->
                    </form>
                </div>
                <div class="col-sm-9 category-grid-col">
                    <div class="category-product main_product_inner">
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="product_item wist_item  wow fadeInDown" data-wow-duration="1.5s"
                                data-wow-delay="0.<?php echo e($key); ?>s">
                                <div class="product_item_inner">
                                    <?php
                                        // Calculate discount for badge display
                                        $displayMin = $value->price_min ?? $value->new_price ?? null;
                                        $old = isset($value->old_price) ? (float) $value->old_price : 0;
                                        $newForDiscount = $displayMin !== null ? (float) $displayMin : (isset($value->new_price) ? (float)$value->new_price : 0);
                                        $discount = 0;
                                        if ($old > 0 && $old > $newForDiscount) {
                                            $discount = (($old - $newForDiscount) * 100) / $old;
                                        }
                                    ?>
                                    <?php if($discount > 0): ?>
                                    <div class="sale-badge">
                                        <div class="sale-badge-inner">
                                            <div class="sale-badge-box">
                                                <span class="sale-badge-text">
                                                    <p><?php echo e(number_format($discount, 0)); ?>%</p>
                                                    ছাড়
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <div class="pro_img">
                                        <a href="<?php echo e(route('product', $value->slug)); ?>">
                                            <img src="<?php echo e(asset($value->image ? $value->image->image : '')); ?>"
                                                alt="<?php echo e($value->name); ?>" loading="lazy" width="300" height="300" />
                                        </a>

                                    </div>
                                    <div class="pro_des">
                                        <div class="pro_name">
                                            <a
                                                href="<?php echo e(route('product', $value->slug)); ?>"><?php echo e(Str::limit($value->name, 80)); ?></a>
                                        </div>
                                        <div class="pro_price">
                                            
                                            <?php echo $__env->make('frontEnd.partials.price', ['product' => $value], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                        </div>
                                    </div>
                                </div>

                                <?php if(!$value->prosizes->isEmpty() || !$value->procolors->isEmpty()): ?>
                                    <div class="pro_btn">
                                       
                                        <div class="cart_btn order_button">
                                            <a href="<?php echo e(route('product', $value->slug)); ?>"
                                                class="addcartbutton">অর্ডার</a>
                                        </div>

                                    </div>
                                <?php else: ?>
                                    <div class="pro_btn">
                                        
                                        <form action="<?php echo e(route('cart.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="id" value="<?php echo e($value->id); ?>" />
    <input type="hidden" name="qty" value="1" />
    <input type="hidden" name="order_now" value="1" />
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
    <section class="homeproduct">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="meta_des">
                        <?php echo $category->meta_description; ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

<?php $__env->stopSection(); ?>
<?php $__env->startPush('script'); ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <script>
        $(function(){
            // initialize slider once on DOM ready
            var $slider = $('#price-range');
            if ($slider.length && !$slider.hasClass('ui-slider')) {
                try {
                    $slider.slider({
                        step: 5,
                        range: true,
                        min: <?php echo e($min_price); ?>,
                        max: <?php echo e($max_price); ?>,
                        values: [
                            <?php echo e(request()->get('min_price') ? request()->get('min_price') : $min_price); ?>,
                            <?php echo e(request()->get('max_price') ? request()->get('max_price') : $max_price); ?>

                        ],
                        slide: function(event, ui) {
                            $('#min_price').val(ui.values[0]);
                            $('#max_price').val(ui.values[1]);
                        },
                        stop: function(event, ui) {
                            // submit when user finishes adjusting
                            $(".attribute-submit").submit();
                        }
                    });
                } catch(err) { /* ignore */ }
            }

            // Mobile filter toggle - make immediate and snappy
            $(document).on('pointerdown touchstart click', '.filter_btn', function(e) {
                e.preventDefault(); e.stopPropagation();
                var $sidebar = $('.filter_sidebar');
                var isVisible = $sidebar.is(':visible');
                // Avoid slow slide animations on mobile; toggle classes instantly
                if (isVisible) {
                    $sidebar.removeClass('active').css('display','none');
                } else {
                    $sidebar.addClass('active').css('display','block');
                    // refresh slider handles after being shown
                    setTimeout(function(){
                        try {
                            var $s = $('#price-range');
                            if ($s.length && $s.hasClass('ui-slider')) {
                                // trigger a small refresh
                                $s.slider('refresh');
                            }
                        } catch(err) { /* ignore */ }
                    }, 10);
                    // scroll to sidebar
                    setTimeout(function(){
                        var el = $sidebar.get(0);
                        if (el && el.scrollIntoView) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }, 50);
                }
            });
        });

        // Submit on slider click/tap as fallback
        $("#price-range").on('click touchend', function() {
            $(".attribute-submit").submit();
        });
        $(".form-attribute").on('change click',function(){
            $(".attribute-submit").submit();
        })
        $(".sort").change(function() {
            $(".sort-form").submit();
        })
        $(".form-checkbox").change(function() {
            $(".subcategory-submit").submit();
        })
    </script>
    <script>
        $(function() {
            $("#price-range").slider({
                step: 5,
                range: true,
                min: <?php echo e($min_price); ?>,
                max: <?php echo e($max_price); ?>,
                values: [
                    <?php echo e(request()->get('min_price') ? request()->get('min_price') : $min_price); ?>,
                    <?php echo e(request()->get('max_price') ? request()->get('max_price') : $max_price); ?>

                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val(<?php echo e(request()->get('min_price') ? request()->get('min_price') : $min_price); ?>);
            $("#max_price").val(<?php echo e(request()->get('max_price') ? request()->get('max_price') : $max_price); ?>);
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

            $("#mobile-price-range").slider({
                step: 5,
                range: true,
                min: <?php echo e($min_price); ?>,
                max: <?php echo e($max_price); ?>,
                values: [
                    <?php echo e(request()->get('min_price') ? request()->get('min_price') : $min_price); ?>,
                    <?php echo e(request()->get('max_price') ? request()->get('max_price') : $max_price); ?>

                ],
                slide: function(event, ui) {
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });
            $("#min_price").val(<?php echo e(request()->get('min_price') ? request()->get('min_price') : $min_price); ?>);
            $("#max_price").val(<?php echo e(request()->get('max_price') ? request()->get('max_price') : $max_price); ?>);
            $("#priceRange").val($("#price-range").slider("values", 0) + " - " + $("#price-range").slider("values",
                1));

        });
    </script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/kurishop/public_html/resources/views/frontEnd/layouts/pages/category.blade.php ENDPATH**/ ?>