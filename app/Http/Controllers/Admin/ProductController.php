<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productimage;
use App\Models\Productprice;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use Toastr;
use File;
use Str;
use Image;
use DB;
use Log;

class ProductController extends Controller
{
    public function __construct()
    {
         $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index','show']]);
         $this->middleware('permission:product-create', ['only' => ['create','store']]);
         $this->middleware('permission:product-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }

    /**
     * Get subcategories for a category (AJAX)
     */
    public function getSubcategory(Request $request)
    {
        $subcategory = DB::table("subcategories")
            ->where("category_id", $request->category_id)
            ->pluck('subcategoryName', 'id');
        return response()->json($subcategory);
    }

    /**
     * Get childcategories for a subcategory (AJAX)
     */
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
            ->where("subcategory_id", $request->subcategory_id)
            ->pluck('childcategoryName', 'id');
        return response()->json($childcategory);
    }

    public function index(Request $request)
    {
        if ($request->keyword) {
            $data = Product::orderBy('id','DESC')
                ->where('name', 'LIKE', '%' . $request->keyword . "%")
                ->with('image','category')
                ->paginate(50);
        } else {
            $data = Product::orderBy('id','DESC')->with('image','category')->paginate(50);
        }
        return view('backEnd.product.index', compact('data'));
    }

    public function create()
    {
        $categories = Category::where('parent_id','=','0')->where('status',1)
            ->select('id','name','status')->with('childrenCategories')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $colors = Color::where('status','1')->get();
        $sizes = Size::where('status','1')->get();
        return view('backEnd.product.create', compact('categories','brands','colors','sizes'));
    }

    /**
     * Store new product and optional product-size rows
     */
    public function store(Request $request)
    {
        // Determine if this is a variant product.
        // We detect either explicit checkbox has_variants OR sizes/proSize present in request.
        $hasVariants = $request->boolean('has_variants') || $request->filled('sizes') || $request->filled('proSize');

        // Validation (including sizes inner items) - conditional on hasVariants
        $rules = [
            'name' => 'required|string',
            'category_id' => 'required|integer',
            'purchase_price' => 'required',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'sizes' => 'nullable|array',
            'sizes.*.size_id' => 'nullable|integer',
            'sizes.*.price' => 'nullable|numeric|min:0',
            'sizes.*.stock' => 'nullable|integer|min:0',
            'image' => 'nullable|array',
            'image.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        if ($hasVariants) {
            // variant product: product-level prices & stock may be null
            $rules['new_price'] = 'nullable|numeric|min:0';
            $rules['old_price'] = 'nullable|numeric|min:0';
            $rules['stock'] = 'nullable|integer|min:0';

            // require sizes details (at least one) for a true variant product
            if (! $request->filled('sizes') && ! $request->filled('proSize')) {
                $rules['sizes'] = 'required|array|min:1';
            } else {
                if ($request->filled('sizes')) {
                    $rules['sizes'] = 'required|array|min:1';
                    $rules['sizes.*.size_id'] = 'required|integer';
                    $rules['sizes.*.price'] = 'required|numeric|min:0';
                    $rules['sizes.*.stock'] = 'required|integer|min:0';
                }
            }
        } else {
            // simple product: product-level prices and stock required
            $rules['new_price'] = 'required|numeric|min:0';
            $rules['old_price'] = 'required|numeric|min:0';
            $rules['stock'] = 'required|integer|min:0';
        }

        $this->validate($request, $rules);

        DB::beginTransaction();
        try {
            $last_id = Product::orderBy('id', 'desc')->select('id')->first();
            $last_id = $last_id ? $last_id->id + 1 : 1;

            $input = $request->except([
                'image',
                'files',
                'proSize',
                'proColor',
                'sizes',
                'has_variants_checkbox',
                'has_variants_hidden'
            ]);
            $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$last_id));
            $input['status'] = $request->status ? 1 : 0;
            $input['topsale'] = $request->topsale ? 1 : 0;
            $input['feature_product'] = $request->feature_product ? 1 : 0;
            $input['product_code'] = 'P' . str_pad($last_id, 4, '0', STR_PAD_LEFT);

            // If variant product, ensure product-level prices/stock are null to avoid confusion
            if ($hasVariants) {
                $input['new_price'] = null;
                $input['old_price'] = null;
                $input['stock'] = null;
            } else {
                // ensure numeric casting for non-variant
                $input['new_price'] = $request->new_price;
                $input['old_price'] = $request->old_price;
                $input['stock'] = $request->stock;
            }
            // --- add before Product::create ---
            $input['new_price']   = $hasVariants ? 0 : ($request->new_price ?? 0);
            $input['old_price']   = $hasVariants ? 0 : ($request->old_price ?? 0);
            $input['stock']       = $hasVariants ? 0 : ($request->stock ?? 0);
            $input['has_variants'] = $request->boolean('has_variants') ? 1 : 0;
            // --- end add ---

            $save_data = Product::create($input);

            // attach colors if provided
            if ($request->filled('proColor')) {
                try {
                    $save_data->colors()->attach($request->proColor);
                } catch (\Throwable $e) {
                    // ignore attach failure but log
                    Log::warning('Failed to attach colors: '.$e->getMessage());
                }
            }

            // sizes with price & stock
            if ($request->filled('sizes')) {
                foreach ($request->sizes as $key => $row) {
                    $sizeId = isset($row['size_id']) ? (int)$row['size_id'] : (int)$key;
                    $price = isset($row['price']) ? (float)$row['price'] : 0.0;
                    $stock = isset($row['stock']) ? (int)$row['stock'] : 0;

                    // insert only if valid sizeId
                    if ($sizeId > 0) {
                        DB::table('productsizes')->insert([
                            'product_id' => $save_data->id,
                            'size_id'    => $sizeId,
                            'price'      => $price,
                            'stock'      => $stock,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } elseif ($request->filled('proSize')) {
                // backward compatibility: proSize[] selected but no sizes[] details
                foreach ($request->proSize as $sid) {
                    DB::table('productsizes')->insert([
                        'product_id' => $save_data->id,
                        'size_id'    => (int)$sid,
                        'price'      => 0.0,
                        'stock'      => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // ---------- compute and save price_min / price_max after variants are inserted ----------
            $variantAgg = DB::table('productsizes')
                ->where('product_id', $save_data->id)
                ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                ->first();
            
            if ($variantAgg && $variantAgg->min_price !== null) {
                $save_data->price_min = $variantAgg->min_price;
                $save_data->price_max = $variantAgg->max_price;
                $save_data->saveQuietly();
            }
            // -----------------------------------------------------------------------------------------

            // image upload
            $images = $request->file('image');
            if ($images) {
                foreach ($images as $image) {
                    $name = time().'-'.$image->getClientOriginalName();
                    $name = strtolower(preg_replace('/\s+/', '-', $name));
                    $uploadPath = 'public/uploads/product/';
                    $image->move($uploadPath, $name);
                    $imageUrl = $uploadPath.$name;

                    $pimage = new Productimage();
                    $pimage->product_id = $save_data->id;
                    $pimage->image = $imageUrl;
                    $pimage->save();
                }
            }

            DB::commit();
            Toastr::success('Success','Data insert successfully');
            return redirect()->route('products.index');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Product store failed: '.$e->getMessage(), ['trace'=>$e->getTraceAsString()]);
            Toastr::error('Failed to create product. See log for details.');
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        $edit_data = Product::with('images','variants','colors')->findOrFail($id);
        $categories = Category::where('parent_id','=','0')->where('status',1)
            ->select('id','name','status')->get();
        $categoryId = $edit_data->category_id;
        $subcategoryId = $edit_data->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)
            ->select('id','subcategoryName','status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)
            ->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $totalsizes = Size::where('status',1)->get();
        $totalcolors = Color::where('status',1)->get();
        $selectcolors = Productcolor::where('product_id',$id)->get();
        $selectsizes = Productsize::where('product_id',$id)->get();
        return view('backEnd.product.edit', compact('edit_data','categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes','totalsizes', 'totalcolors'));
    }

    public function price_edit()
    {
        $products = Product::select('id','name','status','old_price','new_price','stock')
            ->with(['prosizes.size'])
            ->where('status',1)
            ->get();
        return view('backEnd.product.price_edit',compact('products'));
    }

    public function price_update(Request $request)
    {
        $ids = $request->ids;
        $oldPrices = $request->old_price;
        $newPrices = $request->new_price;
        $stocks = $request->stock;
        $variantData = $request->variant_sizes ?? [];

        foreach ($ids as $key => $id) {
            $product = Product::find($id);
            if ($product) {
                // Update base product prices
                $product->update([
                    'old_price' => $oldPrices[$key],
                    'new_price' => $newPrices[$key],
                    'stock' => $stocks[$key],
                ]);

                // Update variant prices if exists
                if (isset($variantData[$id]) && is_array($variantData[$id])) {
                    foreach ($variantData[$id] as $sizeId => $sizeData) {
                        $productSize = Productsize::where('product_id', $id)
                            ->where('size_id', $sizeId)
                            ->first();
                        
                        if ($productSize) {
                            $productSize->update([
                                'price' => $sizeData['price'] ?? $productSize->price,
                                'stock' => $sizeData['stock'] ?? $productSize->stock,
                            ]);
                        }
                    }
                }
            }
        }
        Toastr::success('Success','Price update successfully');
        return redirect()->back();
    }

    /**
     * Update product and its product-size rows
     */
    public function update(Request $request, $id)
    {
        // 1) ভ্যালিডেশন (আপনার প্রোডাক্ট ফিল্ড অনুযায়ী এডিট করুন)
        $request->validate([
            'name' => 'required|string|max:255',
            'new_price' => 'nullable|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'category_id' => 'nullable|integer',
            'subcategory_id' => 'nullable|integer',
            'childcategory_id' => 'nullable|integer',
            'brand_id' => 'nullable|integer',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string',
            'product_code' => 'nullable|string',
            // Support multiple images like store(); validate only when files are present
            'image' => 'nullable|array',
            'image.*' => 'sometimes|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // 2) প্রোডাক্ট খুঁজে নিন
            $product = Product::findOrFail($id);

            // 3) $save_data সর্বদা ডিফল্ট অ্যারে দিয়ে শুরু করুন
            $save_data = [];

            // 4) আপডেটের জন্য ডেটা সংগ্রহ করুন (safe whitelist approach)
            $save_data = [
                'name' => $request->input('name', $product->name),
                'new_price' => $request->input('new_price', $product->new_price),
                'old_price' => $request->input('old_price', $product->old_price),
                'stock' => $request->input('stock', $product->stock),
                'category_id' => $request->input('category_id', $product->category_id),
                'subcategory_id' => $request->input('subcategory_id', $product->subcategory_id),
                'childcategory_id' => $request->input('childcategory_id', $product->childcategory_id),
                'brand_id' => $request->input('brand_id', $product->brand_id),
                'description' => $request->input('description', $product->description),
                'short_description' => $request->input('short_description', $product->short_description),
                'product_code' => $request->input('product_code', $product->product_code),
                'topsale' => $request->has('topsale') ? 1 : $product->topsale,
                'status' => $request->has('status') ? 1 : $product->status,
                'feature_product' => $request->has('feature_product') ? 1 : $product->feature_product,
            ];

            // Slug তৈরি করুন (যদি নাম পরিবর্তন হয়)
            if ($request->filled('name')) {
                $save_data['slug'] = Str::slug($request->input('name'));
                // ডুপ্লিকেট slug এড়ান
                $existingSlug = Product::where('slug', $save_data['slug'])
                    ->where('id', '!=', $id)
                    ->first();
                if ($existingSlug) {
                    $save_data['slug'] = $save_data['slug'] . '-' . time();
                }
            }

            // 5) ফাইল/ইমেজ হ্যান্ডেল করুন (multiple images appended)
            $images = $request->file('image');
            if ($images && is_array($images)) {
                foreach ($images as $file) {
                    if (!$file) { continue; }
                    $name = time() . '-' . $file->getClientOriginalName();
                    $name = strtolower(preg_replace('/\s+/', '-', $name));
                    $uploadPath = 'public/uploads/product/';
                    $file->move($uploadPath, $name);
                    $imageUrl = $uploadPath . $name;

                    $pimage = new Productimage();
                    $pimage->product_id = $product->id;
                    $pimage->image = $imageUrl;
                    $pimage->save();
                }
            }

            // 6) নিশ্চিত করুন $save_data সেট করা আছে (সেফটি চেক)
            if (empty($save_data)) {
                throw new \Exception('Save data is empty. Could not update product.');
            }

            // 7) DB-এ আপডেট করুন
            $product->update($save_data);

            // 8) কালার সিঙ্ক করুন (যদি প্রয়োজন)
            if ($request->filled('proColor')) {
                try {
                    $product->colors()->sync($request->proColor);
                } catch (\Throwable $e) {
                    Log::warning('Failed to sync colors: ' . $e->getMessage());
                }
            }

            // 9) সাইজ আপডেট করুন (যদি প্রোডাক্ট-সাইজ ভ্যারিয়েন্ট থাকে)
            if ($request->filled('sizes') && is_array($request->input('sizes'))) {
                // প্রথম পুরানো সাইজ ডিলিট করুন
                Productsize::where('product_id', $id)->delete();
                
                // নতুন সাইজ ইনসার্ট করুন
                foreach ($request->sizes as $key => $row) {
                    $sizeId = isset($row['size_id']) ? (int)$row['size_id'] : (int)$key;
                    $price = isset($row['price']) ? (float)$row['price'] : 0.0;
                    $stock = isset($row['stock']) ? (int)$row['stock'] : 0;

                    if ($sizeId > 0) {
                        DB::table('productsizes')->insert([
                            'product_id' => $id,
                            'size_id' => $sizeId,
                            'price' => $price,
                            'stock' => $stock,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // price_min / price_max আপডেট করুন
                $variantAgg = DB::table('productsizes')
                    ->where('product_id', $id)
                    ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                    ->first();
                
                if ($variantAgg && $variantAgg->min_price !== null) {
                    $product->price_min = $variantAgg->min_price;
                    $product->price_max = $variantAgg->max_price;
                    $product->saveQuietly();
                }
            }

            DB::commit();

            Toastr::success('Success', 'Product updated successfully.');
            return redirect()->route('products.index');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Product update failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'product_id' => $id,
                'request' => $request->except(['image', '_token'])
            ]);

            Toastr::error('Error', 'Failed to update product. See log for details.');
            return redirect()->back()->withInput();
        }
    }

    public function inactive(Request $request)
    {
        $inactive = Product::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }

    public function active(Request $request)
    {
        $active = Product::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }

    public function destroy(Request $request)
    {
        $delete_data = Product::find($request->hidden_id);
        if ($delete_data) {
            $delete_data->delete();
            Toastr::success('Success','Data delete successfully');
        } else {
            Toastr::error('Product not found.');
        }
        return redirect()->back();
    }

    public function imgdestroy(Request $request)
    {
        $delete_data = Productimage::find($request->id);
        if ($delete_data) {
            File::delete($delete_data->image);
            $delete_data->delete();
            Toastr::success('Success','Data delete successfully');
        } else {
            Toastr::error('Image not found.');
        }
        return redirect()->back();
    }

    public function pricedestroy(Request $request)
    {
        $delete_data = Productprice::find($request->id);
        if ($delete_data) {
            $delete_data->delete();
            Toastr::success('Success','Product price delete successfully');
        } else {
            Toastr::error('Price record not found.');
        }
        return redirect()->back();
    }

    public function update_deals(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['topsale' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Hot deals product status change']);
    }

    /**
     * AJAX endpoint: return price & stock for given product_id + size_id
     * GET /admin/ajax/size-price?product_id=1&size_id=2
     */
    public function ajaxSizePrice(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'size_id' => 'required|integer',
        ]);

        $productId = (int) $request->product_id;
        $sizeId = (int) $request->size_id;

        $row = DB::table('productsizes')
            ->where('product_id', $productId)
            ->where('size_id', $sizeId)
            ->first();

        if (!$row) {
            return response()->json(['status' => 'not_found', 'price' => null, 'stock' => 0]);
        }

        return response()->json([
            'status' => 'ok',
            'price'  => (string) $row->price,
            'stock'  => (int) $row->stock
        ]);
    }

    public function update_feature(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['feature_product' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Feature product status change']);
    }

    public function update_status(Request $request)
    {
        $products = Product::whereIn('id', $request->input('product_ids'))->update(['status' => $request->status]);
        return response()->json(['status'=>'success','message'=>'Product status change successfully']);
    }
}
