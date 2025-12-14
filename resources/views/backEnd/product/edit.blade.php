@extends('backEnd.layouts.master')
@section('title','Product Edit')
@section('css')
<style>
  .increment_btn,
  .remove_btn,
  .btn-warning {
    margin-top: -17px;
    margin-bottom: 10px;
  }
  .edit-image { width: 60px; margin-right:8px; margin-bottom:8px; }
</style>
<link href="{{asset('public/backEnd')}}/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('public/backEnd')}}/assets/libs/summernote/summernote-lite.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="container-fluid">
  <!-- start page title -->
  <div class="row">
    <div class="col-12">
      <div class="page-title-box">
        <div class="page-title-right">
          <a href="{{route('products.index')}}" class="btn btn-primary rounded-pill">Manage</a>
        </div>
        <h4 class="page-title">Product Edit</h4>
      </div>
    </div>
  </div>
  <!-- end page title -->
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <!-- IMPORTANT: novalidate + exclude new_price, old_price, stock from Parsley -->
          <form action="{{ route('products.update', $edit_data->id) }}" method="POST" class="row" enctype="multipart/form-data" name="editForm" novalidate data-parsley-excluded="#new_price,#old_price,#stock">
            @csrf
            @method('PUT')
            <input type="hidden" value="{{ $edit_data->id }}" name="id" />

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="name" class="form-label">Product Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{$edit_data->name }}" id="name" required />
                @error('name')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col-end -->

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="category_id" class="form-label">Categories *</label>
                <select class="form-control form-select select2 @error('category_id') is-invalid @enderror" name="category_id" id="category_id" required>
                  <optgroup>
                    <option value="">Select..</option>
                    @foreach($categories as $category)
                      <option value="{{$category->id}}" @if($edit_data->category_id==$category->id) selected @endif>{{$category->name}}</option>
                      @foreach ($category->childrenCategories as $childCategory)
                        <option value="{{$childCategory->id}}" @if($edit_data->category_id==$childCategory->id) selected @endif>- {{$childCategory->name}}</option>
                      @endforeach
                    @endforeach
                  </optgroup>
                </select>
                @error('category_id')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="subcategory_id" class="form-label">SubCategories (Optional)</label>
                <select class="form-control form-select select2-multiple @error('subcategory_id') is-invalid @enderror" id="subcategory_id" name="subcategory_id" data-placeholder="Choose ...">
                  <optgroup>
                    <option value="">Select..</option>
                    @foreach($subcategory as $key=>$value)
                      <option value="{{$value->id}}" @if($edit_data->subcategory_id == $value->id) selected @endif>{{$value->subcategoryName}}</option>
                    @endforeach
                  </optgroup>
                </select>
                @error('subcategory_id')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
             <!-- col end -->

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="childcategory_id" class="form-label">Child Categories (Optional)</label>
                <select class="form-control form-select select2-multiple @error('childcategory_id') is-invalid @enderror" id="childcategory_id" name="childcategory_id" data-placeholder="Choose ...">
                  <optgroup>
                    <option value="">Select..</option>
                    @foreach($childcategory as $key=>$value)
                      <option value="{{$value->id}}" @if($edit_data->childcategory_id == $value->id) selected @endif>{{$value->childcategoryName}}</option>
                    @endforeach
                  </optgroup>
                </select>
                @error('childcategory_id')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="brand_id" class="form-label">Brands</label>
                <select class="form-control select2 @error('brand_id') is-invalid @enderror" value="{{ old('brand_id') }}" name="brand_id">
                  <option value="">Select..</option>
                  @foreach($brands as $value)
                    <option value="{{$value->id}}" @if($edit_data->brand_id==$value->id) selected @endif>{{$value->name}}</option>
                  @endforeach
                </select>
                @error('brand_id')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="purchase_price" class="form-label">Purchase Price *</label>
                <input type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ $edit_data->purchase_price}}" id="purchase_price" required />
                @error('purchase_price')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col-end -->

            <!-- NOTE: old_price/new_price/stock NOT required on client-side -->
            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="old_price" class="form-label">Old Price</label>
                <input type="text" class="form-control @error('old_price') is-invalid @enderror" name="old_price" value="{{ $edit_data->old_price }}" id="old_price" />
                @error('old_price')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col-end -->

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="new_price" class="form-label">New Price</label>
                <input type="text" class="form-control @error('new_price') is-invalid @enderror" name="new_price" value="{{ $edit_data->new_price }}" id="new_price" />
                @error('new_price')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col-end -->

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="text" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ $edit_data->stock }}" id="stock" />
                @error('stock')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col-end -->

            <div class="col-sm-4 mb-3">
              <label for="image">Image *</label>
              <div class="input-group control-group increment">
                <input type="file" name="image[]" class="form-control @error('image') is-invalid @enderror" />
                <div class="input-group-btn">
                  <button class="btn btn-success btn-increment" type="button"><i class="fa fa-plus"></i></button>
                </div>
                @error('image')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>

              <div class="clone hide" style="display: none;">
                <div class="control-group input-group">
                  <input type="file" name="image[]" class="form-control" />
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button"><i class="fa fa-trash"></i></button>
                  </div>
                </div>
              </div>
              <div class="product_img">
                @foreach($edit_data->images as $image)
                  <img src="{{asset($image->image)}}" class="edit-image border" alt="" />
                  <a href="{{route('products.image.destroy',['id'=>$image->id])}}" class="btn btn-xs btn-danger waves-effect waves-light"><i class="mdi mdi-close"></i></a>
                @endforeach
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-12 mb-2">
              <!-- hidden flag and checkbox to indicate variant product (optional) -->
              <input type="hidden" name="has_variants" id="has_variants_hidden" value="{{ $selectsizes->isNotEmpty() ? 1 : 0 }}">
              <label>
                <input type="checkbox" id="has_variants_checkbox" name="has_variants_checkbox" value="1" {{ $selectsizes->isNotEmpty() ? 'checked' : '' }}>
                This product has variants (sizes/colors)
              </label>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="roles" class="form-label">Size (Optional)</label>
                <select class="form-control select2" id="sizeMultiSelect" name="proSize[]" multiple="multiple">
                  <option value="">Select</option>
                  @foreach($totalsizes as $totalsize)
                    <option value="{{$totalsize->id}}"
                      @if($selectsizes->pluck('size_id')->contains($totalsize->id)) selected @endif >
                      {{$totalsize->sizeName}}
                    </option>
                  @endforeach
                </select>

                @error('sizes')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>

              <!-- dynamic rows for price & stock -->
              <div class="card mt-2">
                <div class="card-body">
                  <h5>Sizes Price & Stock</h5>
                  <table class="table table-sm" id="sizes-price-table">
                    <thead>
                      <tr>
                        <th>Size</th>
                        <th>Price (TK)</th>
                        <th>Stock</th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      {{-- prefill from DB --}}
                      @foreach($selectsizes as $ps)
                        <tr data-size-id="{{ $ps->size_id }}">
                          <td>
                            {{ optional($ps->size)->sizeName ?? $ps->size_id }}
                            <input type="hidden" name="sizes[{{ $ps->size_id }}][size_id]" value="{{ $ps->size_id }}">
                          </td>
                          <td><input type="text" name="sizes[{{ $ps->size_id }}][price]" class="form-control" value="{{ $ps->price }}"></td>
                          <td><input type="number" name="sizes[{{ $ps->size_id }}][stock]" class="form-control" value="{{ $ps->stock }}"></td>
                          <td><button type="button" class="btn btn-sm btn-danger remove-size-row">Remove</button></td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                  <small class="text-muted">Select sizes above — rows will be created automatically.</small>
                </div>
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="color" class="form-label">Color (Optional)</label>
                <select class="form-control select2" name="proColor[]" multiple="multiple">
                  <option value="">Select..</option>
                  @foreach($totalcolors as $totalcolor)
                    <option value="{{$totalcolor->id}}"
                      @foreach($selectcolors as $selectcolor)
                        @if($totalcolor->id == $selectcolor->color_id) selected="selected" @endif
                      @endforeach
                    >{{$totalcolor->colorName}}</option>
                  @endforeach
                </select>
                @error('colors')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
             <!--col end -->

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" rows="6" class="summernote form-control @error('description') is-invalid @enderror">{{$edit_data->description}}</textarea>
                @error('description')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label for="short_description" class="form-label">Short Description (প্রোডাক্টের নামের নিচে দেখাবে)</label>
                <textarea name="short_description" rows="3" class="summernote form-control @error('short_description') is-invalid @enderror" placeholder="সংক্ষিপ্ত বিবরণ (২০০ ক্যারেক্টার পর্যন্ত)">{{$edit_data->short_description ?? ''}}</textarea>
                @error('short_description')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="status" class="d-block">Status</label>
                <label class="switch">
                  <input type="checkbox" value="1" name="status" @if($edit_data->status==1)checked @endif>
                  <span class="slider round"></span>
                </label>
                @error('status')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="topsale" class="d-block">Hot Deals</label>
                <label class="switch">
                  <input type="checkbox" value="1" name="topsale" @if($edit_data->topsale==1)checked @endif>
                  <span class="slider round"></span>
                </label>
                @error('topsale')
                <span class="invalid-feedback" role="alert">
                  <strong>{{ $message }}</strong>
                </span>
                @enderror
              </div>
            </div>
            <!-- col end -->

            <div>
              <input type="submit" class="btn btn-success" value="Submit" />
            </div>

          </form>
        </div>
        <!-- end card-body-->
      </div>
      <!-- end card-->
    </div>
    <!-- end col-->
  </div>
</div>
@endsection

@section('script')
<script src="{{asset('public/backEnd/')}}/assets/libs/parsleyjs/parsley.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-validation.init.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/libs/select2/js/select2.min.js"></script>
<script src="{{asset('public/backEnd/')}}/assets/js/pages/form-advanced.init.js"></script>
<!-- Plugins js -->
<script src="{{asset('public/backEnd/')}}/assets/libs//summernote/summernote-lite.min.js"></script>

<script>
  // summernote
  $(".summernote").summernote({ placeholder: "Enter Your Text Here" });

  // existing image increment logic
  $(document).ready(function () {
    $(".btn-increment").click(function () {
      var html = $(".clone").html();
      $(".increment").after(html);
    });
    $("body").on("click", ".btn-danger", function () {
      $(this).parents(".control-group").remove();
    });
  });
</script>

<script>
$(document).ready(function(){

  // initialize select2 for all selects (including sizeMultiSelect)
  $(".select2").select2({ width: '100%' });

  // explicitly init our size select with placeholder
  $('#sizeMultiSelect').select2({
    placeholder: "Select sizes",
    allowClear: true,
    width: '100%'
  });

  // when size selection changes -> sync table rows
  $('#sizeMultiSelect').on('change', function(){
    let selected = $(this).val() || []; // array of selected size ids as strings

    // build map id->text
    let options = {};
    $('#sizeMultiSelect option').each(function(){
      options[$(this).val()] = $(this).text();
    });

    let tbody = $('#sizes-price-table tbody');
    let present = {};

    // mark existing rows
    tbody.find('tr').each(function(){
      let sid = $(this).data('size-id') + '';
      present[sid] = true;
    });

    // add rows for newly selected sizes
    selected.forEach(function(sid){
      if(!present[sid]){
        let row = `<tr data-size-id="${sid}">
          <td>${options[sid] || ''}<input type="hidden" name="sizes[${sid}][size_id]" value="${sid}"></td>
          <td><input type="text" name="sizes[${sid}][price]" class="form-control" value=""></td>
          <td><input type="number" name="sizes[${sid}][stock]" class="form-control" value=""></td>
          <td><button type="button" class="btn btn-sm btn-danger remove-size-row">Remove</button></td>
        </tr>`;
        tbody.append(row);
      }
    });

    // remove rows when deselected
    tbody.find('tr').each(function(){
      let sid = $(this).data('size-id') + '';
      if(selected.indexOf(sid) === -1){
        $(this).remove();
      }
    });

  });

  // remove row handler (also unselect option in select2)
  $(document).on('click', '.remove-size-row', function(){
    let tr = $(this).closest('tr');
    let sid = tr.data('size-id') + '';

    // unselect from select2
    let sel = $('#sizeMultiSelect').val() || [];
    sel = sel.filter(x => x !== sid);
    $('#sizeMultiSelect').val(sel).trigger('change');

    tr.remove();
  });

});
</script>

<script type="text/javascript">
  // set category/subcategory/childcategory selects (already set server-side for most)
  document.forms["editForm"].elements["category_id"].value = "{{$edit_data->category_id}}";
  document.forms["editForm"].elements["subcategory_id"].value = "{{$edit_data->subcategory_id}}";
  document.forms["editForm"].elements["childcategory_id"].value = "{{$edit_data->childcategory_id}}";
</script>

<!-- FINAL safety JS to remove client-side required & re-init Parsley excluding the fields -->
<script>
  (function(){
    var $form = $('form[name="editForm"]');

    // ensure novalidate present
    if ($form.length && !$form.attr('novalidate')) {
      $form.attr('novalidate', 'novalidate');
    }

    // remove any leftover required attributes on these fields
    $('#new_price, #old_price, #stock').removeAttr('required');

    // if Parsley is available, destroy & re-init with exclusion
    try {
      if ($form.length && typeof $form.parsley === 'function') {
        try { $form.parsley().destroy(); } catch(e) {}
        $form.attr('data-parsley-excluded', '#new_price,#old_price,#stock');
        $form.parsley();
      }
    } catch(e) {
      console.log('Parsley exclude/init skipped:', e);
    }
  })();
</script>

@endsection
