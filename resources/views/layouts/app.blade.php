<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel 9 User Roles and Permissions Tutorial') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600" rel="stylesheet" type="text/css" />

    <!-- MmenuLight CSS -->
    <link rel="stylesheet" href="https://unpkg.com/@mmenu/light/dist/mmenu-light.css" />

    <!-- Toastr CSS (for notifications) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" integrity="sha512-5t0x1Kf6m5W9h0JQ+gq3P6z+v3e0+Qm7z1nM0+Xz2ZQ8tN6g0Y6u0oX6sZlG6xg2hKQkJv5V0b2wXw1qK7v3w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* খুব হালকা কাস্টম স্টাইল — দরকারে পরিবর্তন করবেন */
        .navbar-laravel {
            background: #fff;
            border-bottom: 1px solid #e6e6e6;
        }
        .cart-count-badge {
            background: #ff5722;
            color: white;
            border-radius: 50%;
            padding: 2px 7px;
            font-size: 0.9rem;
            vertical-align: top;
            margin-left: 6px;
        }
    </style>
</head>
<body>
    <div id="app">

        <!-- MmenuLight Toggle Button (small screens) -->
        <a href="#menu" class="btn btn-outline-primary d-md-none my-2 mx-3">☰ মেনু</a>

        <!-- MmenuLight Sidebar Menu -->
        <nav id="menu" style="display:none;">
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                @guest
                    <li><a href="{{ route('login') }}">Login</a></li>
                    <li><a href="{{ route('register') }}">Register</a></li>
                @else
                    <li><a href="{{ route('users.index') }}">Manage Users</a></li>
                    <li><a href="{{ route('roles.index') }}">Manage Role</a></li>
                    <li><a href="{{ route('products.index') }}">Manage Product</a></li>
                    <li>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </nav>

        <!-- Bootstrap Navbar -->
        <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    Laravel 9 User Roles and Permissions - ItSolutionStuff.com
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto align-items-center">
                        @guest
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Manage Users</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('roles.index') }}">Manage Role</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Manage Product</a></li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                            </li>
                            <li class="nav-item nav-link">
                                {{ Auth::user()->name }}
                            </li>
                        @endguest

                        <!-- Cart icon / count (AJAX updates this span with id="cartCount") -->
                        <li class="nav-item ms-3">
                            <a class="nav-link position-relative" href="{{ route('cart.show') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                                  <path d="M0 1.5A.5.5 0 0 1 .5 1h1a.5.5 0 0 1 .485.379L2.89 5H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 14H4a.5.5 0 0 1-.491-.408L1.01 2H.5a.5.5 0 0 1-.5-.5zM3.14 6l1.25 6.5h7.22l1.25-6.5H3.14z"/>
                                </svg>
                                <span id="cartCount" class="cart-count-badge">{{ Cart::instance('shopping')->count() }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <!-- jQuery (Toastr depends on jquery) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
            integrity="sha256-/xUj+3OJ+Yk2m2p3xXr3pWzsl75r5q/gY3t2k2m2sA0="
            crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-5t0x1Kf6m5W9h0JQ+gq3P6z+v3e0+Qm7z1nM0+Xz2ZQ8tN6g0Y6u0oX6sZlG6xg2hKQkJv5V0b2wXw1qK7v3w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- MmenuLight JS -->
    <script src="https://unpkg.com/@mmenu/light"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const menuElement = document.querySelector("#menu");
            const openMenuLink = document.querySelector('a[href="#menu"]');

            if (menuElement && openMenuLink) {
                const menu = new MmenuLight(menuElement, "all");

                const navigator = menu.navigation({
                    selectedClass: "Selected",
                    slidingSubmenus: true,
                    title: "ক্যাটাগরি",
                });

                const drawer = menu.offcanvas();

                openMenuLink.addEventListener("click", (evnt) => {
                    evnt.preventDefault();
                    drawer.open();
                });
            } else {
                console.warn("⚠️ Mmenu: #menu element or toggle link not found.");
            }
        });
    </script>

    <!-- Global AJAX helpers (for Add to Cart) -->
    <script>
        (function(){
            // read CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // helper: show notification (Toastr if available)
            function notifySuccess(msg) {
                if (window.toastr) {
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true,
                        "positionClass": "toast-top-right",
                        "timeOut": "2500"
                    };
                    toastr.success(msg);
                } else {
                    alert(msg);
                }
            }

            function notifyError(msg) {
                if (window.toastr) {
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true,
                        "positionClass": "toast-top-right",
                        "timeOut": "4000"
                    };
                    toastr.error(msg);
                } else {
                    alert(msg);
                }
            }

            // Generic function to POST JSON with CSRF
            async function postJSON(url, payload) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const ct = res.headers.get('content-type') || '';
                const data = ct.includes('application/json') ? await res.json() : null;
                return { status: res.status, data };
            }

            // Intercept forms with class .ajax-add-to-cart (if you use a form)
            document.addEventListener('submit', function(e){
                const form = e.target;
                if (form && form.classList && form.classList.contains('ajax-add-to-cart')) {
                    e.preventDefault();
                    // collect payload
                    const formData = new FormData(form);
                    const payload = {};
                    for (let [k,v] of formData.entries()) {
                        payload[k] = v;
                    }
                    // ensure id and qty present
                    if (!payload.id) {
                        notifyError('Product id missing');
                        return;
                    }
                    // send to cart.store route (ensure route name exists)
                    postJSON("{{ route('cart.store') }}", payload)
                        .then(res => {
                            if (res.status === 200 && res.data && res.data.success) {
                                // update cart count if returned
                                if (res.data.cart_count !== undefined) {
                                    const c = document.getElementById('cartCount');
                                    if (c) c.innerText = res.data.cart_count;
                                }
                                notifySuccess(res.data.message || 'Added to cart');
                            } else if (res.status === 422 && res.data && res.data.message) {
                                notifyError(res.data.message);
                            } else {
                                notifyError((res.data && res.data.message) ? res.data.message : 'Server error');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            notifyError('Network error');
                        });
                }
            }, true);

            // Also attach to any button with class .addToCartBtn to prevent accidental link/navigation
            document.addEventListener('click', function(e){
                const btn = e.target.closest && e.target.closest('.addToCartBtn');
                if (btn) {
                    // If it's inside a form, let submit handler handle it.
                    const form = btn.closest('form');
                    if (form && form.classList && form.classList.contains('ajax-add-to-cart')) {
                        // let form submit handler take care
                        return;
                    }

                    e.preventDefault();

                    const payload = { id: btn.dataset.id || btn.getAttribute('data-id') || null };
                    // qty/selects can be present near the button
                    const qtyInput = (btn.closest('form') && btn.closest('form').querySelector('input[name=\"qty\"]')) || document.querySelector('input[name=\"qty\"]');
                    const sizeSelect = (btn.closest('form') && btn.closest('form').querySelector('select[name=\"product_size\"]')) || document.querySelector('select[name=\"product_size\"]');
                    const colorSelect = (btn.closest('form') && btn.closest('form').querySelector('select[name=\"product_color\"]')) || document.querySelector('select[name=\"product_color\"]');

                    payload.qty = (qtyInput && qtyInput.value) ? qtyInput.value : 1;
                    if (sizeSelect && sizeSelect.value) payload.product_size = sizeSelect.value;
                    if (colorSelect && colorSelect.value) payload.product_color = colorSelect.value;

                    if (!payload.id) {
                        notifyError('Product id missing');
                        return;
                    }

                    // send AJAX
                    postJSON("{{ route('cart.store') }}", payload)
                        .then(res => {
                            if (res.status === 200 && res.data && res.data.success) {
                                if (res.data.cart_count !== undefined) {
                                    const c = document.getElementById('cartCount');
                                    if (c) c.innerText = res.data.cart_count;
                                }
                                notifySuccess(res.data.message || 'Added to cart');
                            } else if (res.status === 422 && res.data && res.data.message) {
                                notifyError(res.data.message);
                            } else {
                                notifyError((res.data && res.data.message) ? res.data.message : 'Server error');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            notifyError('Network error');
                        });
                }
            }, true);

        })();
    </script>
</body>
</html>
