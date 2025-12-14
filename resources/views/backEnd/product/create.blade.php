@extends('backEnd.layouts.master')
@section('title','Product Create')
@section('css')
<style>
  .increment_btn,
  .remove_btn {
    margin-top: -17px;
    margin-bottom: 10px;
  }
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
        <h4 class="page-title">Product Create</h4>
      </div>
    </div>
  </div>
  <!-- end page title -->

  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <form action="{{route('products.store')}}" method="POST" class="row" data-parsley-validate="" enctype="multipart/form-data">
            @csrf

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="name" class="form-label">Product Name *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" id="name" required />
                @error('name') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="category_id" class="form-label">Categories *</label>
                <select class="form-control select2 @error('category_id') is-invalid @enderror" name="category_id" id="category_id" required>
                  <option value="">Select..</option>
                  @foreach($categories as $category)
                    <option value="{{$category->id}}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                  @endforeach
                </select>
                @error('category_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="subcategory_id" class="form-label">SubCategories (Optional)</label>
                <select class="form-control select2 @error('subcategory_id') is-invalid @enderror" id="subcategory_id" name="subcategory_id" data-placeholder="Choose ...">
                  <optgroup>
                    <option value="">Select..</option>
                  </optgroup>
                </select>
                @error('subcategory_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="childcategory_id" class="form-label">Child Categories (Optional)</label>
                <select class="form-control select2 @error('childcategory_id') is-invalid @enderror" id="childcategory_id" name="childcategory_id" data-placeholder="Choose ...">
                  <optgroup>
                    <option value="">Select..</option>
                  </optgroup>
                </select>
                @error('childcategory_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="brand_id" class="form-label">Brands</label>
                <select class="form-control select2 @error('brand_id') is-invalid @enderror" name="brand_id">
                  <option value="">Select..</option>
                  @foreach($brands as $value)
                    <option value="{{$value->id}}" {{ old('brand_id') == $value->id ? 'selected' : '' }}>{{$value->name}}</option>
                  @endforeach
                </select>
                @error('brand_id') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="purchase_price" class="form-label">Purchase Price *</label>
                <input type="text" class="form-control @error('purchase_price') is-invalid @enderror" name="purchase_price" value="{{ old('purchase_price') }}" id="purchase_price" required />
                @error('purchase_price') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <!-- NOTE: removed required from old_price & new_price -->
            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="old_price" class="form-label">Old Price</label>
                <input type="text" class="form-control @error('old_price') is-invalid @enderror" name="old_price" value="{{ old('old_price') }}" id="old_price" />
                @error('old_price') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="new_price" class="form-label">New Price</label>
                <input type="text" class="form-control @error('new_price') is-invalid @enderror" name="new_price" value="{{ old('new_price') }}" id="new_price" />
                @error('new_price') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-4">
              <div class="form-group mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="text" class="form-control @error('stock') is-invalid @enderror" name="stock" value="{{ old('stock') }}" id="stock" />
                @error('stock') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-4 mb-3">
              <label for="image">Image *</label>
              <div class="clone hide" style="display: none;">
                <div class="control-group input-group">
                  <input type="file" name="image[]" class="form-control" />
                  <div class="input-group-btn">
                    <button class="btn btn-danger" type="button"><i class="fa fa-trash"></i></button>
                  </div>
                </div>
              </div>
              <div class="input-group control-group increment">
                <input type="file" name="image[]" class="form-control @error('image') is-invalid @enderror" />
                <div class="input-group-btn">
                  <button class="btn btn-success btn-increment" type="button"><i class="fa fa-plus"></i></button>
                </div>
                @error('image') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pro_unit" class="form-label">Product Unit (Optional)</label>
                <input type="text" class="form-control @error('pro_unit') is-invalid @enderror" name="pro_unit" value="{{ old('pro_unit') }}" id="pro_unit" />
                @error('pro_unit') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="pro_video" class="form-label">Product Video (Optional)</label>
                <input type="text" class="form-control @error('pro_video') is-invalid @enderror" name="pro_video" value="{{ old('pro_video') }}" id="pro_video" />
                @error('pro_video') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <!-- Add hidden flag + checkbox for variants -->
            <div class="col-sm-12 mb-2">
              <input type="hidden" name="has_variants" value="0">
              <label>
                <input type="checkbox" id="has_variants" name="has_variants" value="1" {{ old('has_variants') ? 'checked' : '' }}>
                This product has variants (sizes/colors)
              </label>
            </div>

            <!-- Size (Option) multi select -->
            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="roles" class="form-label">Size (Option)</label>
                <select class="form-control select2" id="sizeMultiSelect" name="proSize[]" multiple="multiple">
                  <option value="">Select</option>
                  @foreach($sizes as $size)
                    <option value="{{$size->id}}">{{$size->sizeName}}</option>
                  @endforeach
                </select>
                @error('proSize') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>

              <!-- dynamic rows for price & stock per selected size -->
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
                    <tbody></tbody>
                  </table>
                  <small class="text-muted">Select sizes above — rows will be created automatically.</small>
                </div>
              </div>
            </div>

            <div class="col-sm-6">
              <div class="form-group mb-3">
                <label for="color" class="form-label">Color (Optional)</label>
                <select class="form-control select2" name="proColor[]" multiple="multiple">
                  <option value="">Select</option>
                  @foreach($colors as $color)
                    <option value="{{$color->id}}">{{$color->colorName}}</option>
                  @endforeach
                </select>
                @error('colors') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label for="description" class="form-label">Description *</label>
                <textarea name="description" rows="6" class="summernote form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                @error('description') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-12 mb-3">
              <div class="form-group">
                <label for="short_description" class="form-label">Short Description (প্রোডাক্টের নামের নিচে দেখাবে)</label>
                <textarea name="short_description" rows="3" class="summernote form-control @error('short_description') is-invalid @enderror" placeholder="সংক্ষিপ্ত বিবরণ (২০০ ক্যারেক্টার পর্যন্ত)">{{ old('short_description') }}</textarea>
                @error('short_description') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="status" class="d-block">Status</label>
                <label class="switch">
                  <input type="checkbox" value="1" name="status" checked />
                  <span class="slider round"></span>
                </label>
                @error('status') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

            <div class="col-sm-3 mb-3">
              <div class="form-group">
                <label for="topsale" class="d-block">Hot Deals</label>
                <label class="switch">
                  <input type="checkbox" value="1" name="topsale" />
                  <span class="slider round"></span>
                </label>
                @error('topsale') <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span> @enderror
              </div>
            </div>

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
<script src="{{asset('public/backEnd/')}}/assets/libs/summernote/summernote-lite.min.js"></script>

<script>
  // summernote
  $(".summernote").summernote({ placeholder: "Enter Your Text Here" });

  // select2 init
  $(".select2").select2();
  $('#sizeMultiSelect').select2({ placeholder: "Select sizes", allowClear: true });

  // image increment logic
  $(document).ready(function () {
    $(".btn-increment").click(function () {
      var html = $(".clone").html();
      $(".increment").after(html);
    });
    $("body").on("click", ".btn-danger", function () {
      $(this).parents(".control-group").remove();
    });
  });

  // existing increment_price logic (if you use)
  $(document).ready(function () {
    $(".increment_btn").click(function () {
      var html = $(".clone_price").html();
      $(".increment_price").after(html);
    });
    $("body").on("click", ".remove_btn", function () {
      $(this).parents(".increment_control").remove();
    });
  });

  // category -> subcategory ajax retain your code
  $("#category_id").on("change", function () {
    var ajaxId = $(this).val();
    if (ajaxId) {
      $.ajax({
        type: "GET",
        url: "{{url('ajax-product-subcategory')}}?category_id=" + ajaxId,
        success: function (res) {
          if (res) {
            $("#subcategory_id").empty().append('<option value="0">Choose...</option>');
            $.each(res, function (key, value) {
              $("#subcategory_id").append('<option value="' + key + '">' + value + "</option>");
            });
          } else {
            $("#subcategory_id").empty();
          }
        },
      });
    } else {
      $("#subcategory_id").empty();
    }
  });

  $("#subcategory_id").on("change", function () {
    var ajaxId = $(this).val();
    if (ajaxId) {
      $.ajax({
        type: "GET",
        url: "{{url('ajax-product-childcategory')}}?subcategory_id=" + ajaxId,
        success: function (res) {
          if (res) {
            $("#childcategory_id").empty().append('<option value="0">Choose...</option>');
            $.each(res, function (key, value) {
              $("#childcategory_id").append('<option value="' + key + '">' + value + "</option>");
            });
          } else {
            $("#childcategory_id").empty();
          }
        },
      });
    } else {
      $("#childcategory_id").empty();
    }
  });

  // === Size -> dynamic price & stock rows ===
  $(document).ready(function(){
    $('#sizeMultiSelect').on('change', function(){
      let selected = $(this).val() || []; // array of size_ids

      // map id -> text
      let options = {};
      $('#sizeMultiSelect option').each(function(){
        options[$(this).val()] = $(this).text();
      });

      let tbody = $('#sizes-price-table tbody');
      let present = {};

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

    // remove row handler
    $(document).on('click', '.remove-size-row', function(){
      let tr = $(this).closest('tr');
      let sid = tr.data('size-id') + '';

      // unselect in select2 and trigger change
      let sel = $('#sizeMultiSelect').val() || [];
      sel = sel.filter(x => x !== sid);
      $('#sizeMultiSelect').val(sel).trigger('change');

      tr.remove();
    });
  });

  // ===== Toggle required for new/old price and stock based on has_variants =====
  document.addEventListener('DOMContentLoaded', function () {
    const hasVariantsCheckbox = document.getElementById('has_variants');
    const newPriceInput = document.getElementById('new_price');
    const oldPriceInput = document.getElementById('old_price');
    const stockInput = document.getElementById('stock');

    function toggleRequireds() {
      if (hasVariantsCheckbox.checked) {
        // variant product: product-level prices & stock are not required
        newPriceInput.removeAttribute('required');
        oldPriceInput.removeAttribute('required');
        stockInput.removeAttribute('required');
      } else {
        // simple product: make them required on client side
        newPriceInput.setAttribute('required','required');
        oldPriceInput.setAttribute('required','required');
        stockInput.setAttribute('required','required');
      }
    }

    toggleRequireds();
    hasVariantsCheckbox.addEventListener('change', toggleRequireds);
  });
</script>
@endsection
