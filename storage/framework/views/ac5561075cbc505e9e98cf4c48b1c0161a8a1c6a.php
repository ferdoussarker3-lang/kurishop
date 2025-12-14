<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />

    <title><?php echo $__env->yieldContent('title'); ?> - <?php echo e($generalsetting->name); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset($generalsetting->favicon)); ?>" />

    <!-- Bootstrap css -->
    <link href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- App css -->
    <link href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/app.min.css" rel="stylesheet" type="text/css" />
    <!-- icons -->
    <link href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- toastr css -->
    <link rel="stylesheet" href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/toastr.min.css" />
    <!-- custom css -->
    <link href="<?php echo e(asset('public/backEnd/')); ?>/assets/css/custom.css" rel="stylesheet" type="text/css" />
    <style>
      /* Force mobile header: menu left, logo center, icons right */
      @media (max-width: 767.98px) {
        .navbar-custom .container-fluid { position: relative !important; min-height: 64px !important; }
        .navbar-custom .topnav-menu.topnav-menu-left { position: absolute !important; left: 10px !important; top: 50% !important; transform: translateY(-50%) !important; margin: 0 !important; padding: 0 !important; }
        .navbar-custom .topnav-menu.topnav-menu-left li { margin: 0 !important; }
        .navbar-custom .topnav-menu.topnav-menu-left .button-menu-mobile { padding-left: 0 !important; margin-left: 0 !important; }
        .navbar-custom .logo-box { position: absolute !important; left: 50% !important; top: 50% !important; transform: translate(-50%, -50%) !important; margin: 0 !important; z-index: 20 !important; text-align: center !important; width: 60% !important; }
        .navbar-custom .logo-box a { display: inline-block !important; }
        .navbar-custom .logo-box img { max-height: 42px !important; height: auto !important; width: auto !important; }
        .navbar-custom .logo-box .logo-dark { display: none !important; }
        .navbar-custom .logo-box .logo-light { display: inline-block !important; }
        .navbar-custom .topnav-menu.float-end { position: absolute !important; right: 10px !important; top: 50% !important; transform: translateY(-50%) !important; margin: 0 !important; padding: 0 !important; }
      }
    </style>
    <!-- Head js -->
    <?php echo $__env->yieldContent('css'); ?>
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/head.js"></script>
    <!-- Google Tag Manager -->
    <?php $gtm = (isset($gtm_code) && $gtm_code->count()) ? $gtm_code->first()->code : 'GTM-TDSVSW6S'; ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?php echo e($gtm); ?>');</script>
    <!-- End Google Tag Manager -->
  

  </head>

  <!-- body start -->
  <body data-layout-mode="default" data-theme="light" data-layout-width="fluid" data-topbar-color="dark" data-menu-position="fixed" data-leftbar-color="light" data-leftbar-size="default" data-sidebar-user="false">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo e($gtm); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Begin page -->
    <div id="wrapper">
      <!-- Topbar Start -->
      <div class="navbar-custom">
        <div class="container-fluid">
          <ul class="list-unstyled topnav-menu float-end mb-0">
            <li class="dropdown d-inline-block d-lg-none">
              <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-search noti-icon"></i>
              </a>
              <div class="dropdown-menu dropdown-lg dropdown-menu-end p-0">
                <form class="p-3">
                  <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username" />
                </form>
              </div>
            </li>

            <li class="dropdown d-none d-lg-inline-block">
              <a class="nav-link dropdown-toggle arrow-none waves-effect waves-light" data-toggle="fullscreen" href="#">
                <i class="fe-maximize noti-icon"></i>
              </a>
            </li>

            <li class="dropdown notification-list topbar-dropdown">
              <a class="nav-link dropdown-toggle waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <i class="fe-bell noti-icon"></i>
                <span class="badge bg-danger rounded-circle noti-icon-badge"><?php echo e($neworder); ?></span>
              </a>
              <div class="dropdown-menu dropdown-menu-end dropdown-lg">
                <!-- item-->
                <div class="dropdown-item noti-title">
                  <h5 class="m-0">
                    <span class="float-end">
                      <a href="<?php echo e(Route::has('admin.orders') ? route('admin.orders',['slug'=>'pending']) : url('admin/orders?slug=pending')); ?>" class="text-dark">
                        <small>View All</small>
                      </a>
                    </span>
                    Orders
                  </h5>
                </div>

                <div class="noti-scroll" data-simplebar>
                  <?php $__currentLoopData = $pendingorder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $porder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <!-- item-->
                  <a href="<?php echo e(Route::has('admin.orders') ? route('admin.orders',['slug'=>'pending']) : url('admin/orders?slug=pending')); ?>" class="dropdown-item notify-item active">
                    <div class="notify-icon">
                      <img src="<?php echo e(asset($porder->customer?$porder->customer->image:'')); ?>" class="img-fluid rounded-circle" alt="" />
                    </div>
                    <p class="notify-details"><?php echo e($porder->customer?$porder->customer->name:''); ?></p>
                    <p class="text-muted mb-0 user-msg">
                      <small>Invoice : <?php echo e($porder->invoice_id); ?></small>
                    </p>
                  </a>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                  <!-- item-->
                </div>

                <!-- All-->
                <a href="<?php echo e(Route::has('admin.orders') ? route('admin.orders',['slug'=>'pending']) : url('admin/orders?slug=pending')); ?>" class="dropdown-item text-center text-primary notify-item notify-all">
                  View all
                  <i class="fe-arrow-right"></i>
                </a>
              </div>
            </li>

            <li class="dropdown notification-list topbar-dropdown">
              <a class="nav-link dropdown-toggle nav-user me-0 waves-effect waves-light" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                <img src="<?php echo e(asset(Auth::user()->image)); ?>" alt="user-image" class="rounded-circle" />
                <span class="pro-user-name ms-1"> <?php echo e(Auth::user()->name); ?> <i class="mdi mdi-chevron-down"></i> </span>
              </a>
              <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                <!-- item-->
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">Welcome !</h6>
                </div>

                <!-- item-->
               <a href="<?php echo e(url('admin/dashboard')); ?>" class="dropdown-item notify-item">
  <i class="fe-user"></i>
  <span>Dashboard</span>
</a>

                <!-- item-->
                <a href="<?php echo e(Route::has('change_password') ? route('change_password') : url('admin/change-password')); ?>" class="dropdown-item notify-item">
                  <i class="fe-settings"></i>
                  <span>Change Password</span>
                </a>

                <!-- item-->
                <a href="<?php echo e(Route::has('locked') ? route('locked') : url('/')); ?>" class="dropdown-item notify-item">
                    <i class="fe-lock"></i>
                    <span>Lock Screen</span>
                    </a>

                <div class="dropdown-divider"></div>

                <!-- item-->
                <a
                  href="<?php echo e(route('logout')); ?>"
                  onclick="event.preventDefault();
                  document.getElementById('logout-form').submit();"
                  class="dropdown-item notify-item"
                >
                  <i class="fe-log-out me-1"></i>
                  <span>Logout</span>
                </a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                  <?php echo csrf_field(); ?>
                </form>
              </div>
            </li>

            <!--<li class="dropdown notification-list">-->
            <!--    <a href="javascript:void(0);" class="nav-link right-bar-toggle waves-effect waves-light">-->
            <!--        <i class="fe-settings noti-icon"></i>-->
            <!--    </a>-->
            <!--</li>-->
          </ul>

          <!-- LOGO -->
          <div class="logo-box">
            <a href="<?php echo e(url('admin/dashboard')); ?>" class="logo logo-dark text-center">
              <span class="logo-sm">
                <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" height="50" />
                <!-- <span class="logo-lg-text-light">UBold</span> -->
              </span>
              <span class="logo-lg">
                <img src="<?php echo e(asset($generalsetting->dark_logo)); ?>" alt="" height="50" />
                <!-- <span class="logo-lg-text-light">U</span> -->
              </span>
            </a>

            <a href="<?php echo e(url('admin/dashboard')); ?>" class="logo logo-light text-center">
              <span class="logo-sm">
                <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" height="50" />
              </span>
              <span class="logo-lg">
                <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" alt="" height="50" />
              </span>
            </a>
          </div>

          <ul class="list-unstyled topnav-menu topnav-menu-left m-0">
            <li>
              <button class="button-menu-mobile waves-effect waves-light">
                <i class="fe-menu"></i>
              </button>
            </li>

            <li>
              <!-- Mobile menu toggle (Horizontal Layout)-->
              <a class="navbar-toggle nav-link" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
                <div class="lines">
                  <span></span>
                  <span></span>
                  <span></span>
                </div>
              </a>
              <!-- End mobile menu toggle-->
            </li>

            <li class="dropdown d-none d-xl-block">
              <a class="nav-link dropdown-toggle waves-effect waves-light" href="<?php echo e(Route::has('home') ? route('home') : url('/')); ?>" target="_blank"> <i data-feather="globe"></i> Visit Site </a>
            </li>
          </ul>
          <div class="clearfix"></div>
        </div>
      </div>
      <!-- end Topbar -->

      <!-- ========== Left Sidebar Start ========== -->
      <div class="left-side-menu">
        <div class="h-100" data-simplebar>
          <!-- User box -->
          <div class="user-box text-center">
            <img src="<?php echo e(asset('public/backEnd/')); ?>/assets/images/users/user-1.jpg" alt="user-img" title="Mat Helme" class="rounded-circle avatar-md" />
            <div class="dropdown">
              <a href="javascript: void(0);" class="text-dark dropdown-toggle h5 mt-2 mb-1 d-block" data-bs-toggle="dropdown"><?php echo e(Auth::user()->name); ?></a>
              <div class="dropdown-menu user-pro-dropdown">
                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="fe-user me-1"></i>
                  <span>My Account</span>
                </a>

                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="fe-settings me-1"></i>
                  <span>Settings</span>
                </a>

                <!-- item-->
                <a href="javascript:void(0);" class="dropdown-item notify-item">
                  <i class="fe-lock me-1"></i>
                  <span>Lock Screen</span>
                </a>

                <!-- item-->
                <a
                  href="<?php echo e(route('logout')); ?>"
                  onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"
                  class="dropdown-item notify-item"
                >
                  <i class="fe-log-out me-1"></i>
                  <span>Logout</span>
                </a>
                <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                  <?php echo csrf_field(); ?>
                </form>
              </div>
            </div>
            <p class="text-muted">Admin Head</p>
          </div>

          <!--- Sidemenu -->
          <div id="sidebar-menu">
            <ul id="side-menu">
              <li>
                <a href="<?php echo e(url('admin/dashboard')); ?>">
                  <i data-feather="airplay"></i>
                  <span> Dashboard </span>
                </a>
              </li>

              <li>
                <a href="#sidebar-orders" data-bs-toggle="collapse">
                  <i data-feather="shopping-cart"></i>
                  <span> Orders </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-orders">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('admin.orders') ? route('admin.orders',['slug'=>'all']) : url('admin/orders?slug=all')); ?>"><i data-feather="file-plus"></i> All Order</a>
                    </li>
                    <?php $__currentLoopData = $orderstatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li>
                      <a href="<?php echo e(Route::has('admin.orders') ? route('admin.orders',['slug'=>$value->slug]) : url('admin/orders?slug='.$value->slug)); ?>"><i data-feather="file-plus"></i><?php echo e($value->name); ?></a>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li>
                <a href="#siebar-product" data-bs-toggle="collapse">
                  <i data-feather="database"></i>
                  <span> Products </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-product">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('products.index') ? route('products.index') : url('admin/products')); ?>"><i data-feather="file-plus"></i> Product Manage</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('categories.index') ? route('categories.index') : url('admin/categories')); ?>"><i data-feather="file-plus"></i> Categories</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('subcategories.index') ? route('subcategories.index') : url('admin/subcategories')); ?>"><i data-feather="file-plus"></i> Subcategories</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('childcategories.index') ? route('childcategories.index') : url('admin/childcategories')); ?>"><i data-feather="file-plus"></i> Childcategories</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('brands.index') ? route('brands.index') : url('admin/brands')); ?>"><i data-feather="file-plus"></i> Brands</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('colors.index') ? route('colors.index') : url('admin/colors')); ?>"><i data-feather="file-plus"></i> Colors</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('sizes.index') ? route('sizes.index') : url('admin/sizes')); ?>"><i data-feather="file-plus"></i> Sizes</a>
                    </li>
                    
                    <li>
                      <a href="<?php echo e(Route::has('products.price_edit') ? route('products.price_edit') : url('admin/products/price-edit')); ?>"><i data-feather="file-plus"></i> Price Edit</a>
                    </li>
                    
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <?php
                $pending_reviews = \App\Models\Review::where('status', 'pending')->count();
              ?>
              <li>
                <a href="#sidebar-product-review" data-bs-toggle="collapse">
                  <i data-feather="star"></i>
                  <span> Reviews </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-product-review">
                  <ul class="nav-second-level">                   
                    <li>
                     
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('reviews.pending') ? route('reviews.pending') : url('/admin/reviews')); ?>">
                        <i data-feather="file-plus"></i> Create
                        </a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('reviews.index') ? route('reviews.index') : url('/admin/reviews')); ?>"><i data-feather="file-plus"></i> All Reviews</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-landing-page" data-bs-toggle="collapse">
                  <i data-feather="airplay"></i>
                  <span> Landing Page </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-landing-page">
                  <ul class="nav-second-level">                   
                    
                    <li>
                      <a href="<?php echo e(Route::has('campaign.create') ? route('campaign.create') : url('admin/campaign/create')); ?>"><i data-feather="file-plus"></i> Create</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('campaign.index') ? route('campaign.index') : url('admin/campaign')); ?>"><i data-feather="file-plus"></i> Campaign</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              
              <li>
                <a href="#sidebar-users" data-bs-toggle="collapse">
                  <i data-feather="user"></i>
                  <span> Users </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-users">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('users.index') ? route('users.index') : url('admin/users')); ?>"><i data-feather="file-plus"></i> User</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('roles.index') ? route('roles.index') : url('admin/roles')); ?>"><i data-feather="file-plus"></i> Roles</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('permissions.index') ? route('permissions.index') : url('admin/permissions')); ?>"><i data-feather="file-plus"></i> Permissions</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('customers.index') ? route('customers.index') : url('admin/customers')); ?>"><i data-feather="file-plus"></i> Customers</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items -->
              <li>
                <a href="#siebar-sitesetting" data-bs-toggle="collapse">
                  <i data-feather="settings"></i>
                  <span> Site Setting </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-sitesetting">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('settings.index') ? route('settings.index') : url('admin/settings')); ?>"><i data-feather="file-plus"></i> General Setting</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('pixels.index') ? route('pixels.index') : url('admin/pixels')); ?>"><i data-feather="file-plus"></i> Pixels Setting</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('socialmedias.index') ? route('socialmedias.index') : url('admin/socialmedias')); ?>"><i data-feather="file-plus"></i> Social Media</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('contact.index') ? route('contact.index') : url('admin/contact')); ?>"><i data-feather="file-plus"></i> Contact</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('pages.index') ? route('pages.index') : url('admin/pages')); ?>"><i data-feather="file-plus"></i> Create Page</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('shippingcharges.index') ? route('shippingcharges.index') : url('admin/shippingcharges')); ?>"><i data-feather="file-plus"></i> Shipping Charge</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('orderstatus.index') ? route('orderstatus.index') : url('admin/orderstatus')); ?>"><i data-feather="file-plus"></i> Order Status</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-api-integration" data-bs-toggle="collapse">
                  <i data-feather="save"></i>
                  <span> API Integration </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-api-integration">
                  <ul class="nav-second-level">                   
                    <li>
                      <a href="<?php echo e(Route::has('paymentgeteway.manage') ? route('paymentgeteway.manage') : url('admin/payment-gateway')); ?>"><i data-feather="file-plus"></i> Payment Gateway</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('smsgeteway.manage') ? route('smsgeteway.manage') : url('admin/sms-gateway')); ?>"><i data-feather="file-plus"></i> SMS Gateway</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('courierapi.manage') ? route('courierapi.manage') : url('admin/courier-api')); ?>"><i data-feather="file-plus"></i> Courier API</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sidebar-pixel-gtm" data-bs-toggle="collapse">
                  <i data-feather="save"></i>
                  <span> G. Pixel and GTM </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebar-pixel-gtm">
                  <ul class="nav-second-level">                   
                    <li>
                      <a href="<?php echo e(Route::has('tagmanagers.index') ? route('tagmanagers.index') : url('admin/tagmanagers')); ?>"><i data-feather="file-plus"></i> Tag Manager</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('pixels.index') ? route('pixels.index') : url('admin/pixels')); ?>"><i data-feather="file-plus"></i> Pixel Manage</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#siebar-banner" data-bs-toggle="collapse">
                  <i data-feather="image"></i>
                  <span> Banner & Ads </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="siebar-banner">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('banner_category.index') ? route('banner_category.index') : url('admin/banner-categories')); ?>"><i data-feather="file-plus"></i> Banner Category</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('banners.index') ? route('banners.index') : url('admin/banners')); ?>"><i data-feather="file-plus"></i> Banner & Ads</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
              <li>
                <a href="#sitebar-report" data-bs-toggle="collapse">
                  <i data-feather="pie-chart"></i>
                  <span> Reports </span>
                  <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sitebar-report">
                  <ul class="nav-second-level">
                    <li>
                      <a href="<?php echo e(Route::has('admin.stock_report') ? route('admin.stock_report') : url('admin/reports/stock')); ?>"><i data-feather="file-plus"></i> Stock Report</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('customers.ip_block') ? route('customers.ip_block') : url('admin/customers/ip-block')); ?>"><i data-feather="file-plus"></i> IP Block</a>
                    </li>
                    <li>
                      <a href="<?php echo e(Route::has('admin.order_report') ? route('admin.order_report') : url('admin/reports/orders')); ?>"><i data-feather="file-plus"></i> Order Reports</a>
                    </li>
                  </ul>
                </div>
              </li>
              <!-- nav items end -->
            </ul>
          </div>
          <!-- End Sidebar -->

          <div class="clearfix"></div>
        </div>
        <!-- Sidebar -left -->
      </div>
      <!-- Left Sidebar End -->

      <div class="content-page">
        <div class="content">
          <?php echo $__env->yieldContent('content'); ?>
        </div>
        <!-- content -->

        <!-- Footer Start -->
        <footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 text-end">&copy; <?php echo e($generalsetting->name); ?> </div>
            </div>
          </div>
        </footer>
        <!-- end Footer -->
      </div>
    </div>
    <!-- END wrapper -->

    <!-- Right Sidebar -->
    <div class="right-bar">
      <div data-simplebar class="h-100">
        <!-- Nav tabs -->
        <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
          <li class="nav-item">
            <a class="nav-link py-2" data-bs-toggle="tab" href="#chat-tab" role="tab">
              <i class="mdi mdi-message-text d-block font-22 my-1"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link py-2" data-bs-toggle="tab" href="#tasks-tab" role="tab">
              <i class="mdi mdi-format-list-checkbox d-block font-22 my-1"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link py-2 active" data-bs-toggle="tab" href="#settings-tab" role="tab">
              <i class="mdi mdi-cog-outline d-block font-22 my-1"></i>
            </a>
          </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content pt-0">
          <div class="tab-pane" id="chat-tab" role="tabpanel">
            <form class="search-bar p-3">
              <div class="position-relative">
                <input type="text" class="form-control" placeholder="Search..." />
                <span class="mdi mdi-magnify"></span>
              </div>
            </form>
          </div>

          <div class="tab-pane" id="tasks-tab" role="tabpanel">
            <h6 class="fw-medium p-3 m-0 text-uppercase">Working Tasks</h6>
          </div>
          <div class="tab-pane active" id="settings-tab" role="tabpanel">
            <h6 class="fw-medium px-3 m-0 py-2 font-13 text-uppercase bg-light">
              <span class="d-block py-1">Theme Settings</span>
            </h6>

            <div class="p-3">
              <div class="alert alert-warning" role="alert"><strong>Customize </strong> the overall color scheme, sidebar menu, etc.</div>

              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Color Scheme</h6>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-color" value="light" id="light-mode-check" checked />
                <label class="form-check-label" for="light-mode-check">Light Mode</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-color" value="dark" id="dark-mode-check" />
                <label class="form-check-label" for="dark-mode-check">Dark Mode</label>
              </div>

              <!-- Width -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Width</h6>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-width" value="fluid" id="fluid-check" checked />
                <label class="form-check-label" for="fluid-check">Fluid</label>
              </div>
              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="layout-width" value="boxed" id="boxed-check" />
                <label class="form-check-label" for="boxed-check">Boxed</label>
              </div>

              <!-- Menu positions -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Menus (Leftsidebar and Topbar) Positon</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="menu-position" value="fixed" id="fixed-check" checked />
                <label class="form-check-label" for="fixed-check">Fixed</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="menu-position" value="scrollable" id="scrollable-check" />
                <label class="form-check-label" for="scrollable-check">Scrollable</label>
              </div>

              <!-- Left Sidebar-->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Left Sidebar Color</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="light" id="light-check" />
                <label class="form-check-label" for="light-check">Light</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="dark" id="dark-check" checked />
                <label class="form-check-label" for="dark-check">Dark</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="brand" id="brand-check" />
                <label class="form-check-label" for="brand-check">Brand</label>
              </div>

              <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input" name="leftbar-color" value="gradient" id="gradient-check" />
                <label class="form-check-label" for="gradient-check">Gradient</label>
              </div>

              <!-- size -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Left Sidebar Size</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="default" id="default-size-check" checked />
                <label class="form-check-label" for="default-size-check">Default</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="condensed" id="condensed-check" />
                <label class="form-check-label" for="condensed-check">Condensed <small>(Extra Small size)</small></label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="leftbar-size" value="compact" id="compact-check" />
                <label class="form-check-label" for="compact-check">Compact <small>(Small size)</small></label>
              </div>

              <!-- User info -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Sidebar User Info</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="sidebar-user" value="fixed" id="sidebaruser-check" />
                <label class="form-check-label" for="sidebaruser-check">Enable</label>
              </div>

              <!-- Topbar -->
              <h6 class="fw-medium font-14 mt-4 mb-2 pb-1">Topbar</h6>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="topbar-color" value="dark" id="darktopbar-check" checked />
                <label class="form-check-label" for="darktopbar-check">Dark</label>
              </div>

              <div class="form-check form-switch mb-1">
                <input type="checkbox" class="form-check-input" name="topbar-color" value="light" id="lighttopbar-check" />
                <label class="form-check-label" for="lighttopbar-check">Light</label>
              </div>

              <div class="d-grid mt-4">
                <button class="btn btn-primary" id="resetBtn">Reset to Default</button>
                <a href="https://1.envato.market/uboldadmin" class="btn btn-danger mt-3" target="_blank"><i class="mdi mdi-basket me-1"></i> Purchase Now</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- end slimscroll-menu-->
    </div>
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
       <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- Then vendor bundle (which should contain plugins that depend on jQuery) -->
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/vendor.min.js"></script>

    <!-- Then your app script -->
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/app.min.js"></script>

    <!-- Page-level helper plugins (only if they are NOT already included in vendor.min.js) -->
    <!-- If vendor.min.js already includes Parsley / maxlength, DO NOT include these -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/parsley.js/2.9.2/parsley.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-maxlength/1.10.0/bootstrap-maxlength.min.js"></script>

    <!-- Toastr & SweetAlert (if not bundled in vendor/app) -->
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/toastr.min.js"></script>
    <script src="<?php echo e(asset('public/backEnd/')); ?>/assets/js/sweetalert.min.js"></script>

    <?php echo Toastr::message(); ?>


    <!-- Inline handlers (keep AFTER jQuery and vendor/app) -->
    <script type="text/javascript">
      console.log('jQuery loaded?', !!window.jQuery, window.jQuery ? jQuery.fn.jquery : null);

      // Confirm handlers — ensure the selectors exist, wrap in DOM ready
      jQuery(function($){
        $(document).on('click', '.delete-confirm', function (event) {
          var form = $(this).closest("form");
          event.preventDefault();
          swal({
            title: `Are you sure you want to delete this record?`,
            text: "If you delete this, it will be gone forever.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
          }).then((willDelete) => {
            if (willDelete) {
              form.submit();
            }
          });
        });

        $(document).on('click', '.change-confirm', function (event) {
          var form = $(this).closest("form");
          event.preventDefault();
          swal({
            title: `Are you sure you want to change this record?`,
            icon: "warning",
            buttons: true,
            dangerMode: true,
          }).then((willDelete) => {
            if (willDelete) {
              form.submit();
            }
          });
        });

        // Pathao handlers
        $('.pathaocity').on('change', function() {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(url('admin/pathao-city')); ?>?city_id=" + id,
                    success: function(res) {
                        if (res && res.data && res.data.data) {
                            $(".pathaozone").empty().append('<option value="">Select..</option>');
                            $.each(res.data.data, function(index, zone) {
                                $(".pathaozone").append('<option value="' + zone.zone_id + '">' + zone.zone_name + '</option>');
                            });
                            $('.pathaozone').trigger("chosen:updated");
                        } else {
                            $(".pathaoarea").empty();
                            $(".pathaozone").empty();
                        }
                    }
                });
            } else {
                 $(".pathaoarea").empty();
                 $(".pathaozone").empty();
            }
        });

        $('.pathaozone').on('change', function() {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    type: "GET",
                    url: "<?php echo e(url('admin/pathao-zone')); ?>?zone_id=" + id,
                    success: function(res) {
                        if (res && res.data && res.data.data) {
                            $(".pathaoarea").empty().append('<option value="">Select..</option>');
                            $.each(res.data.data, function(index, area) {
                                $(".pathaoarea").append('<option value="' + area.area_id + '">' + area.area_name + '</option>');
                            });
                            $('.pathaoarea').trigger("chosen:updated");
                        } else {
                            $(".pathaoarea").empty();
                        }
                    }
                });
            } else {
                $(".pathaoarea").empty();
            }
        });

      }); // end jQuery ready
    </script>

    <?php echo $__env->yieldContent('script'); ?>
  </body>
</html>
<?php /**PATH C:\xampp\htdocs\kurishop\resources\views/backEnd/layouts/master.blade.php ENDPATH**/ ?>