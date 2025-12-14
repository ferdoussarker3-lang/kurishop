<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Error suppression for third-party scripts (must be first) -->
        <script>
            // Polyfill for undefined variables from third-party scripts
            window.MDN = window.MDN || {};
            
            // Suppress errors from third-party libraries
            window.addEventListener('error', function(e) {
                if (e.message && (e.message.includes('is not defined') || e.message.includes('is undefined'))) {
                    e.preventDefault();
                    return true;
                }
            }, true);
        </script>
        
        <!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TDSVSW6S');</script>
<!-- End Google Tag Manager -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
        <title><?php echo $__env->yieldContent('title'); ?> - <?php echo e($generalsetting->name); ?></title>
        <!-- App favicon -->

        <link rel="shortcut icon" href="<?php echo e(asset($generalsetting->favicon)); ?>" alt="Super Ecommerce Favicon" />
        <meta name="author" content="Super Ecommerce" />
        <?php
            $canonicalUrl = trim($__env->yieldContent('canonical'));
            if (empty($canonicalUrl)) {
                $canonicalUrl = url()->current();
            }
        ?>
        <link rel="canonical" href="<?php echo e($canonicalUrl); ?>" />
        <?php echo $__env->yieldPushContent('seo'); ?> 
        <?php echo $__env->yieldPushContent('css'); ?>
        
        <!-- Preload critical CSS for faster FCP -->
        <link rel="preload" href="<?php echo e(asset('public/build/assets/app-67dcdfd2.css')); ?>" as="style" onload="this.onload=null;this.rel='stylesheet'" />
        <noscript><link rel="stylesheet" href="<?php echo e(asset('public/build/assets/app-67dcdfd2.css')); ?>" /></noscript>
        
        <!-- 1. Framework (Bootstrap) -->
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/bootstrap.min.css')); ?>" />
        
        <!-- 2. Icon Library (Font Awesome) -->
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/all.min.css')); ?>" />

        <!-- 3. Plugins & Utilities -->
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/animate.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/owl.carousel.min.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/owl.theme.default.min.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/select2.min.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/toastr.min.css" />
        
        <!-- 4. Custom Theme Styles -->
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/wsit-menu.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/mobile-menu.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/style.css')); ?>" />
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/main.css')); ?>" />
        
        <!-- 5. Responsive (Mobile) - LAST (highest specificity) -->
        <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/responsive.css')); ?>" />

        
        <!-- Preload LCP image (first banner) for faster paint -->
        <?php if(isset($sliders) && $sliders->isNotEmpty()): ?>
        <link rel="preload" as="image" href="<?php echo e(asset($sliders->first()->image)); ?>" fetchpriority="high" />
        <?php endif; ?>
        
        <!-- Owl Carousel Accessibility -->
        <style>
            /* Add aria-labels to owl carousel buttons via CSS */
            .owl-prev::before {
                content: "Previous Slide";
                display: none;
            }
            .owl-next::before {
                content: "Next Slide";
                display: none;
            }
        </style>
        <script>
            // Add aria-labels to ALL Owl Carousel buttons dynamically
            document.addEventListener('DOMContentLoaded', function() {
                // Function to add labels to carousel buttons
                function addCarouselLabels() {
                    var prevBtns = document.querySelectorAll('.owl-prev');
                    var nextBtns = document.querySelectorAll('.owl-next');
                    
                    prevBtns.forEach(function(btn) {
                        if (!btn.getAttribute('aria-label')) {
                            btn.setAttribute('aria-label', 'Previous Slide');
                            btn.removeAttribute('role'); // Remove role="presentation"
                        }
                    });
                    
                    nextBtns.forEach(function(btn) {
                        if (!btn.getAttribute('aria-label')) {
                            btn.setAttribute('aria-label', 'Next Slide');
                            btn.removeAttribute('role'); // Remove role="presentation"
                        }
                    });
                }
                
                // Run immediately
                addCarouselLabels();
                
                // Run again after a delay for dynamically loaded carousels
                setTimeout(addCarouselLabels, 500);
                setTimeout(addCarouselLabels, 1000);
            });
        </script>
        
        <!-- Font optimization -->
        <style>
            /* Font display swap for faster text rendering */
            /* Override Font Awesome faces to ensure swap */
            @font-face {
                font-family: "Font Awesome 6 Brands";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-brands-400.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-brands-400.ttf')); ?>') format('truetype');
            }
            @font-face {
                font-family: "Font Awesome 6 Free";
                font-style: normal;
                font-weight: 400;
                font-display: swap;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-regular-400.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-regular-400.ttf')); ?>') format('truetype');
            }
            @font-face {
                font-family: "Font Awesome 6 Free";
                font-style: normal;
                font-weight: 900;
                font-display: swap;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-solid-900.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-solid-900.ttf')); ?>') format('truetype');
            }
            /* Older FA aliases if used */
            @font-face {
                font-family: "Font Awesome 5 Brands";
                font-display: swap;
                font-weight: 400;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-brands-400.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-brands-400.ttf')); ?>') format('truetype');
            }
            @font-face {
                font-family: "Font Awesome 5 Free";
                font-display: swap;
                font-weight: 900;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-solid-900.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-solid-900.ttf')); ?>') format('truetype');
            }
            @font-face {
                font-family: "Font Awesome 5 Free";
                font-display: swap;
                font-weight: 400;
                src: url('<?php echo e(asset('public/frontEnd/webfonts/fa-regular-400.woff2')); ?>') format('woff2'),
                     url('<?php echo e(asset('public/frontEnd/webfonts/fa-regular-400.ttf')); ?>') format('truetype');
            }
        </style>
        
        <!-- Multi-Channel Chat Widget Styles -->
        <style>
            /* Main chat button container */
            .chat-widget-container {
                position: fixed;
                bottom: 100px;
                right: 30px;
                z-index: 999;
                display: none; /* Hidden by default */
            }
            
            /* Show only on desktop/tablet (min-width: 768px) */
            @media (min-width: 768px) {
                .chat-widget-container {
                    display: block;
                }
            }
            
            /* Main chat toggle button */
            .chat-toggle-btn {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: #FFF;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 28px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
            }
            
            .chat-toggle-btn:hover {
                transform: scale(1.1);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
            }
            
            .chat-toggle-btn.active {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            }
            
            /* Pulse animation for main button */
            @keyframes pulse {
                0% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0.7);
                }
                70% {
                    box-shadow: 0 0 0 15px rgba(102, 126, 234, 0);
                }
                100% {
                    box-shadow: 0 0 0 0 rgba(102, 126, 234, 0);
                }
            }
            
            .chat-toggle-btn {
                animation: pulse 2s infinite;
            }
            
            .chat-toggle-btn.active {
                animation: none;
            }
            
            /* Chat options menu */
            .chat-options-menu {
                position: absolute;
                bottom: 75px;
                right: 0;
                display: none;
                flex-direction: column;
                gap: 12px;
            }
            
            .chat-options-menu.active {
                display: flex;
                animation: slideUp 0.3s ease-out;
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Individual chat option button */
            .chat-option {
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                color: #FFF;
                text-decoration: none;
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
                transition: all 0.3s ease;
                position: relative;
            }
            
            .chat-option:hover {
                transform: translateX(-5px) scale(1.1);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            }
            
            /* WhatsApp */
            .chat-option.whatsapp {
                background-color: #25D366;
            }
            
            .chat-option.whatsapp:hover {
                background-color: #128C7E;
            }
            
            /* Messenger */
            .chat-option.messenger {
                background: linear-gradient(135deg, #00B2FF 0%, #006AFF 100%);
            }
            
            .chat-option.messenger:hover {
                background: linear-gradient(135deg, #006AFF 0%, #0052CC 100%);
            }
            
            /* Phone */
            .chat-option.phone {
                background-color: #34C759;
            }
            
            .chat-option.phone:hover {
                background-color: #28A745;
            }
            
            /* Telegram */
            .chat-option.telegram {
                background-color: #0088cc;
            }
            
            .chat-option.telegram:hover {
                background-color: #006699;
            }
            
            /* Tooltip labels */
            .chat-option::before {
                content: attr(data-label);
                position: absolute;
                right: 65px;
                background-color: #333;
                color: #FFF;
                padding: 6px 12px;
                border-radius: 4px;
                font-size: 13px;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
                font-family: Arial, sans-serif;
            }
            
            .chat-option:hover::before {
                opacity: 1;
            }
            
            /* Close icon rotation */
            .chat-toggle-btn i {
                transition: transform 0.3s ease;
            }
            
            .chat-toggle-btn.active i {
                transform: rotate(45deg);
            }
        </style>
    </head>
    <body class="gotop">
        <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TDSVSW6S"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
        <?php $subtotal = Cart::instance('shopping')->subtotal(); ?>
      <div class="mobile-menu">
                <div class="mobile-menu-logo">
                    <div class="logo-image">
                        <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" />
                    </div>
                    <div class="mobile-menu-close">
                        <i class="fa fa-times"></i>
                    </div>
                </div>
                <ul class="first-nav">
                    <li class="parent-category">
                        <a href="<?php echo e(route('all.products')); ?>" class="menu-category-name" style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa fa-th" style="font-size: 18px;"></i>
                            <span>All Products</span>
                        </a>
                    </li>
                    <?php $__currentLoopData = $menucategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="parent-category">
                        <a href="<?php echo e(url('category/'.$scategory->slug)); ?>" class="menu-category-name">
                            <img src="<?php echo e(asset($scategory->image)); ?>" alt="" class="side_cat_img" />
                            <?php echo e($scategory->name); ?>

                        </a>
                        <?php if($scategory->subcategories->count() > 0): ?>
                        <span class="menu-category-toggle">
                            <i class="fa fa-chevron-down"></i>
                        </span>
                        <?php endif; ?>
                        <ul class="second-nav" style="display: none;">
                            <?php $__currentLoopData = $scategory->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="parent-subcategory">
                                <a href="<?php echo e(url('subcategory/'.$subcategory->slug)); ?>" class="menu-subcategory-name"><?php echo e($subcategory->subcategoryName); ?></a>
                                <?php if($subcategory->childcategories->count() > 0): ?>
                                <span class="menu-subcategory-toggle"><i class="fa fa-chevron-down"></i></span>
                                <?php endif; ?>
                                <ul class="third-nav" style="display: none;">
                                    <?php $__currentLoopData = $subcategory->childcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="childcategory"><a href="<?php echo e(url('products/'.$childcat->slug)); ?>" class="menu-childcategory-name"><?php echo e($childcat->childcategoryName); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <header id="navbar_top">
            <div class="mobile-header sticky">
                <div class="mobile-logo">
                    <div class="menu-bar">
                        <button class="toggle" role="button" aria-label="Toggle Mobile Menu" aria-expanded="false" style="background: none; border: none; cursor: pointer;">
                            <i class="fa-solid fa-bars"></i>
                        </button>
                    </div>
                    <div class="menu-logo">
                        <a href="<?php echo e(route('home')); ?>" aria-label="Home - <?php echo e($generalsetting->name); ?>"><img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="<?php echo e($generalsetting->name); ?> Logo" /></a>
                    </div>
                    <div class="menu-bag">
                        <p class="margin-shopping">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span class="mobilecart-qty"><?php echo e(Cart::instance('shopping')->count()); ?></span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mobile-search">
                <form action="<?php echo e(route('search')); ?>">
                    <input type="text" placeholder="Search Product ... " value="" class="msearch_keyword msearch_click" name="keyword" />
                    <button type="submit" aria-label="Search Products"><i data-feather="search"></i></button>
                </form>
                <div class="search_result"></div>
            </div>

            

            <div class="main-header">
                <!-- header to end -->
                <div class="logo-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="logo-header">
                                    <div class="main-logo">
                                        <a href="<?php echo e(route('home')); ?>" aria-label="Home - <?php echo e($generalsetting->name); ?>"><img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="<?php echo e($generalsetting->name); ?> Logo" /></a>
                                    </div>
                                    <div class="main-search">
                                        <form action="<?php echo e(route('search')); ?>">
                                            <input type="text" placeholder="Search Product..." class="search_keyword search_click" name="keyword" />
                                            <button type="submit" aria-label="Search Products">
                                                <i data-feather="search"></i>
                                            </button>
                                        </form>
                                        <div class="search_result"></div>
                                    </div>
                                    <div class="header-list-items">
                                        <ul>
                                            <li class="track_btn">
                                                <a href="<?php echo e(route('customer.order_track')); ?>"> <i class="fa fa-truck"></i>Track Order</a>
                                            </li>
                                            <?php if(Auth::guard('customer')->user()): ?>
                                            <li class="for_order">
                                                <p>
                                                    <a href="<?php echo e(route('customer.account')); ?>">
                                                        <i class="fa-regular fa-user"></i>

                                                        <?php echo e(Str::limit(Auth::guard('customer')->user()->name,14)); ?>

                                                    </a>
                                                </p>
                                            </li>
                                            <?php else: ?>
                                            <li class="for_order">
                                                <p>
                                                    <a href="<?php echo e(route('customer.login')); ?>">
                                                        <i class="fa-regular fa-user"></i>
                                                        Login / Sign Up
                                                    </a>
                                                </p>
                                            </li>
                                            <?php endif; ?>

                                            <li class="cart-dialog" id="cart-qty">
                                                <a href="<?php echo e(route('customer.checkout')); ?>">
                                                    <p class="margin-shopping">
                                                        <i class="fa-solid fa-cart-shopping"></i>
                                                        <span><?php echo e(Cart::instance('shopping')->count()); ?></span>
                                                    </p>
                                                </a>
                                                <div class="cshort-summary">
                                                    <ul>
                                                        <?php $__currentLoopData = Cart::instance('shopping')->content(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li>
                                                            <a href=""><img src="<?php echo e(asset($value->options->image)); ?>" alt="" /></a>
                                                        </li>
                                                        <li><a href=""><?php echo e(Str::limit($value->name, 30)); ?></a></li>
                                                        <li>Qty: <?php echo e($value->qty); ?></li>
                                                        <li>
                                                            <p>৳<?php echo e($value->price); ?></p>
                                                            <button class="remove-cart cart_remove" data-id="<?php echo e($value->rowId); ?>"><i data-feather="x"></i></button>
                                                        </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <p><strong>সর্বমোট : ৳<?php echo e($subtotal); ?></strong></p>
                                                    <a href="<?php echo e(route('customer.checkout')); ?>" class="go_cart"> অর্ডার করুন </a>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="menu-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="catagory_menu">
                                    <ul>
                                        <li class="cat_bar ">
                                            <a href="<?php echo e(route('all.products')); ?>" style="display: flex; align-items: center; gap: 8px;">
                                                <i class="fa fa-th"></i>
                                                <span class="cat_head">All Products</span>
                                            </a>
                                        </li>
                                        <?php $__currentLoopData = $menucategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="cat_bar ">
                                            <a href="<?php echo e(url('category/' . $scategory->slug)); ?>"> 
                                                <span class="cat_head"><?php echo e($scategory->name); ?></span>
                                                <?php if($scategory->subcategories->count() > 0): ?>
                                                <i class="fa-solid fa-angle-down cat_down"></i>
                                                <?php endif; ?>
                                            </a>
                                            <?php if($scategory->subcategories->count() > 0): ?>
                                            <ul class="Cat_menu">
                                                <?php $__currentLoopData = $scategory->subcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li class="Cat_list cat_list_hover">
                                                    <a href="<?php echo e(url('subcategory/' . $subcat->slug)); ?>">
                                                        <span><?php echo e(Str::limit($subcat->subcategoryName, 25)); ?></span>
                                                        <?php if($subcat->childcategories->count() > 0): ?><i class="fa-solid fa-chevron-right cat_down"></i><?php endif; ?>
                                                    </a>
                                                    <?php if($subcat->childcategories->count() > 0): ?>
                                                    <ul class="child_menu">
                                                        <?php $__currentLoopData = $subcat->childcategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li class="child_main">
                                                            <a href="<?php echo e(url('products/'.$childcat->slug)); ?>"><?php echo e($childcat->childcategoryName); ?></a>
                                                            
                                                        </li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                    <?php endif; ?>
                                                </li>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </ul>
                                            <?php endif; ?>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- main-header end -->
        </header>
        <div id="content">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
            <!-- content end -->
        <footer>
            <div class="footer-top">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-4 mb-3 mb-sm-0">
                            <div class="footer-about">
                                <a href="<?php echo e(route('home')); ?>" aria-label="Home - <?php echo e($generalsetting->name); ?>">
                                    <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="<?php echo e($generalsetting->name); ?> Logo" />
                                </a>
                                <p><?php echo e($contact->address); ?></p>
                                <a href="tel:<?php echo e($contact->hotline); ?>" class="footer-hotlint"><?php echo e($contact->hotline); ?></a>
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-3 mb-3 mb-sm-0 col-6">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title"><a>Useful Link</a></li>
                                    <li>
                                        <a href="<?php echo e(route('contact')); ?>"> <a href="<?php echo e(route('contact')); ?>">Contact Us</a></a>
                                    </li>
                                    <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><a href="<?php echo e(route('page',['slug'=>$page->slug])); ?>"><?php echo e($page->name); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                        <!-- col end -->
                        <div class="col-sm-2 mb-3 mb-sm-0 col-6">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title"><a>Link</a></li>
                                    <?php $__currentLoopData = $pagesright; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <a href="<?php echo e(route('page',['slug'=>$value->slug])); ?>"><?php echo e($value->name); ?></a>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>

                        <!-- col end -->
                        <div class="col-sm-3 mb-3 mb-sm-0">
                            <div class="footer-menu">
                                <ul>
                                    <li class="title stay_conn"><a>Stay Connected</a></li>
                                </ul>
                                <ul class="social_link">
                                    <?php $__currentLoopData = $socialicons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="social_list">
                                        <a class="mobile-social-link" href="<?php echo e($value->link); ?>" aria-label="Follow us on <?php echo e($value->name ?? 'Social Media'); ?>" target="_blank" rel="noopener"><i class="<?php echo e($value->icon); ?>"></i></a>
                                    </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                                <div class="d_app">
                                    <h2>Download App</h2>
                                    <a href="#" aria-label="Download <?php echo e($generalsetting->name); ?> Mobile App" onclick="return false;">
                                        <img src="<?php echo e(asset('public/frontEnd/images/app-download.png')); ?>" alt="Download Mobile App" />
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- col end -->
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="copyright">
                                <p>Copyright © <?php echo e(date('Y')); ?> <?php echo e($generalsetting->name); ?>. All rights reserved.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <div class="footer_nav">
            <ul>
                <li>
                    <button class="toggle" role="button" aria-label="Toggle Categories Menu" aria-expanded="false" style="background: none; border: none; cursor: pointer; color: inherit; width: 100%; text-align: center; padding: 0;">
                        <span>
                            <i class="fa-solid fa-bars"></i>
                        </span>
                        <span>Category</span>
                    </button>
                </li>

                <li>
                    <a href="https://wa.me/<?php echo e(optional($contact)->phone); ?>" target="_blank">
                        <span>
                            <i class="fab fa-whatsapp footer-whatsapp"></i>
                           </span>
                           <span>WhatsApp</span>
                    </a>
                </li>

                <li class="mobile_home">
                    <a href="<?php echo e(route('home')); ?>">
                        <span><i class="fa-solid fa-home"></i></span> <span>Home</span>
                    </a>
                </li>

                <li>
                    <a href="<?php echo e(route('customer.checkout')); ?>">
                        <span>
                            <i class="fa-solid fa-cart-shopping"></i>
                        </span>
                        <span>Cart (<b class="mobilecart-qty"><?php echo e(Cart::instance('shopping')->count()); ?></b>)</span>
                    </a>
                </li>
                <?php if(Auth::guard('customer')->user()): ?>
                <li>
                    <a href="<?php echo e(route('customer.account')); ?>">
                        <span>
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span>Account</span>
                    </a>
                </li>
                <?php else: ?>
                <li>
                    <a href="<?php echo e(route('customer.login')); ?>">
                        <span>
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span>Login</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
        

        <div class="scrolltop" style="">
            <div class="scroll">
                <i class="fa fa-angle-up"></i>
            </div>
        </div>
        
        <!-- Multi-Channel Chat Widget (Desktop Only) -->
        <div class="chat-widget-container">
            <!-- Chat Options Menu (Hidden by default) -->
            <div class="chat-options-menu" id="chatOptionsMenu">
                    <?php if(optional($contact)->telegram): ?>
                    <a href="https://t.me/<?php echo e(optional($contact)->telegram); ?>" target="_blank" class="chat-option telegram" data-label="Telegram">
                    <i class="fab fa-telegram-plane"></i>
                </a>
                    <?php endif; ?>
                <a href="tel:<?php echo e(optional($contact)->phone); ?>" class="chat-option phone" data-label="Call Us">
                    <i class="fas fa-phone-alt"></i>
                </a>
                    <?php if(optional($contact)->messenger): ?>
                    <a href="https://m.me/<?php echo e(optional($contact)->messenger); ?>" target="_blank" class="chat-option messenger" data-label="Messenger">
                    <i class="fab fa-facebook-messenger"></i>
                </a>
                    <?php endif; ?>
                <a href="https://wa.me/<?php echo e(optional($contact)->phone); ?>?text=Hello, I have a question" target="_blank" class="chat-option whatsapp" data-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
            </div>
            
            <!-- Main Toggle Button -->
            <div class="chat-toggle-btn" id="chatToggleBtn">
                <i class="fas fa-comment-dots"></i>
            </div>
        </div>

        <!-- /. fixed sidebar -->

        <div id="custom-modal"></div>
        <div id="page-overlay"></div>
        <div id="loading"><div class="custom-loader"></div></div>

        <script src="<?php echo e(asset('public/frontEnd/js/jquery-3.6.3.min.js')); ?>"></script>
        <script src="<?php echo e(asset('public/frontEnd/js/bootstrap.min.js')); ?>" defer></script>
        <script src="<?php echo e(asset('public/frontEnd/js/owl.carousel.min.js')); ?>" defer></script>
        <script src="<?php echo e(asset('public/frontEnd/js/mobile-menu.js')); ?>" defer></script>
        <script src="<?php echo e(asset('public/frontEnd/js/wsit-menu.js')); ?>" defer></script>
        <script src="<?php echo e(asset('public/frontEnd/js/mobile-menu-init.js')); ?>" defer></script>
        <script src="<?php echo e(asset('public/frontEnd/js/wow.min.js')); ?>" defer></script>
        <script>
            new WOW().init();
        </script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <!-- feather icon -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.29.0/feather.min.js"></script>
        <script>
            feather.replace();
        </script>
        <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/toastr.min.js"></script>
        <?php echo Toastr::message(); ?> <?php echo $__env->yieldPushContent('script'); ?>
        <script>
            $(".quick_view").on("click", function () {
                var id = $(this).data("id");
                $("#loading").show();
                if (id) {
                    $.ajax({
                        type: "GET",
                        data: { id: id },
                        url: "<?php echo e(route('quickview')); ?>",
                        success: function (data) {
                            if (data) {
                                $("#custom-modal").html(data);
                                $("#custom-modal").show();
                                $("#loading").hide();
                                $("#page-overlay").show();
                            }
                        },
                    });
                }
            });
        </script>
        <!-- quick view end -->
        <!-- cart js start -->
        <script>
            // Use delegated handlers so newly-inserted cart markup still responds
            $(document).on('click', '.addcartbutton', function () {
                var id = $(this).data('id');
                var qty = 1;
                if (id) {
                    $.ajax({
                        cache: false,
                        type: 'GET',
                        url: "<?php echo e(url('add-to-cart')); ?>/" + id + "/" + qty,
                        dataType: 'json',
                        success: function (data) {
                            if (data) {
                                toastr.success('Success', 'Product add to cart successfully');
                                cart_count();
                                mobile_cart();
                                cart_summary();
                            }
                        },
                        error: function () {
                            toastr.error('Unable to add to cart. Try again.');
                            cart_count();
                            mobile_cart();
                        }
                    });
                }
            });

            $(document).on('click', '.cart_store', function () {
                var id = $(this).data('id');
                var qty = $(this).parent().find('input').val();
                if (id) {
                    $.ajax({
                        type: 'GET',
                        data: { id: id, qty: qty ? qty : 1 },
                        url: "<?php echo e(route('cart.store')); ?>",
                        dataType: 'html',
                        success: function (data) {
                            // server returns updated cart HTML; refresh fragments
                            if (data) {
                                toastr.success('Success', 'Product add to cart succfully');
                                // update cart fragment if present
                                try { $('.cartlist').html(data); } catch (e) {}
                                cart_count();
                                mobile_cart();
                                cart_summary();
                            }
                        },
                        error: function (xhr) {
                            toastr.error('Unable to add to cart. Try again.');
                        }
                    });
                }
            });

            $(document).on('click', '.cart_remove', function () {
                var id = $(this).data('id');
                if (id) {
                    $.ajax({
                        type: 'GET',
                        data: { id: id },
                        url: "<?php echo e(route('cart.remove')); ?>",
                        dataType: 'html',
                        success: function (data) {
                            if (data) {
                                $('.cartlist').html(data);
                            }
                            cart_count();
                            mobile_cart();
                            cart_summary();
                            toastr.success('Item removed successfully');
                        },
                        error: function (xhr) {
                            // graceful fallback: show error and refresh count
                            toastr.error('Unable to remove item. Try again.');
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        }
                    });
                }
            });

            $(document).on('click', '.cart_increment', function () {
                var id = $(this).data('id');
                if (id) {
                    $.ajax({
                        type: 'GET',
                        data: { id: id },
                        url: "<?php echo e(route('cart.increment')); ?>",
                        dataType: 'html',
                        success: function (data) {
                            if (data) {
                                $('.cartlist').html(data);
                            }
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        },
                        error: function () { 
                            toastr.error('Unable to update quantity');
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        }
                    });
                }
            });

            $(document).on('click', '.cart_decrement', function () {
                var id = $(this).data('id');
                if (id) {
                    $.ajax({
                        type: 'GET',
                        data: { id: id },
                        url: "<?php echo e(route('cart.decrement')); ?>",
                        dataType: 'html',
                        success: function (data) {
                            if (data) {
                                $('.cartlist').html(data);
                            }
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        },
                        error: function () { 
                            toastr.error('Unable to update quantity');
                            cart_count();
                            mobile_cart();
                            cart_summary();
                        }
                    });
                }
            });

            function cart_count() {
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(route('cart.count')); ?>",
                    success: function (data) {
                        if (data) {
                            $("#cart-qty").html(data);
                        } else {
                            $("#cart-qty").empty();
                        }
                    },
                });
            }
            function mobile_cart() {
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(route('mobile.cart.count')); ?>",
                    success: function (data) {
                        if (data) {
                            $(".mobilecart-qty").html(data);
                        } else {
                            $(".mobilecart-qty").empty();
                        }
                    },
                });
            }
            function cart_summary() {
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(route('shipping.charge')); ?>",
                    dataType: "html",
                    success: function (response) {
                        if (response) {
                            $(".cart-summary").html(response);
                        }
                    },
                    error: function (xhr) {
                        console.log('Cart summary error:', xhr.status);
                    }
                });
            }
        </script>
        <!-- cart js end -->
        <script>
            // Desktop search - clear on focus AND hide placeholder
            $(".search_click").on("focus", function () {
                var $inp = $(this);
                // store original placeholder once
                if (!$inp.data('ph')) {
                    $inp.data('ph', $inp.attr('placeholder'));
                }
                $inp.attr('placeholder', ''); // hide placeholder strongly
                $inp.val('');
                $(".search_result").empty();
            }).on("blur", function () {
                var $inp = $(this);
                var orig = $inp.data('ph');
                if (orig) { $inp.attr('placeholder', orig); }
            });

            // Desktop search - search on keyup
            $(".search_keyword").on("keyup", function () {
                var keyword = $(this).val();
                if (keyword.length > 0) {
                    $.ajax({
                        type: "GET",
                        data: { keyword: keyword },
                        url: "<?php echo e(route('livesearch')); ?>",
                        success: function (products) {
                            if (products) {
                                $(".search_result").html(products);
                            } else {
                                $(".search_result").empty();
                            }
                        },
                    });
                }
            });

            // Mobile search - clear on focus AND hide placeholder
            $(".msearch_click").on("focus", function () {
                var $inp = $(this);
                if (!$inp.data('ph')) {
                    $inp.data('ph', $inp.attr('placeholder'));
                }
                $inp.attr('placeholder', '');
                $inp.val('');
                $(".search_result").empty();
            }).on("blur", function () {
                var $inp = $(this);
                var orig = $inp.data('ph');
                if (orig) { $inp.attr('placeholder', orig); }
            });

            // Mobile search - search on keyup
            $(".msearch_keyword").on("keyup", function () {
                var keyword = $(this).val();
                if (keyword.length > 0) {
                    $.ajax({
                        type: "GET",
                        data: { keyword: keyword },
                        url: "<?php echo e(route('livesearch')); ?>",
                        success: function (products) {
                            if (products) {
                                $("#loading").hide();
                                $(".search_result").html(products);
                            } else {
                                $(".search_result").empty();
                            }
                        },
                    });
                }
            });
        </script>
        <!-- search js start -->
        <script></script>
        <script></script>
        <script>
            $(".district").on("change", function () {
                var id = $(this).val();
                $.ajax({
                    type: "GET",
                    data: { id: id },
                    url: "<?php echo e(route('districts')); ?>",
                    success: function (res) {
                        if (res) {
                            $(".area").empty();
                            $(".area").append('<option value="">Select..</option>');
                            $.each(res, function (key, value) {
                                $(".area").append('<option value="' + key + '" >' + value + "</option>");
                            });
                        } else {
                            $(".area").empty();
                        }
                    },
                });
            });
        </script>
        <script>
            $(".toggle").on("click", function () {
                $("#page-overlay").show();
                $(".mobile-menu").addClass("active");
            });

            $("#page-overlay").on("click", function () {
                $("#page-overlay").hide();
                $(".mobile-menu").removeClass("active");
                $(".feature-products").removeClass("active");
            });

            $(".mobile-menu-close").on("click", function () {
                $("#page-overlay").hide();
                $(".mobile-menu").removeClass("active");
            });

            $(".mobile-filter-toggle").on("click", function () {
                $("#page-overlay").show();
                $(".feature-products").addClass("active");
            });
        </script>
        <script>
            $(document).ready(function () {
                $(".parent-category").each(function () {
                    const menuCatToggle = $(this).find(".menu-category-toggle");
                    const secondNav = $(this).find(".second-nav");

                    menuCatToggle.on("click", function () {
                        menuCatToggle.toggleClass("active");
                        secondNav.slideToggle("fast");
                        $(this).closest(".parent-category").toggleClass("active");
                    });
                });
                $(".parent-subcategory").each(function () {
                    const menuSubcatToggle = $(this).find(".menu-subcategory-toggle");
                    const thirdNav = $(this).find(".third-nav");

                    menuSubcatToggle.on("click", function () {
                        menuSubcatToggle.toggleClass("active");
                        thirdNav.slideToggle("fast");
                        $(this).closest(".parent-subcategory").toggleClass("active");
                    });
                });
            });
        </script>

    <script>
    const menuElement = document.querySelector("#menu");
    const openMenuLink = document.querySelector('a[href="#menu"]');

    if (menuElement && openMenuLink) {
        const menu = new MmenuLight(menuElement, "all");

        const navigator = menu.navigation({
            selectedClass: "Selected",
            slidingSubmenus: true,
            // theme: 'dark',
            title: "ক্যাটাগরি",
        });

        const drawer = menu.offcanvas({
            // position: 'left'
        });

        // Open the menu safely
        openMenuLink.addEventListener("click", (evnt) => {
            evnt.preventDefault();
            drawer.open();
        });
    } else {
        console.warn("⚠️ Mmenu: #menu element or toggle link not found.");
    }
</script>

        <script>
            // document.addEventListener("DOMContentLoaded", function () {
            //     window.addEventListener("scroll", function () {
            //         if (window.scrollY > 200) {
            //             document.getElementById("navbar_top").classList.add("fixed-top");
            //         } else {
            //             document.getElementById("navbar_top").classList.remove("fixed-top");
            //             document.body.style.paddingTop = "0";
            //         }
            //     });
            // });
            /*=== Main Menu Fixed === */
            // document.addEventListener("DOMContentLoaded", function () {
            //     window.addEventListener("scroll", function () {
            //         if (window.scrollY > 0) {
            //             document.getElementById("m_navbar_top").classList.add("fixed-top");
            //             // add padding top to show content behind navbar
            //             navbar_height = document.querySelector(".navbar").offsetHeight;
            //             document.body.style.paddingTop = navbar_height + "px";
            //         } else {
            //             document.getElementById("m_navbar_top").classList.remove("fixed-top");
            //             // remove padding top from body
            //             document.body.style.paddingTop = "0";
            //         }
            //     });
            // });
            /*=== Main Menu Fixed === */

            $(window).scroll(function () {
                if ($(this).scrollTop() > 50) {
                    $(".scrolltop:hidden").stop(true, true).fadeIn();
                } else {
                    $(".scrolltop").stop(true, true).fadeOut();
                }
            });
            $(function () {
                $(".scroll").click(function () {
                    $("html,body").animate({ scrollTop: $(".gotop").offset().top }, "1000");
                    return false;
                });
            });
        </script>
        <script>
            $(".filter_btn").click(function(){
               $(".filter_sidebar").addClass('active');
               $("body").css("overflow-y", "hidden");
            })
            $(".filter_close").click(function(){
               $(".filter_sidebar").removeClass('active');
               $("body").css("overflow-y", "auto");
            })
        </script>
        
        <!-- Multi-Channel Chat Widget Script -->
        <script>
            $(document).ready(function() {
                const chatToggleBtn = $('#chatToggleBtn');
                const chatOptionsMenu = $('#chatOptionsMenu');
                
                // Toggle chat options menu
                chatToggleBtn.on('click', function(e) {
                    e.stopPropagation();
                    $(this).toggleClass('active');
                    chatOptionsMenu.toggleClass('active');
                });
                
                // Close menu when clicking outside
                $(document).on('click', function(e) {
                    if (!$(e.target).closest('.chat-widget-container').length) {
                        chatToggleBtn.removeClass('active');
                        chatOptionsMenu.removeClass('active');
                    }
                });
                
                // Prevent menu close when clicking on options
                chatOptionsMenu.on('click', function(e) {
                    e.stopPropagation();
                });
            });
        </script>
        <!-- Vite built assets (Panzoom) -->
        <script src="<?php echo e(asset('public/build/assets/app-3b4ba612.js')); ?>"></script>
    </body>
</html>
<?php /**PATH /home/kurishop/public_html/resources/views/frontEnd/layouts/master.blade.php ENDPATH**/ ?>