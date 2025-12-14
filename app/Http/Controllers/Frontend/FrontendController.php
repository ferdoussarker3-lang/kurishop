<?php

namespace App\Http\Controllers\Frontend;

use shurjopayv2\ShurjopayLaravelPackage8\Http\Controllers\ShurjopayController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Product;
use App\Models\District;
use App\Models\CreatePage;
use App\Models\Campaign;
use App\Models\Banner;
use App\Models\ShippingCharge;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Customer;
use App\Models\OrderDetails;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Review;
use App\Models\Contact;
use App\Models\GeneralSetting;
use Session;
use Cart;
use Auth;

class FrontendController extends Controller
{
    public function index()
    {
        // return "Welcome to Kenakatar.com";
        $frontcategory = Category::where(['status' => 1])
            ->select('id', 'name', 'image', 'slug', 'status')
            ->get();

        $sliders = Banner::where(['status' => 1, 'category_id' => 1])
            ->select('id', 'image', 'link')
            ->get();

        $sliderbottomads = Banner::where(['status' => 1, 'category_id' => 5])
            ->select('id', 'image', 'link')
            ->limit(3)
            ->get();

        $footertopads = Banner::where(['status' => 1, 'category_id' => 6])
            ->select('id', 'image', 'link')
            ->limit(2)
            ->get();

        // HOT DEALS (home top preview) — eager load image + variants
$hotdeal_top = Product::where(['status' => 1, 'topsale' => 1])
    ->with(['image', 'prosizes', 'procolors'])    // <-- eager load image so view has it
    ->orderBy('id', 'DESC')
    ->select('id', 'name', 'slug', 'new_price', 'old_price')
    ->limit(12)
    ->get();

// HOT DEALS bottom (if you show more below)
$hotdeal_bottom = Product::where(['status' => 1, 'topsale' => 1])
    ->with('image')   // also eager load here
    ->select('id', 'name', 'slug', 'new_price', 'old_price')
    ->skip(12)
    ->limit(12)
    ->get();

        // Trending / Best-selling products (generic latest active products)
        $trendingProducts = Product::where(['status' => 1])
            ->with(['image', 'prosizes', 'procolors'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'price_min', 'price_max', 'status')
            ->latest('id')
            ->limit(12)
            ->get();

        $homeproducts = Category::where(['front_view' => 1, 'status' => 1])
            ->orderBy('id', 'ASC')
            ->with(['products', 'products.image', 'products.prosize', 'products.procolor'])
            ->get()
            ->map(function ($query) {
                $query->setRelation('products', $query->products->take(12));
                return $query;
            });

        // All Products section — get all active products with image & variants
        $allproducts = Product::where(['status' => 1])
            ->with(['image', 'prosizes', 'procolors'])
            ->orderBy('id', 'DESC')
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'price_min', 'price_max', 'stock', 'status')
            ->get();

        // return $homeproducts;
        return view('frontEnd.layouts.pages.index', compact('sliders', 'frontcategory', 'hotdeal_top', 'hotdeal_bottom', 'homeproducts', 'sliderbottomads', 'footertopads', 'allproducts', 'trendingProducts'));
    }

    public function hotdeals()
    {

        $products = Product::where(['status' => 1, 'topsale' => 1])
            ->select('id', 'name', 'slug', 'new_price', 'old_price')
            ->paginate(36);
        return view('frontEnd.layouts.pages.hotdeals', compact('products'));
    }

    /**
     * Calculate min and max prices considering both product new_price and variant prices
     */
    private function calculateMinMaxPrices($productIds)
    {
        $productPrices = \DB::table('products')
            ->whereIn('id', $productIds)
            ->where('status', 1)
            ->pluck('new_price')
            ->filter(function($price) { return $price !== null && $price > 0; });
        
        $variantPrices = \DB::table('productsizes')
            ->whereIn('product_id', $productIds)
            ->whereNotNull('price')
            ->where('price', '>', 0)
            ->pluck('price');
        
        $allPrices = $productPrices->merge($variantPrices);
        
        if ($allPrices->isEmpty()) {
            return ['min' => 0, 'max' => 0];
        }
        
        return [
            'min' => (int) $allPrices->min(),
            'max' => (int) $allPrices->max()
        ];
    }

    /**
     * Show all products with filters
     */
    public function allProducts(Request $request)
    {
        $products = Product::where(['status' => 1])
            ->with(['prosizes', 'procolors'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id');

        // Distinct sizes present for all products
        $sizeIds = \DB::table('productsizes')
            ->whereIn('product_id', function($q) {
                $q->select('id')->from('products')->where(['status'=>1]);
            })
            ->pluck('size_id')
            ->unique()
            ->filter();
        $sizes = \App\Models\Size::whereIn('id', $sizeIds)->select('id','sizeName')->get();

        // Sorting
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        // Get all product IDs for min/max calculation
        $allProductIds = Product::where(['status' => 1])->pluck('id')->toArray();
        $priceRange = $this->calculateMinMaxPrices($allProductIds);
        $min_price = $priceRange['min'];
        $max_price = $priceRange['max'];
        
        // Filter by price range (products OR variants within range)
        if($request->min_price && $request->max_price){
            $minReq = (int) $request->min_price;
            $maxReq = (int) $request->max_price;
            
            $products = $products->where(function($q) use ($minReq, $maxReq) {
                $q->whereBetween('new_price', [$minReq, $maxReq])
                  ->orWhereHas('prosizes', function($sub) use ($minReq, $maxReq) {
                      $sub->whereBetween('price', [$minReq, $maxReq]);
                  });
            });
        }
        
        // Size filter: selected size IDs
        $selectedSizes = $request->input('size', []);
        $products = $products->when($selectedSizes, function($query) use ($selectedSizes) {
            return $query->whereHas('prosizes', function($sub) use ($selectedSizes) {
                $sub->whereIn('size_id', $selectedSizes);
            });
        });

        $products = $products->paginate(24);
        return view('frontEnd.layouts.pages.all-products', compact('products', 'min_price', 'max_price', 'sizes'));
    }

    public function category($slug, Request $request)
    {
        $category = Category::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'category_id' => $category->id])
            ->with(['prosizes', 'procolors'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id');
        $subcategories = Subcategory::where('category_id', $category->id)->get();

        // Distinct sizes present for this category's products
        $sizeIds = \DB::table('productsizes')
            ->whereIn('product_id', function($q) use ($category) {
                $q->select('id')->from('products')->where(['status'=>1,'category_id'=>$category->id]);
            })
            ->pluck('size_id')
            ->unique()
            ->filter();
        $sizes = \App\Models\Size::whereIn('id', $sizeIds)->select('id','sizeName')->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }

        // Get all product IDs from category for min/max calculation
        $allProductIds = Product::where(['status' => 1, 'category_id' => $category->id])->pluck('id')->toArray();
        $priceRange = $this->calculateMinMaxPrices($allProductIds);
        $min_price = $priceRange['min'];
        $max_price = $priceRange['max'];
        
        // Filter by price range (products OR variants within range)
        if($request->min_price && $request->max_price){
            $minReq = (int) $request->min_price;
            $maxReq = (int) $request->max_price;
            
            $products = $products->where(function($q) use ($minReq, $maxReq) {
                $q->whereBetween('new_price', [$minReq, $maxReq])
                  ->orWhereHas('prosizes', function($sub) use ($minReq, $maxReq) {
                      $sub->whereBetween('price', [$minReq, $maxReq]);
                  });
            });
        }
        
        // Size filter: selected size IDs
        $selectedSizes = $request->input('size', []);
        $products = $products->when($selectedSizes, function($query) use ($selectedSizes) {
            return $query->whereHas('prosizes', function($sub) use ($selectedSizes) {
                $sub->whereIn('size_id', $selectedSizes);
            });
        });

        $selectedSubcategories = $request->input('subcategory', []);
        $products = $products->when($selectedSubcategories, function ($query) use ($selectedSubcategories) {
            return $query->whereHas('subcategory', function ($subQuery) use ($selectedSubcategories) {
                $subQuery->whereIn('id', $selectedSubcategories);
            });
        });

        $products = $products->paginate(24);
        return view('frontEnd.layouts.pages.category', compact('category', 'products', 'subcategories', 'min_price', 'max_price','sizes'));
    }

    public function subcategory($slug, Request $request)
    {
        $subcategory = Subcategory::where(['slug' => $slug, 'status' => 1])->first();
        $products = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])
            ->with(['prosizes', 'procolors'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id');
        $childcategories = Childcategory::where('subcategory_id', $subcategory->id)->get();

        // Distinct sizes present for this subcategory's products
        $sizeIds = \DB::table('productsizes')
            ->whereIn('product_id', function($q) use ($subcategory) {
                $q->select('id')->from('products')->where(['status'=>1,'subcategory_id'=>$subcategory->id]);
            })
            ->pluck('size_id')
            ->unique()
            ->filter();
        $sizes = \App\Models\Size::whereIn('id', $sizeIds)->select('id','sizeName')->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }
        
        // Get all product IDs from subcategory for min/max calculation
        $allProductIds = Product::where(['status' => 1, 'subcategory_id' => $subcategory->id])->pluck('id')->toArray();
        $priceRange = $this->calculateMinMaxPrices($allProductIds);
        $min_price = $priceRange['min'];
        $max_price = $priceRange['max'];
        
        // Filter by price range (products OR variants within range)
        if($request->min_price && $request->max_price){
            $minReq = (int) $request->min_price;
            $maxReq = (int) $request->max_price;
            
            $products = $products->where(function($q) use ($minReq, $maxReq) {
                $q->whereBetween('new_price', [$minReq, $maxReq])
                  ->orWhereHas('prosizes', function($sub) use ($minReq, $maxReq) {
                      $sub->whereBetween('price', [$minReq, $maxReq]);
                  });
            });
        }

        // Size filter: selected size IDs
        $selectedSizes = $request->input('size', []);
        $products = $products->when($selectedSizes, function($query) use ($selectedSizes) {
            return $query->whereHas('prosizes', function($sub) use ($selectedSizes) {
                $sub->whereIn('size_id', $selectedSizes);
            });
        });

        $selectedChildcategories = $request->input('childcategory', []);
        $products = $products->when($selectedChildcategories, function ($query) use ($selectedChildcategories) {
            return $query->whereHas('childcategory', function ($subQuery) use ($selectedChildcategories) {
                $subQuery->whereIn('id', $selectedChildcategories);
            });
        });

        $products = $products->paginate(24);
        // return $products;
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug')
            ->get();

        return view('frontEnd.layouts.pages.subcategory', compact('subcategory', 'products', 'impproducts', 'childcategories', 'max_price', 'min_price', 'sizes'));
    }

    public function products($slug, Request $request)
    {
        $childcategory = Childcategory::where(['slug' => $slug, 'status' => 1])->first();
        $childcategories = Childcategory::where('subcategory_id', $childcategory->subcategory_id)->get();
        $products = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])
            ->with(['prosizes', 'procolors', 'category'])
            ->select('id', 'name', 'slug', 'new_price', 'old_price', 'category_id', 'subcategory_id', 'childcategory_id');

        // Distinct sizes present for this childcategory's products
        $sizeIds = \DB::table('productsizes')
            ->whereIn('product_id', function($q) use ($childcategory) {
                $q->select('id')->from('products')->where(['status'=>1,'childcategory_id'=>$childcategory->id]);
            })
            ->pluck('size_id')
            ->unique()
            ->filter();
        $sizes = \App\Models\Size::whereIn('id', $sizeIds)->select('id','sizeName')->get();

        // return $request->sort;
        if ($request->sort == 1) {
            $products = $products->orderBy('created_at', 'desc');
        } elseif ($request->sort == 2) {
            $products = $products->orderBy('created_at', 'asc');
        } elseif ($request->sort == 3) {
            $products = $products->orderBy('new_price', 'desc');
        } elseif ($request->sort == 4) {
            $products = $products->orderBy('new_price', 'asc');
        } elseif ($request->sort == 5) {
            $products = $products->orderBy('name', 'asc');
        } elseif ($request->sort == 6) {
            $products = $products->orderBy('name', 'desc');
        } else {
            $products = $products->latest();
        }
        
        // Get all product IDs from childcategory for min/max calculation
        $allProductIds = Product::where(['status' => 1, 'childcategory_id' => $childcategory->id])->pluck('id')->toArray();
        $priceRange = $this->calculateMinMaxPrices($allProductIds);
        $min_price = $priceRange['min'];
        $max_price = $priceRange['max'];
        
        // Filter by price range (products OR variants within range)
        if($request->min_price && $request->max_price){
            $minReq = (int) $request->min_price;
            $maxReq = (int) $request->max_price;
            
            $products = $products->where(function($q) use ($minReq, $maxReq) {
                $q->whereBetween('new_price', [$minReq, $maxReq])
                  ->orWhereHas('prosizes', function($sub) use ($minReq, $maxReq) {
                      $sub->whereBetween('price', [$minReq, $maxReq]);
                  });
            });
        }

        $products = $products->paginate(24);
        // return $products;
        $impproducts = Product::where(['status' => 1, 'topsale' => 1])
            ->with('image')
            ->limit(6)
            ->select('id', 'name', 'slug')
            ->get();

        return view('frontEnd.layouts.pages.childcategory', compact('childcategory', 'products', 'impproducts', 'childcategories', 'max_price', 'min_price', 'sizes'));
    }


    public function details($slug)
    {
        $details = Product::where(['slug' => $slug, 'status' => 1])
            ->with([
                'image', 
                'images', 
                'category', 
                'subcategory', 
                'childcategory',
                'prosizes' => function($q) { $q->with('size'); },  // eager load with size relation
                'procolors' => function($q) { $q->with('color'); } // eager load with color relation
            ])
            ->select(
                'id', 'name', 'slug', 'description', 'short_description', 'new_price', 'old_price', 
                'stock', 'category_id', 'subcategory_id', 'childcategory_id', 
                'brand_id', 'pro_video', 'product_code', 'status',
                'price_min', 'price_max'  // <-- ADD THIS (variant price range)
            )
            ->firstOrFail();

        // Related products — MUST include prosizes for price range calc
        $products = Product::where(['category_id' => $details->category_id, 'status' => 1])
            ->where('id', '!=', $details->id)
            ->with([
                'image',
                'prosizes' => function($q) { $q->with('size'); },  // eager load variants
                'procolors' => function($q) { $q->with('color'); }
            ])
            ->select(
                'id', 'name', 'slug', 'new_price', 'old_price', 
                'category_id', 'stock',
                'price_min', 'price_max'  // <-- ADD THIS
            )
            ->get();

        $shippingcharge = ShippingCharge::where('status', 1)->get();
        
        $reviews = Review::where('product_id', $details->id)
            ->where('status', 1)
            ->get();
        
        $productcolors = Productcolor::where('product_id', $details->id)
            ->with('color')
            ->get();

        $productsizes = Productsize::where('product_id', $details->id)
            ->with('size')
            ->get();

        $contact = Contact::first();

        return view('frontEnd.layouts.pages.details', compact(
            'details', 
            'products', 
            'shippingcharge', 
            'productcolors', 
            'productsizes', 
            'reviews',
            'contact'
        ));
    }
    public function quickview(Request $request)
    {
        $data['data'] = Product::where(['id' => $request->id, 'status' => 1])->with('images')->withCount('reviews')->first();
        $data = view('frontEnd.layouts.ajax.quickview', $data)->render();
        if ($data != '') {
            echo $data;
        }
    }
    public function livesearch(Request $request)
    {
        // Include variant info so we can show correct price range for variable products
        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price', 'price_min', 'price_max')
            ->where('status', 1)
            ->with(['image', 'prosizes']);
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->category) {
            $products = $products->where('category_id', $request->category);
        }
        $products = $products->get();

        if (empty($request->category) && empty($request->keyword)) {
            $products = [];
        }
        return view('frontEnd.layouts.ajax.search', compact('products'));
    }
    public function search(Request $request)
    {
        $products = Product::select('id', 'name', 'slug', 'new_price', 'old_price')
            ->where('status', 1)
            ->with('image');
        if ($request->keyword) {
            $products = $products->where('name', 'LIKE', '%' . $request->keyword . "%");
        }
        if ($request->category) {
            $products = $products->where('category_id', $request->category);
        }
        $products = $products->paginate(36);
        $keyword = $request->keyword;
        return view('frontEnd.layouts.pages.search', compact('products', 'keyword'));
    }

    public function shipping_charge(Request $request)
    {

        $shipping = ShippingCharge::where(['id' => $request->id])->first();
        if ($shipping) {
            Session::put('shipping', $shipping->amount);
        }
        // compute summary values
        $subtotal = Cart::instance('shopping')->subtotal();
        $subtotal = str_replace([',', '.00'], ['', ''], $subtotal);
        $discount = Session::get('discount') ? Session::get('discount') : 0;
        $shippingAmount = $shipping ? $shipping->amount : 0;
        $total = ((int) $subtotal + (int) $shippingAmount) - (int) $discount;

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'items' => Cart::instance('shopping')->count(),
                'subtotal' => (int) $subtotal,
                'shipping' => (int) $shippingAmount,
                'discount' => (int) $discount,
                'total' => (int) $total,
            ]);
        }

        return view('frontEnd.layouts.ajax.shipping_charge');
    }


    public function contact(Request $request)
    {
        return view('frontEnd.layouts.pages.contact');
    }

    public function page($slug)
    {
        $page = CreatePage::where('slug', $slug)->firstOrFail();
        return view('frontEnd.layouts.pages.page', compact('page'));
    }
    public function districts(Request $request)
    {
        $areas = District::where(['district' => $request->id])->pluck('area_name', 'id');
        return response()->json($areas);
    }
    public function campaign($slug)
    {
        $campaign_data = Campaign::where('slug', $slug)->with('images')->first();
        $product = Product::where('id', $campaign_data->product_id)
            ->where('status', 1)
            ->with('image')
            ->first();
        Cart::instance('shopping')->destroy();
        $cart_count = Cart::instance('shopping')->count();
        if ($cart_count == 0) {
            Cart::instance('shopping')->add([
                'id' => $product->id,
                'name' => $product->name,
                'qty' => 1,
                'price' => $product->new_price,
                'options' => [
                    'slug' => $product->slug,
                    'image' => $product->image->image,
                    'old_price' => $product->old_price,
                    'purchase_price' => $product->purchase_price,
                ],
            ]);
        }
        $shippingcharge = ShippingCharge::where('status', 1)->get();
        $select_charge = ShippingCharge::where('status', 1)->first();
        Session::put('shipping', $select_charge->amount);
        return view('frontEnd.layouts.pages.campaign.campaign', compact('campaign_data', 'product', 'shippingcharge'));
    }

    public function payment_success(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        if ($data[0]->sp_code != 1000) {
            Toastr::error('Your payment failed, try again', 'Oops!');
            if ($data[0]->value1 == 'customer_payment') {
                return redirect()->route('home');
            } else {
                return redirect()->route('home');
            }
        }

        if ($data[0]->value1 == 'customer_payment') {

            $customer = Customer::find(Auth::guard('customer')->user()->id);

            // order data save
            $order = new Order();
            $order->invoice_id = $data[0]->id;
            $order->amount = $data[0]->amount;
            $order->customer_id = Auth::guard('customer')->user()->id;
            $order->order_status = $data[0]->bank_status;
            $order->save();

            // payment data save
            $payment = new Payment();
            $payment->order_id = $order->id;
            $payment->customer_id = Auth::guard('customer')->user()->id;
            $payment->payment_method = 'shurjopay';
            $payment->amount = $order->amount;
            $payment->trx_id = $data[0]->bank_trx_id;
            $payment->sender_number = $data[0]->phone_no;
            $payment->payment_status = 'paid';
            $payment->save();
            // order details data save
            foreach (Cart::instance('shopping')->content() as $cart) {
                $order_details = new OrderDetails();
                $order_details->order_id = $order->id;
                $order_details->product_id = $cart->id;
                $order_details->product_name = $cart->name;
                $order_details->purchase_price = $cart->options->purchase_price;
                $order_details->sale_price = $cart->price;
                $order_details->qty = $cart->qty;
                $order_details->save();
            }

            Cart::instance('shopping')->destroy();
            Toastr::error('Thanks, Your payment send successfully', 'Success!');
            return redirect()->route('home');
        }

        Toastr::error('Something wrong, please try agian', 'Error!');
        return redirect()->route('home');
    }
    public function payment_cancel(Request $request)
    {
        $order_id = $request->order_id;
        $shurjopay_service = new ShurjopayController();
        $json = $shurjopay_service->verify($order_id);
        $data = json_decode($json);

        Toastr::error('Your payment cancelled', 'Cancelled!');
        if ($data[0]->sp_code != 1000) {
            if ($data[0]->value1 == 'customer_payment') {
                return redirect()->route('home');
            } else {
                return redirect()->route('home');
            }
        }
    }

    public function offers()
    {
        return view('frontEnd.layouts.pages.offers');
    }

    public function tracking(Request $request)
    {
        $invoice_id = $request->input('invoice_id');
        $phone = $request->input('phone');
        
        $orders = null;
        
        if ($invoice_id && $phone) {
            // Normalize phone number for matching
            $normalizedPhone = preg_replace('/\D+/', '', $phone);
            
            // Search for orders
            $orders = Order::with(['orderdetails', 'shipping', 'payment', 'status'])
                ->where('invoice_id', 'LIKE', '%' . $invoice_id . '%')
                ->whereHas('shipping', function($query) use ($normalizedPhone) {
                    $query->where('phone', 'LIKE', '%' . substr($normalizedPhone, -11) . '%')
                          ->orWhere('phone', 'LIKE', '%' . $phone . '%');
                })
                ->get();
        }
        
        return view('frontEnd.layouts.customer.tracking', compact('orders'));
    }

}
