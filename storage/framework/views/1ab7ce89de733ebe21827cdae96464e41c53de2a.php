
<?php $__env->startSection('title', $details->name ?? 'Product'); ?>
<?php
    $productName = $details->name ?? 'Product';
    $productSlug = optional($details)->slug ?? '';
    $productUrl = route('product', $productSlug);
    $productImage = asset(optional($details->image)->image ?: 'images/no-image-found.png');
    $rawDescription = $details->meta_description ?: strip_tags($details->short_description ?? '');
    $metaDescription = \Illuminate\Support\Str::limit($rawDescription, 160);
    $metaKeywords = $details->meta_keywords ?? $details->slug ?? '';

    $seoPriceMin = isset($details->price_min) && $details->price_min !== null
        ? (float) $details->price_min
        : (float) ($details->new_price ?? 0);
    $seoPriceMax = isset($details->price_max) && $details->price_max !== null
        ? (float) $details->price_max
        : $seoPriceMin;

    $seoBrandName = optional($details->brand)->name
        ?? optional($details->brand)->brandName
        ?? config('app.name');

    $seoReviewCount = isset($reviews) ? $reviews->count() : 0;
    $seoAverageRating = $seoReviewCount > 0 ? round((float) $reviews->avg('ratting'), 2) : 0;

    $hasVariants = !empty($productsizes) && $productsizes->count() > 0;
    $seoTotalStock = 0;
    if ($hasVariants) {
        foreach ($productsizes as $size) {
            $seoTotalStock += isset($size->stock)
                ? (int) $size->stock
                : (isset($size->pivot->stock) ? (int) $size->pivot->stock : 0);
        }
    } else {
        $seoTotalStock = (int) ($details->stock ?? 0);
    }
    $seoAvailability = $seoTotalStock > 0 ? 'InStock' : 'OutOfStock';
?>

<?php $__env->startSection('canonical', $productUrl); ?>
<?php $__env->startPush('seo'); ?>
<meta name="app-url" content="<?php echo e($productUrl); ?>" />
<meta name="robots" content="index, follow" />
<meta name="description" content="<?php echo e($metaDescription); ?>" />
<meta name="keywords" content="<?php echo e($metaKeywords); ?>" />
<meta property="og:title" content="<?php echo e($productName); ?>" />
<meta property="og:type" content="product" />
<meta property="og:url" content="<?php echo e($productUrl); ?>" />
<meta property="og:image" content="<?php echo e($productImage); ?>" />
<meta property="og:description" content="<?php echo e($metaDescription); ?>" />
<meta property="og:site_name" content="<?php echo e(config('app.name')); ?>" />
<meta property="product:availability" content="<?php echo e($seoAvailability); ?>" />
<meta property="product:price:amount" content="<?php echo e(number_format($seoPriceMin, 0, '.', '')); ?>" />
<meta property="product:price:currency" content="BDT" />
<!-- Twitter Card data -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="<?php echo e($productName); ?>" />
<meta name="twitter:description" content="<?php echo e($metaDescription); ?>" />
<meta name="twitter:image" content="<?php echo e($productImage); ?>" />
<?php
    $productOffer = ($seoPriceMax !== null && $seoPriceMax > $seoPriceMin) || $hasVariants
        ? [
            '@type' => 'AggregateOffer',
            'offerCount' => $hasVariants ? $productsizes->count() : 1,
            'lowPrice' => number_format($seoPriceMin, 0, '.', ''),
            'highPrice' => number_format($seoPriceMax, 0, '.', ''),
            'priceCurrency' => 'BDT',
            'availability' => 'https://schema.org/' . $seoAvailability,
            'url' => $productUrl,
        ]
        : [
            '@type' => 'Offer',
            'price' => number_format($seoPriceMin, 0, '.', ''),
            'priceCurrency' => 'BDT',
            'availability' => 'https://schema.org/' . $seoAvailability,
            'url' => $productUrl,
        ];

    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $productName,
        'image' => [$productImage],
        'description' => $metaDescription,
        'sku' => $details->product_code ?? $productSlug,
        'mpn' => $details->product_code ?? null,
        'brand' => [
            '@type' => 'Brand',
            'name' => $seoBrandName,
        ],
        'category' => optional($details->category)->name ?? null,
        'url' => $productUrl,
        'offers' => $productOffer,
    ];

    if ($seoAverageRating > 0 && $seoReviewCount > 0) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => $seoAverageRating,
            'reviewCount' => $seoReviewCount,
        ];
    }
?>
<script type="application/ld+json"><?php echo json_encode($productSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/zoomsl.css')); ?>">
<!-- Summernote CSS for proper HTML rendering -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
        /* ensure wrapper doesn't overflow the page when panning */
        .panzoom-wrap {
            overflow: hidden;
            touch-action: pan-y; /* Allow vertical page scroll on mobile */
            display: block;
            position: relative;
        }
        /* Desktop only: full panzoom capture */
        @media (min-width: 768px) {
            .panzoom-wrap {
                touch-action: none;
            }
        }
        .panzoom-wrap img {
            display: block;
            max-width: 100%;
            height: auto;
            -webkit-user-drag: none;
            user-select: none;
            touch-action: none;
            transform-origin: 0 0;
        }
    /* Mobile: perfect equal buttons like screenshot */
    @media (max-width: 575.98px) {

        .details-action-row {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            gap: 10px !important;      /* দুই বাটনের মাঝের ফাঁক */
            width: 100% !important;
            margin-top: 8px;
        }

        .details-action-row input[type="submit"] {
            flex: 1 !important;        /* দুই বাটন সমান প্রস্থ */
            width: 100% !important;
            height: 40px !important;   /* আপনার দেওয়া হাইট */
            font-size: 16px !important;
            border-radius: 6px !important;
            padding: 0 !important;
            text-align: center !important;
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            white-space: nowrap !important;
        }
    }
    /* Mobile image zoom fix: never overflow container */
        .details-action-row {
            display: flex;
            gap: 10px;
            width: 100%;
            margin-top: 20px; /* more breathing room below qty */
        }
        .qty-cart { margin-bottom: 8px; }
        #add_to_cart_btn, #order_now_btn {
            flex: 1 1 0;
            height: 45px !important;
            font-size: 18px;
            padding: 0 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            vertical-align: middle;
            border-radius: 6px;
            font-family: 'Hind Siliguri', Arial, sans-serif !important;
            font-weight: 700;
            min-width: 0;
            max-width: 100%;
        }
    @media (max-width: 767px) {
        .block__pic {
            max-width: 100vw !important;
            width: 100% !important;
            height: auto !important;
            object-fit: contain !important;
            touch-action: pan-x pan-y;
            user-select: none;
            transition: transform 0.2s;
        }
        .block__pic.zoomed {
            transform: scale(1.15); /* max 15% zoom, stays inside container */
        }
    }
    /* Vertically center the review modal on desktop */
    @media (min-width: 576px) {
        #exampleModal .modal-dialog {
            display: flex;
            align-items: center;
            min-height: calc(100vh - 1rem);
        }
    }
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
        touch-action: pan-y;
        pointer-events: auto;
        user-select: none;
        -webkit-user-drag: none;
    }

    /* Make main product image and thumbnails square and remove vertical gaps */
    .details_slider .dimage_item,
    .details_slider .dimage_item img,
    .indicator_thumb .indicator-item img,
    .indicator_thumb .indicator-item {
        width: 100%;
        aspect-ratio: 1 / 1;
        overflow: hidden;
    }

    .details_slider .dimage_item img,
    .indicator_thumb .indicator-item img,
    .block__pic {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        display: block;
    }

    /* Remove extra paddings around image containers to make them square-aligned */
    .dimage_item { margin: 0; padding: 0; }
    .indicator_thumb { margin-top: 8px; }

    /* Stock status styling */
    .product-stock-status {
        background: #f8f9fa;
        border-left: 4px solid #e74c3c;
        padding: 10px 12px;
        border-radius: 4px;
        margin: 12px 0;
        font-weight: 600;
        font-size: 14px;
    }
    
    .product-stock-status span {
        display: inline-block;
    }
    
    .product-stock-status i {
        margin-right: 6px;
    }

    /* If there is a bottom fixed menu, ensure it doesn't force horizontal scroll */
    .mobile-bottom-nav, .bottom-nav, .floating-home {
        max-width: 100% !important;
        left: 0 !important;
        right: 0 !important;
    }

    /* Short Description styling - preserve summernote formatting */
    .short-description {
        font-size: 14px;
        color: #333;
        margin: 12px 0 15px 0;
        line-height: 1.6;
        word-wrap: break-word;
    }

    .short-description ul {
        margin: 8px 0;
        padding-left: 24px;
        list-style-type: disc;
    }

    .short-description ol {
        margin: 8px 0;
        padding-left: 24px;
        list-style-type: decimal;
    }

    .short-description li {
        margin: 5px 0;
        color: #333;
    }

    .short-description p {
        margin: 8px 0;
        color: #333;
    }

    .short-description strong, .short-description b {
        font-weight: 700;
        color: #000;
    }

    .short-description em, .short-description i {
        font-style: italic;
    }

    .short-description u {
        text-decoration: underline;
    }

    /* Preserve highlight/background color from summernote */
    .short-description mark {
        background-color: #ffff00;
        padding: 2px 4px;
    }

    /* Support for color spans from summernote */
    .short-description span[style*="color"],
    .short-description span[style*="background"] {
        display: inline;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="homeproduct main-details-page">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <section class="product-section">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-6 position-relative">

                                
                                <?php
                                    $old = isset($details->old_price) ? (float)$details->old_price : 0;
                                    // if product is variant you might set price_min; otherwise fallback to new_price
                                    $displayNew = null;
                                    if (isset($details->price_min) && $details->price_min !== null && $details->price_min !== '') {
                                        $displayNew = (float) $details->price_min;
                                    } else {
                                        $displayNew = isset($details->new_price) ? (float)$details->new_price : 0;
                                    }
                                    $discountPercent = 0;
                                    if ($old > 0 && $old > $displayNew) {
                                        $discountPercent = (($old - $displayNew) * 100) / $old;
                                    }
                                ?>

                                <?php if($old > 0 && $discountPercent > 0): ?>
                                <div class="product-details-discount-badge">
                                    <div class="sale-badge">
                                        <div class="sale-badge-inner">
                                            <div class="sale-badge-box">
                                                <span class="sale-badge-text">
                                                    <p><?php echo e(number_format($discountPercent, 0)); ?>%</p>
                                                    ছাড়
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                
                                <div class="details_slider owl-carousel">
                                    <?php if(!empty($details->images) && $details->images->count()): ?>
                                        <?php $__currentLoopData = $details->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="dimage_item panzoom-wrap">
                                                <img src="<?php echo e(asset(optional($value)->image ?: 'images/no-image-found.png')); ?>" class="block__pic panzoom-img" />
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <div class="dimage_item panzoom-wrap">
                                            <img src="<?php echo e(asset('images/no-image-found.png')); ?>" class="block__pic panzoom-img" />
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="indicator_thumb <?php if($details->images && $details->images->count() > 4): ?> thumb_slider owl-carousel <?php endif; ?>">
                                    <?php if(!empty($details->images) && $details->images->count()): ?>
                                        <?php $__currentLoopData = $details->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="indicator-item" data-id="<?php echo e($key); ?>">
                                                <img src="<?php echo e(asset(optional($image)->image ?: 'images/no-image-found.png')); ?>" />
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="details_right">
                                    <div class="breadcrumb">
                                        <ul>
                                            <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
                                            <li><span>/</span></li>
                                            <li>
                                                <a href="<?php echo e(url('/category/' . (optional($details->category)->slug ?? ''))); ?>">
                                                    <?php echo e(optional($details->category)->name ?? 'Uncategorized'); ?>

                                                </a>
                                            </li>
                                            <?php if($details->subcategory): ?>
                                                <li><span>/</span></li>
                                                <li>
                                                    <a href="#"><?php echo e(optional($details->subcategory)->subcategoryName ?? ''); ?></a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if($details->childcategory): ?>
                                                <li><span>/</span></li>
                                                <li><a href="#"><?php echo e(optional($details->childcategory)->childcategoryName ?? ''); ?></a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>

                                    <div class="product">
                                        <div class="product-cart">
                                            <p class="name"><?php echo e($details->name ?? 'Product'); ?></p>
                                            
                                            <!-- Product Code - Right under Title -->
                                            <div class="product-code">
                                                Product Code: <?php echo e($details->product_code ?? 'N/A'); ?>

                                            </div>
                                            
                                            <?php if(!empty($details->short_description)): ?>
                                            <div class="short-description" style="font-size: 14px; color: #333; margin: 10px 0 15px 0; line-height: 1.6;">
                                                <?php echo $details->short_description; ?>

                                            </div>
                                            <?php endif; ?>

                                            
                                            <?php
                                                // Use price_min/price_max when present, else fallback to new_price
                                                $minPrice = isset($details->price_min) ? (float) $details->price_min : null;
                                                $maxPrice = isset($details->price_max) ? (float) $details->price_max : null;
                                                $singlePrice = isset($details->new_price) ? (float) $details->new_price : 0;
                                            ?>

                                            
                                            <div class="details-ratting-wrapper">
                                                <?php
                                                    $averageRating = $reviews->avg('ratting') ?? 0;
                                                    // ensure numeric and clipped between 0 and 5
                                                    $averageRating = is_numeric($averageRating) ? max(0, min(5, (float)$averageRating)) : 0;
                                                    $filledStars = floor($averageRating);
                                                    $hasHalf = ($averageRating - $filledStars) >= 0.5;
                                                    $emptyStars = 5 - $filledStars - ($hasHalf ? 1 : 0);
                                                ?>

                                                <?php for($i = 1; $i <= $filledStars; $i++): ?>
                                                    <i class="fas fa-star"></i>
                                                <?php endfor; ?>

                                                <?php if($hasHalf): ?>
                                                    <i class="far fa-star-half-alt"></i>
                                                <?php endif; ?>

                                                <?php for($i = 1; $i <= $emptyStars; $i++): ?>
                                                    <i class="far fa-star"></i>
                                                <?php endfor; ?>

                                                <span><?php echo e(number_format($averageRating, 2)); ?>/5</span>
                                                <a class="all-reviews-button" href="#writeReview">See Reviews</a>
                                            </div>

                                            <?php
                                                // determine initial price: if sizes available, prefer first size's price (from same logic used above)
                                                $initialPrice = null;
                                                if (!empty($productsizes) && $productsizes->count() > 0) {
                                                    $firstSize = $productsizes->first();
                                                    if (isset($firstSize->price) && is_numeric($firstSize->price) && (float)$firstSize->price > 0) {
                                                        $initialPrice = (float)$firstSize->price;
                                                    } elseif (isset($firstSize->new_price) && is_numeric($firstSize->new_price) && (float)$firstSize->new_price > 0) {
                                                        $initialPrice = (float)$firstSize->new_price;
                                                    } elseif (isset($firstSize->selling_price) && is_numeric($firstSize->selling_price) && (float)$firstSize->selling_price > 0) {
                                                        $initialPrice = (float)$firstSize->selling_price;
                                                    } elseif (isset($firstSize->pivot) && isset($firstSize->pivot->price) && is_numeric($firstSize->pivot->price) && (float)$firstSize->pivot->price > 0) {
                                                        $initialPrice = (float)$firstSize->pivot->price;
                                                    }
                                                }
                                                // fallback to product-level values if no initial from sizes
                                                if ($initialPrice === null) {
                                                    if (isset($minPrice) && $minPrice !== null) $initialPrice = (float)$minPrice;
                                                    else $initialPrice = (float)($singlePrice ?? 0);
                                                }
                                            ?>

                                            
                                            <p class="details-price">
                                                <?php if($minPrice !== null && $maxPrice !== null && $minPrice != $maxPrice && (empty($productsizes) || $productsizes->count() == 0)): ?>
                                                    
                                                    <span class="price-range">৳ <?php echo e(number_format($minPrice,0)); ?> - ৳ <?php echo e(number_format($maxPrice,0)); ?></span>
                                                <?php else: ?>
                                                    <?php if(!empty($details->old_price) && (float)$details->old_price > $initialPrice): ?>
                                                        <del id="display_old_price">৳<?php echo e(number_format((float)$details->old_price,0)); ?></del>
                                                        <span>৳</span><span id="display_price"><?php echo e(number_format($initialPrice, 0)); ?></span>
                                                    <?php else: ?>
                                                        <span>৳</span><span id="display_price"><?php echo e(number_format($initialPrice, 0)); ?></span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </p>

                                            
                                            <input type="hidden" name="price" id="selected_price" value="<?php echo e($initialPrice); ?>">

                                            <!-- Hidden input to send chosen price to server -->
                                            <input type="hidden" name="price" id="selected_price" value="<?php echo e($minPrice ?? $singlePrice); ?>">
                                            <!-- Optionally send stock if you want -->
                                            <input type="hidden" name="available_stock" id="selected_stock" value="<?php echo e($details->stock ?? 0); ?>">

                                            <!-- Trust Badges Section -->
                                            <div class="trust-badges">
                                                <span><i class="fas fa-check-circle"></i> 100% Genuine</span>
                                                <span><i class="fas fa-check-circle"></i> 7 Days Replacement</span>
                                                <span><i class="fas fa-check-circle"></i> Fast Delivery</span>
                                            </div>

                                            
                                            <div class="product-stock-status" style="margin: 12px 0; padding: 10px; border-radius: 4px; font-weight: 600;">
                                                <?php
                                                    $totalStock = 0;
                                                    
                                                    // Calculate total stock from variants if available
                                                    if (!empty($productsizes) && $productsizes->count() > 0) {
                                                        foreach ($productsizes as $size) {
                                                            $sizeStock = isset($size->stock) ? (int)$size->stock : (isset($size->pivot->stock) ? (int)$size->pivot->stock : 0);
                                                            $totalStock += $sizeStock;
                                                        }
                                                    } else {
                                                        // Fallback to product stock if no variants
                                                        $totalStock = (int)($details->stock ?? 0);
                                                    }
                                                ?>
                                                
                                                <?php if($totalStock > 0): ?>
                                                    <span style="color: #27ae60; display: inline-block;">
                                                        <i class="fas fa-check-circle"></i> স্টকে আছে (<?php echo e($totalStock); ?> পিস)
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: #e74c3c; display: inline-block;">
                                                        <i class="fas fa-times-circle"></i> স্টক শেষ
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <form action="<?php echo e(route('cart.store')); ?>" 
                                                  method="POST" 
                                                  name="formName" 
                                                  class="ajax-add-to-cart"
                                                  <?php if($totalStock <= 0): ?> style="pointer-events: none; opacity: 0.6;" <?php endif; ?>>
                                                <?php echo csrf_field(); ?>

                                                <input type="hidden" name="id" value="<?php echo e($details->id ?? 0); ?>" />

                                                <?php if(!empty($productcolors) && $productcolors->count() > 0): ?>
                                                    <div class="pro-color" style="width: 100%;">
                                                        <div class="color_inner">
                                                            <p>Color -</p>
                                                            <div class="size-container">
                                                                <div class="selector">
                                                                    <?php $__currentLoopData = $productcolors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $procolor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                        <div class="selector-item">
                                                                            <input type="radio"
                                                                                   id="fc-option<?php echo e($procolor->id); ?>"
                                                                                   value="<?php echo e($procolor->color ? $procolor->color->colorName : ''); ?>"
                                                                                   name="product_color"
                                                                                   class="selector-item_radio color-radio emptyalert"
                                                                                   <?php echo e($loop->first ? 'checked' : ''); ?>

                                                                                   required />
                                                                            <label for="fc-option<?php echo e($procolor->id); ?>"
                                                                                   style="background-color: <?php echo e($procolor->color ? $procolor->color->color : ''); ?>"
                                                                                   class="selector-item_label">
                                                                                <span>
                                                                                    <img src="<?php echo e(asset('public/frontEnd/images/check-icon.svg')); ?>" alt="Checked Icon" />
                                                                                </span>
                                                                            </label>
                                                                        </div>
                                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif; ?>

                                               <?php if(!empty($productsizes) && $productsizes->count() > 0): ?>
    <div class="pro-size" style="width: 100%;">
        <div class="size_inner">
            <p>Size - <span class="attibute-name"></span></p>
            <div class="size-container">
                <div class="selector">
                    <?php $__currentLoopData = $productsizes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prosize): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // try multiple possible fields for variant price
                            $variantPrice = 0;
                            if (isset($prosize->price) && is_numeric($prosize->price) && (float)$prosize->price > 0) {
                                $variantPrice = (float)$prosize->price;
                            } elseif (isset($prosize->new_price) && is_numeric($prosize->new_price) && (float)$prosize->new_price > 0) {
                                $variantPrice = (float)$prosize->new_price;
                            } elseif (isset($prosize->selling_price) && is_numeric($prosize->selling_price) && (float)$prosize->selling_price > 0) {
                                $variantPrice = (float)$prosize->selling_price;
                            } elseif (isset($prosize->pivot) && isset($prosize->pivot->price) && is_numeric($prosize->pivot->price) && (float)$prosize->pivot->price > 0) {
                                $variantPrice = (float)$prosize->pivot->price;
                            }
                            // stock if available on size relation
                            $variantStock = isset($prosize->stock) ? (int)$prosize->stock : (isset($prosize->pivot->stock) ? (int)$prosize->pivot->stock : 0);
                            // label for size
                            $sizeLabel = $prosize->size ? ($prosize->size->sizeName ?? $prosize->size->size ?? '') : ($prosize->sizeName ?? ($prosize->size ?? ''));
                            $isOutOfStock = $variantStock <= 0;
                        ?>

                        <div class="selector-item" title="<?php echo e($isOutOfStock ? 'স্টক শেষ' : ''); ?>">
                            <input type="radio"
                                   id="f-option<?php echo e($prosize->id); ?>"
                                   value="<?php echo e($prosize->size ? $prosize->size->id : $prosize->id); ?>"
                                   name="product_size"
                                   class="selector-item_radio size-radio emptyalert"
                                   data-price="<?php echo e($variantPrice); ?>"
                                   data-stock="<?php echo e($variantStock); ?>"
                                   <?php echo e($loop->first && !$isOutOfStock ? 'checked' : ''); ?>

                                   <?php if($isOutOfStock): ?> disabled <?php endif; ?>
                                   required />
                            <label for="f-option<?php echo e($prosize->id); ?>" 
                                   class="selector-item_label"
                                   style="<?php if($isOutOfStock): ?> opacity: 0.5; cursor: not-allowed; <?php endif; ?>">
                                <?php echo e($sizeLabel); ?>

                            </label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
                                                <div class="pro_brand">
                                                    <p>Brand : <?php echo e(optional($details->brand)->name ?? 'N/A'); ?></p>
                                                </div>

                                                <div class="row">
                                                    <div class="qty-cart col-sm-12">
                                                        <div class="quantity">
                                                            <span class="minus">-</span>
                                                            <input type="text" id="qty_input" name="qty" value="1" />
                                                            <span class="plus">+</span>
                                                        </div>
                                                    </div>

                                                       <div class="details-action-row single_product col-sm-12" style="margin-top: 20px;">
                                                        <input type="submit" 
                                                            id="add_to_cart_btn" 
                                                            class="btn add_cart_btn addToCartBtn"
                                                            name="add_cart"
                                                            value="কার্টে যোগ করুন" />

                                                        <input type="submit" 
                                                            id="order_now_btn" 
                                                            class="btn order_now_btn order_now_btn_m addToCartBtn"
                                                            name="order_now"
                                                            value="অর্ডার করুন" />
                                                       </div>
                                                </div>

                                                <div class="mt-md-2 mt-2">
                                                    <h4 class="font-weight-bold">
                                                        <a class="btn btn-success w-100 call_now_btn"
                                                            href="https://wa.me/<?php echo e(optional($contact)->phone ?? ''); ?>" target="_blank">
                                                            <i class="fab fa-whatsapp" style="color: #25D366; font-size: 18px;"></i>
                                                            <?php echo e(optional($contact)->phone ?? 'N/A'); ?>

                                                        </a>
                                                    </h4>
                                                </div>

                                                <div class="mt-md-2 mt-2">
                                                    <div class="del_charge_area">
                                                        <!-- Premium Trust Box -->
                                                        <div class="trust-box">
                                                            <div class="trust-item">
                                                                <span class="trust-icon">✔</span>
                                                                ক্যাশ অন ডেলিভারি (COD)
                                                            </div>
                                                            <div class="trust-item">
                                                                <span class="trust-icon">✔</span>
                                                                ৭ দিনের রিপ্লেসমেন্ট গ্যারান্টি
                                                            </div>
                                                            <div class="trust-item">
                                                                <span class="trust-icon">✔</span>
                                                                প্যাকেট খুলে দেখে গ্রহণ করুন
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>


<div class="description-nav-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="description-nav">
                    <ul class="desc-nav-ul">
                        <li><a href="#description" target="_self">Description</a></li>
                        <li><a href="#writeReview" target="_self">Reviews (<?php echo e($reviews->count()); ?>) </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pro_details_area">
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                <div class="description tab-content details-action-box" id="description">
                    <h2>বিস্তারিত</h2>
                    <p><?php echo $details->description ?? ''; ?></p>
                </div>

                <div class="tab-content details-action-box" id="writeReview">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="section-head">
                                    <div class="title">
                                        <h2>Reviews (<?php echo e($reviews->count()); ?>)</h2>
                                        <p>Get specific details about this product from customers who own it.</p>
                                    </div>
                                    <div class="action">
                                        <div>
                                            <button type="button" class="details-action-btn question-btn btn-overlay"
                                                data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                Write a review
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <?php if($reviews->count() > 0): ?>
                                    <div class="customer-review">
                                        <div class="row">
                                            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="col-sm-12 col-12">
                                                    <div class="review-card">
                                                        <p class="reviewer_name"><i data-feather="message-square"></i>
                                                            <?php echo e($review->name); ?></p>
                                                        <p class="review_data"><?php echo e(optional($review->created_at)->format('d-m-Y')); ?></p>
                                                        <p class="review_star"><?php echo str_repeat('<i class="fa-solid fa-star"></i>', (int)($review->ratting ?? 0)); ?></p>
                                                        <p class="review_content"><?php echo e($review->review); ?></p>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="empty-content">
                                        <i class="fa fa-clipboard-list"></i>
                                        <p class="empty-text">This product has no reviews yet. Be the first one to write a review.</p>
                                    </div>
                                <?php endif; ?>

                                
                                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Your review</h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="insert-review">
                                                    <?php if(Auth::guard('customer')->user()): ?>
                                                        <form action="<?php echo e(route('customer.review')); ?>" id="review-form"
                                                            method="POST">
                                                            <?php echo csrf_field(); ?>
                                                            <input type="hidden" name="product_id" value="<?php echo e($details->id ?? 0); ?>">
                                                            <div class="fz-12 mb-2">
                                                                <div class="rating">
                                                                    <label title="Excelent">
                                                                        ☆
                                                                        <input required type="radio" name="ratting" value="5" />
                                                                    </label>
                                                                    <label title="Best">
                                                                        ☆
                                                                        <input required type="radio" name="ratting" value="4" />
                                                                    </label>
                                                                    <label title="Better">
                                                                        ☆
                                                                        <input required type="radio" name="ratting" value="3" />
                                                                    </label>
                                                                    <label title="Very Good">
                                                                        ☆
                                                                        <input required type="radio" name="ratting" value="2" />
                                                                    </label>
                                                                    <label title="Good">
                                                                        ☆
                                                                        <input required type="radio" name="ratting" value="1" />
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Message:</label>
                                                                <textarea required class="form-control radius-lg" name="review" id="message-text"></textarea>
                                                                <span id="validation-message" style="color: red;"></span>
                                                            </div>
                                                            <div class="form-group">
                                                                <button class="details-review-button" type="submit">Submit Review</button>
                                                            </div>
                                                        </form>
                                                    <?php else: ?>
                                                        <a class="customer-login-redirect" href="<?php echo e(route('customer.login')); ?>">Login to Post Your Review</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="col-sm-4">
                <div class="pro_vide">
                    <h2>ভিডিও</h2>
                    <?php if(!empty($details->pro_video)): ?>
                        <iframe width="100%" height="315"
                            src="https://www.youtube.com/embed/<?php echo e($details->pro_video); ?>"
                            title="YouTube video player" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen></iframe>
                    <?php else: ?>
                        <p>No video available</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="related-product-section">
    <div class="container">
        <div class="row">
            <div class="related-title">
                <h5>Related Product</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="product-inner owl-carousel related_slider">
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Compute display min/max from product fields or from variant sizes
                            $displayMin = null;
                            $displayMax = null;
                            $single     = null;
                            $oldV       = isset($value->old_price) ? (float)$value->old_price : 0;

                            // prefer explicit product-level price_min/price_max if present
                            if (isset($value->price_min) && $value->price_min !== null && $value->price_min !== '') {
                                $displayMin = (float) $value->price_min;
                            }
                            if (isset($value->price_max) && $value->price_max !== null && $value->price_max !== '') {
                                $displayMax = (float) $value->price_max;
                            }

                            // If min/max not present, try to compute from variants (prosizes)
                            if (($displayMin === null || $displayMax === null) && !empty($value->prosizes) && $value->prosizes->count()) {
                                $prices = [];
                                foreach ($value->prosizes as $s) {
                                    // try pivot->price, then common fields
                                    if (isset($s->pivot) && isset($s->pivot->price) && is_numeric($s->pivot->price) && (float)$s->pivot->price > 0) {
                                        $prices[] = (float)$s->pivot->price;
                                    } elseif (isset($s->price) && is_numeric($s->price) && (float)$s->price > 0) {
                                        $prices[] = (float)$s->price;
                                    } elseif (isset($s->new_price) && is_numeric($s->new_price) && (float)$s->new_price > 0) {
                                        $prices[] = (float)$s->new_price;
                                    } elseif (isset($s->selling_price) && is_numeric($s->selling_price) && (float)$s->selling_price > 0) {
                                        $prices[] = (float)$s->selling_price;
                                    }
                                }
                                if (!empty($prices)) {
                                    if ($displayMin === null) $displayMin = min($prices);
                                    if ($displayMax === null) $displayMax = max($prices);
                                }
                            }

                            // Final fallback: product->new_price
                            if ($displayMin === null && $displayMax === null) {
                                if (isset($value->new_price) && is_numeric($value->new_price) && (float)$value->new_price > 0) {
                                    $single = (float)$value->new_price;
                                } else {
                                    $single = null;
                                }
                            } else {
                                // if only one bound present, treat it as single
                                if ($displayMin !== null && $displayMax === null) $single = $displayMin;
                                if ($displayMax !== null && $displayMin === null) $single = $displayMax;
                            }

                            // Discount calculation
                            $discountV = 0;
                            if ($oldV > 0 && $displayMin !== null && $oldV > $displayMin) {
                                $discountV = (($oldV - $displayMin) * 100) / $oldV;
                            }

                            // small formatter (no .00)
                            if (! function_exists('fmtNoDecimal')) {
                                function fmtNoDecimal($v) { return number_format((int) round($v), 0); }
                            }
                        ?>

                        <div class="product_item wist_item wow fadeInDown" data-wow-duration="1.5s" data-wow-delay="0.<?php echo e($key); ?>s">
                            <div class="product_item_inner">
                                <?php if($oldV > 0 && $discountV > 0): ?>
                                <div class="sale-badge">
                                    <div class="sale-badge-inner">
                                        <div class="sale-badge-box">
                                            <span class="sale-badge-text">
                                                <p><?php echo e(number_format($discountV, 0)); ?>%</p>
                                                ছাড়
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="pro_img">
                                    <a href="<?php echo e(route('product', optional($value)->slug ?? '')); ?>">
                                        <img src="<?php echo e(asset(optional($value->image)->image ?: 'images/no-image-found.png')); ?>"
                                            alt="<?php echo e($value->name ?? ''); ?>" />
                                    </a>
                                </div>

                                <div class="pro_des">
                                    <div class="pro_name">
                                        <a href="<?php echo e(route('product', optional($value)->slug ?? '')); ?>"><?php echo e(Str::limit($value->name ?? '', 80)); ?></a>
                                    </div>

                                    
                                    <div class="pro_price">
                                        <p>
                                            <?php if($displayMin !== null && $displayMax !== null && $displayMin != $displayMax): ?>
                                                
                                                <span class="price-range">৳ <?php echo e(fmtNoDecimal($displayMin)); ?> - ৳ <?php echo e(fmtNoDecimal($displayMax)); ?></span>
                                            <?php elseif(isset($single) && $single !== null && $single > 0): ?>
                                                
                                                <?php if($oldV > 0 && $oldV > $single): ?>
                                                    <del>৳ <?php echo e(fmtNoDecimal($oldV)); ?></del>
                                                    <span class="new-price"> ৳ <?php echo e(fmtNoDecimal($single)); ?></span>
                                                <?php else: ?>
                                                    <span class="new-price">৳ <?php echo e(fmtNoDecimal($single)); ?></span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                
                                                <span class="new-price">—</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    

                                </div>
                            </div>

                            <?php if(!$value->prosizes->isEmpty() || !$value->procolors->isEmpty()): ?>
                                <div class="pro_btn">
                                    <div class="cart_btn order_button">
                                        <a href="<?php echo e(route('product', optional($value)->slug ?? '')); ?>" class="addcartbutton">অর্ডার করুন</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="pro_btn">
                                    <form action="<?php echo e(route('cart.store')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?php echo e($value->id); ?>" />
                                        <input type="hidden" name="qty" value="1" />
                                        <input type="hidden" name="order_now" value="1" />
                                        <button type="submit">অর্ডার করুন</button>
                                    </form>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>



<?php $__env->stopSection(); ?>

<?php $__env->startPush('script'); ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    // Disable Panzoom on mobile/touch to stop drag/move
    var isTouch = ('ontouchstart' in window) || (navigator.maxTouchPoints && navigator.maxTouchPoints > 0) || window.matchMedia('(pointer:coarse)').matches;
    var img = document.querySelector('.panzoom-img');
    if (!img) return;

    if (!isTouch) {
        // Desktop only: enable Panzoom
        var panzoomInstance = Panzoom(img, {
            maxScale: 3,
            minScale: 1,
            step: 0.3,
        });

        var parent = img.parentElement;
        parent.addEventListener('wheel', function(e){
            if (!e.ctrlKey) return;
            e.preventDefault();
            panzoomInstance.zoomWithWheel(e);
        }, { passive: false });

        var last = 0;
        img.addEventListener('pointerup', function(e){
            var now = Date.now();
            if (now - last < 300) {
                var cur = panzoomInstance.getScale();
                if (cur > 1) panzoomInstance.zoom(1, { animate: true });
                else panzoomInstance.zoom(2, { animate: true });
            }
            last = now;
        }, { passive: true });
    } else {
        // Mobile: track swipe direction to decide whether to block or allow
        var wrapper = img.parentElement; // panzoom-wrap
        var touchStartX = 0, touchStartY = 0;
        var touchStartTime = 0;
        
        wrapper.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            touchStartTime = Date.now();
        }, { passive: true });
        
        wrapper.addEventListener('touchmove', function(e) {
            if (e.touches.length !== 1) return;
            
            var touchCurrentX = e.touches[0].clientX;
            var touchCurrentY = e.touches[0].clientY;
            var diffX = Math.abs(touchCurrentX - touchStartX);
            var diffY = Math.abs(touchCurrentY - touchStartY);
            
            // If vertical movement > horizontal, allow default scroll (don't prevent)
            // If horizontal movement > vertical, let carousel handle it naturally
            // CSS touch-action: pan-y will handle vertical automatically
            // Carousel will detect horizontal swipe
        }, { passive: true });
    }
});
</script>
<script src="<?php echo e(asset('public/frontEnd/js/owl.carousel.min.js')); ?>"></script>
<script src="<?php echo e(asset('public/frontEnd/js/zoomsl.min.js')); ?>"></script>

<script>
    $(document).ready(function() {
        $(".details_slider").owlCarousel({
            margin: 15,
            items: 1,
            loop: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
        });
        $(".indicator-item").on("click", function() {
            var slideIndex = $(this).data("id");
            $(".details_slider").trigger("to.owl.carousel", slideIndex);
        });
    });
</script>


<script>
(function($){
  $(function(){
    // --- CONFIG ---
    var AJAX_SIZE_PRICE_URL = "<?php echo e(route('ajax.size_price')); ?>";
    var CART_STORE_URL = "<?php echo e(route('cart.store')); ?>";

    if (typeof $ !== 'undefined' && $('meta[name="csrf-token"]').length) {
      $.ajaxSetup({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
          'Accept': 'application/json'
        }
      });
    }

    // remove dup handlers if any
    $(document).off('change', 'input[name="product_size"]');
    $(document).off('change', '.size-radio');
    $(document).off('submit', '.ajax-add-to-cart');

    // small helpers
    function toFixedNoDecimal(num){
      var v = parseFloat(num) || 0;
      return v.toFixed(0);
    }

    // ensure hidden inputs (already in blade but double-safety)
    if (!$('#selected_price').length) {
      $('<input>').attr({ type:'hidden', id:'selected_price', name:'selected_price', value: "<?php echo e($minPrice ?? $singlePrice ?? 0); ?>" }).appendTo('.ajax-add-to-cart:first');
    }
    if (!$('#selected_stock').length) {
      $('<input>').attr({ type:'hidden', id:'selected_stock', name:'selected_stock', value: "<?php echo e($details->stock ?? 0); ?>" }).appendTo('.ajax-add-to-cart:first');
    }
    if (!$('#product_id').length) {
      $('<input>').attr({ type:'hidden', id:'product_id', value: "<?php echo e($details->id ?? 0); ?>" }).appendTo('body');
    }

    // size change handler (uses AJAX fallback only if needed)
    $(document).on('change', 'input[name="product_size"], input[type="radio"].size-radio', function(){
      var $el = $(this);
      var sizeVal = $el.val();
      var productId = $('#product_id').val() || "<?php echo e($details->id ?? 0); ?>";

      var priceAttr = $el.data('price');
      var stockAttr = $el.data('stock');

      if (typeof priceAttr !== 'undefined' && priceAttr !== null && priceAttr !== '') {
        $('#display_price').text(toFixedNoDecimal(priceAttr));
        $('#selected_price').val(priceAttr);
      } else {
        if (!productId) return;
        $.ajax({
          url: AJAX_SIZE_PRICE_URL,
          type: 'GET',
          data: { product_id: productId, size_id: sizeVal },
          success: function(res){
            if (res && (res.status === 'ok' || res.status === 'success')) {
              var p = parseFloat(res.price) || 0;
              $('#display_price').text(toFixedNoDecimal(p));
              $('#selected_price').val(p);
              if (typeof res.stock !== 'undefined') {
                $('#selected_stock').val(res.stock);
                $('#qty_input').attr('max', res.stock);
              }
            } else {
              var base = parseFloat("<?php echo e($minPrice ?? $singlePrice ?? 0); ?>") || 0;
              $('#display_price').text(toFixedNoDecimal(base));
              $('#selected_price').val(base);
            }
          },
          error: function(xhr){
            console.error('size-price ajax error', xhr.status);
          }
        });
      }

      if (typeof stockAttr !== 'undefined') {
        var stock = parseInt(stockAttr) || 0;
        $('#selected_stock').val(stock);
        $('#qty_input').attr('max', stock);
        
        // Update stock status display
        var $stockStatus = $('.product-stock-status');
        if ($stockStatus.length) {
          if (stock > 0) {
            $stockStatus.html('<span style="color: #27ae60; display: inline-block;"><i class="fas fa-check-circle"></i> স্টকে আছে (' + stock + ' পিস)</span>');
            $('.ajax-add-to-cart').css({'pointer-events': 'auto', 'opacity': '1'});
          } else {
            $stockStatus.html('<span style="color: #e74c3c; display: inline-block;"><i class="fas fa-times-circle"></i> স্টক শেষ</span>');
            $('.ajax-add-to-cart').css({'pointer-events': 'none', 'opacity': '0.6'});
          }
        }
        
        if (stock <= 0) {
          $('#add_to_cart_btn, #order_now_btn').prop('disabled', true).addClass('disabled');
          if (typeof toastr !== 'undefined') toastr.warning('নির্বাচিত সাইজের স্টক শেষ');
        } else {
          $('#add_to_cart_btn, #order_now_btn').prop('disabled', false).removeClass('disabled');
        }
      }
    });

    // auto select first size
    (function(){
      var $first = $('input[name="product_size"]:checked').first();
      if (!$first.length) $first = $('input[name="product_size"]:not(:disabled)').first();
      if ($first.length) $first.prop('checked', true).trigger('change');
    })();

    // ajax add to cart
    $(document).on('click', '.ajax-add-to-cart :submit', function () {
      var $btn = $(this);
      var $form = $btn.closest('form');
      $form.find('input[name="_clicked"]').remove();
      $('<input>').attr({ type:'hidden', name:'_clicked', value: $btn.attr('name') || '' }).appendTo($form);
    });

    $(document).on('submit', '.ajax-add-to-cart', function(e){
      e.preventDefault();
      var $form = $(this);
      var clicked = $form.find('input[name="_clicked"]').val() || (document.activeElement && document.activeElement.name) || 'add_cart';
      
      // Check stock before submitting
      var selectedStock = parseInt($('#selected_stock').val()) || 0;
      if (selectedStock <= 0) {
        if (typeof toastr !== 'undefined') toastr.error('এই পণ্যটি স্টকে নেই');
        return false;
      }
      
      var payload = {
        id: $form.find('input[name="id"]').val(),
        qty: $form.find('input[name="qty"]').val() || 1,
        product_size: $form.find('input[name="product_size"]:checked').val() || null,
        product_color: $form.find('input[name="product_color"]:checked').val() || null,
        selected_price: $('#selected_price').val() || null,
        selected_stock: $('#selected_stock').val() || null
      };
      if (clicked === 'order_now') payload.order_now = 1;

      var $buttons = $form.find(':submit').prop('disabled', true);

      $.post(CART_STORE_URL, payload)
      .done(function(res){
        if (res && res.redirect) {
          window.location.href = res.redirect; return;
        }
        if (res && res.success) {
          if (typeof toastr !== 'undefined') toastr.success(res.message || 'Added to cart');
          if (typeof res.cart_count !== 'undefined') {
            $('#cart-count').text(res.cart_count);
            $('.cart-count').text(res.cart_count);
          }
        } else {
          if (typeof toastr !== 'undefined') toastr.error(res.message || 'Could not add to cart');
        }
      })
      .fail(function(xhr){
        var msg = "Request failed";
        if (xhr && xhr.responseJSON) {
          if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
          else if (xhr.responseJSON.errors) {
            var arr = []; $.each(xhr.responseJSON.errors, function(k,v){ arr.push(Array.isArray(v) ? v.join(', ') : v); });
            msg = arr.join(' / ');
          }
        } else if (xhr.status === 419) {
          msg = "Session expired. Refresh page.";
        }
        if (typeof toastr !== 'undefined') toastr.error(msg); else alert(msg);
      })
      .always(function(){
        $buttons.prop('disabled', false);
        $form.find('input[name="_clicked"]').remove();
      });
    });

  });
})(jQuery);
</script>


<script>
    $(document).ready(function() {
        $(".related_slider").owlCarousel({
            margin: 10,
            items: 6,
            loop: true,
            dots: true,
            nav: true,
            autoplay: true,
            autoplayTimeout: 6000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: { 0:{items:2,nav:true}, 600:{items:3,nav:false}, 1000:{items:6,nav:true,loop:true} }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $(".minus").click(function() {
            var $input = $(this).parent().find("input");
            var count = parseInt($input.val()) - 1;
            count = count < 1 ? 1 : count;
            $input.val(count).change();
            return false;
        });
        $(".plus").click(function() {
            var $input = $(this).parent().find("input");
            $input.val(parseInt($input.val()) + 1).change();
            return false;
        });
    });
</script>


<script>
    (function(){
        var isTouch = ('ontouchstart' in window) || (navigator.maxTouchPoints && navigator.maxTouchPoints > 0) || window.matchMedia('(pointer:coarse)').matches;
        var isSmall = window.matchMedia('(max-width: 767px)').matches;

        if (!(isTouch || isSmall)) {
            // Desktop: enable gentle inner zoom
            $(".block__pic").imagezoomsl({
                zoomrange: [1.6, 2],
                innerzoom: true,
                magnifiersize: [150, 150],
                magnifierpos: "right",
            });
        }
        // On mobile, Panzoom is now used instead of imagezoomsl or scale
    })();
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/kurishop/public_html/resources/views/frontEnd/layouts/pages/details.blade.php ENDPATH**/ ?>