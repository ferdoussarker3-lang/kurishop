<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Productprice;
use App\Models\Product;
use Toastr;
use Cart;
use DB;

class ShoppingController extends Controller
{
    /**
     * Show shopping cart page
     */
    public function cart_show(Request $request)
    {
        $data = Cart::instance('shopping')->content();
        $subtotal = Cart::instance('shopping')->subtotal();
        $count = Cart::instance('shopping')->count();

        // Prefer a full cart page if available
        if (view()->exists('frontEnd.shop.cart')) {
            return view('frontEnd.shop.cart', compact('data', 'subtotal', 'count'));
        }

        // Fallback to ajax partial path used elsewhere
        if (view()->exists('frontEnd.layouts.ajax.cart')) {
            return view('frontEnd.layouts.ajax.cart', compact('data', 'subtotal', 'count'));
        }

        // Final fallback: JSON (for debugging)
        return response()->json([
            'items' => $data->toArray(),
            'subtotal' => $subtotal,
            'count' => $count
        ]);
    }

    /**
     * Add to cart via GET (existing helper route)
     */
    public function addTocartGet($id, Request $request)
    {
        $qty = 1;
        $productInfo = DB::table('products')->where('id', $id)->first();
        $productImage = DB::table('productimages')->where('product_id', $id)->first();

        if (!$productInfo) {
            return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
        }

        $cartinfo = Cart::instance('shopping')->add([
            'id' => $productInfo->id,
            'name' => $productInfo->name,
            'qty' => $qty,
            'price' => $productInfo->new_price,
            'options' => [
                'image' => $productImage->image ?? null,
                'old_price' => $productInfo->old_price,
                'slug' => $productInfo->slug,
                'purchase_price' => $productInfo->purchase_price,
            ]
        ]);

        return response()->json($cartinfo);
    }

    /**
     * Add to cart (POST) - supports AJAX and non-AJAX
     */
    public function cart_store(Request $request)
    {
        // validation
        $request->validate([
            'id' => 'required|integer|exists:products,id',
            'qty' => 'required|integer|min:1',
            'product_size' => 'nullable',
            'product_color' => 'nullable',
            // only accept '1' when order_now provided
            'order_now' => 'nullable|in:1'
        ]);

        $product = Product::with('image')->find($request->id);
        if (!$product) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }
            Toastr::error('Product not found', 'Error');
            return redirect()->back();
        }

        $qty = (int) $request->qty;

        // default product price & stock
        $unitPrice = $product->new_price;
        $availableStock = (int) $product->stock;

        // --- HANDLE SIZE: accept either size_id or sizeName (backwards compatible) ---
        $sizeId = null;
        if ($request->filled('product_size')) {
            $sentSize = $request->product_size;

            if (is_numeric($sentSize)) {
                $sizeId = (int) $sentSize;
            } else {
                $sizeRow = DB::table('sizes')->where('sizeName', $sentSize)->select('id')->first();
                if ($sizeRow) {
                    $sizeId = $sizeRow->id;
                }
            }

            if ($sizeId) {
                $ps = DB::table('productsizes')
                    ->where('product_id', $product->id)
                    ->where('size_id', $sizeId)
                    ->first();

                if ($ps) {
                    if ($ps->price !== null) {
                        $unitPrice = $ps->price;
                    }
                    if ($ps->stock !== null) {
                        $availableStock = (int) $ps->stock;
                    }
                } else {
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'message' => 'Selected size not available'], 422);
                    }
                    Toastr::error('Selected size is not available for this product', 'Error');
                    return redirect()->back();
                }
            } else {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Invalid size selected'], 422);
                }
                Toastr::error('Invalid size selected', 'Error');
                return redirect()->back();
            }
        }

        // --- HANDLE COLOR: accept either color id or color name (backwards compatible) ---
        $colorId = null;
        if ($request->filled('product_color')) {
            $sentColor = $request->product_color;
            if (is_numeric($sentColor)) {
                $colorId = (int) $sentColor;
            } else {
                $colorRow = DB::table('colors')->where('colorName', $sentColor)->select('id')->first();
                if ($colorRow) {
                    $colorId = $colorRow->id;
                }
            }

            // optional: check if product actually has that color (productcolors table)
            if ($colorId) {
                $hasColor = DB::table('productcolors')
                    ->where('product_id', $product->id)
                    ->where('color_id', $colorId)
                    ->exists();
                if (!$hasColor) {
                    if ($request->ajax()) {
                        return response()->json(['success' => false, 'message' => 'Selected color not available'], 422);
                    }
                    Toastr::error('Selected color not available for this product', 'Error');
                    return redirect()->back();
                }
            } else {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Invalid color selected'], 422);
                }
                Toastr::error('Invalid color selected', 'Error');
                return redirect()->back();
            }
        }

        // Stock validation (after size override)
        if ($qty > $availableStock) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "Only {$availableStock} item(s) available"], 422);
            }
            Toastr::error("Only {$availableStock} item(s) available", 'Stock Error');
            return redirect()->back();
        }

        // prepare options array for cart (store ids + names)
        $options = [
            'slug' => $product->slug,
            'image' => $product->image->image ?? null,
            'old_price' => $product->old_price,
            'purchase_price' => $product->purchase_price,
            'pro_unit' => $request->pro_unit ?? $product->pro_unit,
        ];

        if ($sizeId) {
            $size = DB::table('sizes')->where('id', $sizeId)->select('id','sizeName')->first();
            if ($size) {
                $options['size_id'] = $size->id;
                $options['size_name'] = $size->sizeName;
            }
        }

        if ($colorId) {
            $color = DB::table('colors')->where('id', $colorId)->select('id','colorName','color')->first();
            if ($color) {
                $options['color_id'] = $color->id;
                $options['color_name'] = $color->colorName;
                $options['color_code'] = $color->color; // hex or css color if present
            }
        }

        // add to cart (server-side price)
        Cart::instance('shopping')->add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $qty,
            'price' => $unitPrice,
            'weight' => 0,
            'options' => $options,
        ]);

        // Prepare return data for AJAX
        $cartCount = Cart::instance('shopping')->count();
        $cartSubtotal = Cart::instance('shopping')->subtotal();

        // Strict check flag: only true when order_now was explicitly 1
        $isOrderNow = ($request->input('order_now') == 1);

        // If AJAX: return JSON with useful info
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product successfully added to cart',
                'cart_count' => $cartCount,
                'cart_subtotal' => $cartSubtotal,
                'redirect' => $isOrderNow ? route('customer.checkout') : null
            ]);
        }

        // non-AJAX fallback (normal form submit)
        Toastr::success('Product successfully added to cart', 'Success');

        // Strict: redirect only when order_now == 1
        if ($isOrderNow) {
            return redirect()->route('customer.checkout');
        }

        return redirect()->route('cart.show');
    }

    /**
     * Remove item from cart
     */
    public function cart_remove(Request $request)
    {
        Cart::instance('shopping')->update($request->id, 0);
        $data = Cart::instance('shopping')->content();

        // If the client explicitly asks for JSON (e.g., checkout page)
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'count'   => Cart::instance('shopping')->count(),
                'items'   => $data->values(),
                'total'   => (string) Cart::instance('shopping')->subtotal(),
            ]);
        }

        // Legacy behaviour: return HTML fragment for mini-cart updates
        if (view()->exists('frontEnd.layouts.ajax.cart')) {
            return view('frontEnd.layouts.ajax.cart', compact('data'));
        }

        // Fallback JSON
        return response()->json(['success' => true]);
    }

    /**
     * Increment cart item quantity
     */
    public function cart_increment(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        if (!$item) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }
            Toastr::error('Item not found', 'Error');
            return redirect()->back();
        }

        // Always increment by exactly 1
        $qty = max(1, (int)$item->qty + 1);

        // optional: check stock before increment
        $canUpdate = true;
        $available = null;
        $sizeId = $item->options->size_id ?? null;
        if ($sizeId) {
            $ps = DB::table('productsizes')->where('product_id', $item->id)->where('size_id', $sizeId)->first();
            if ($ps) { $available = (int)$ps->stock; }
        } else {
            $prod = Product::find($item->id);
            if ($prod) { $available = (int)$prod->stock; }
        }
        if ($available !== null && $qty > $available) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => "Only {$available} item(s) available"], 422);
            }
            Toastr::error("Only {$available} item(s) available", 'Stock Error');
            $canUpdate = false;
        }

        if ($canUpdate) {
            Cart::instance('shopping')->update($request->id, $qty);
        }

        $data = Cart::instance('shopping')->content();

        if (view()->exists('frontEnd.layouts.ajax.cart')) {
            return view('frontEnd.layouts.ajax.cart', compact('data'));
        }

        return response()->json(['success' => true, 'items' => $data->toArray()]);
    }

    /**
     * Decrement cart item quantity
     */
    public function cart_decrement(Request $request)
    {
        $item = Cart::instance('shopping')->get($request->id);
        if (!$item) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Item not found'], 404);
            }
            Toastr::error('Item not found', 'Error');
            return redirect()->back();
        }

        // Always decrement by exactly 1, minimum 1
        $qty = max(1, (int)$item->qty - 1);
        Cart::instance('shopping')->update($request->id, $qty);
        $data = Cart::instance('shopping')->content();

        if (view()->exists('frontEnd.layouts.ajax.cart')) {
            return view('frontEnd.layouts.ajax.cart', compact('data'));
        }

        return response()->json(['success' => true, 'items' => $data->toArray()]);
    }

    /**
     * Return cart count view/partial
     */
    public function cart_count(Request $request)
    {
        $data = Cart::instance('shopping')->count();

        if (view()->exists('frontEnd.layouts.ajax.cart_count')) {
            return view('frontEnd.layouts.ajax.cart_count', compact('data'));
        }

        return response()->json(['count' => $data]);
    }

    /**
     * Return mobile cart qty partial
     */
    public function mobilecart_qty(Request $request)
    {
        $data = Cart::instance('shopping')->count();

        if (view()->exists('frontEnd.layouts.ajax.mobilecart_qty')) {
            return view('frontEnd.layouts.ajax.mobilecart_qty', compact('data'));
        }

        return response()->json(['count' => $data]);
    }
}
