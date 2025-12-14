@extends('backEnd.layouts.master')
@section('title','Product Price Edit')
@section('css')
<style>
    .table input {
        width: 100%;
    }
    .variant-row {
        background-color: #f8f9fa;
    }
    .variant-row td {
        padding-left: 30px !important;
        font-size: 0.9em;
    }
    .product-name {
        font-weight: 600;
    }
</style>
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
        <h4 class="page-title">Product Price & Stock Edit</h4>
      </div>
    </div>
  </div>
  <!-- end page title -->
  <div class="row justify-content-center">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-body">
          <form action="{{route('products.price_update')}}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name / Size</th>
                            <th>Old Price</th>
                            <th>New Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                {{$product->id}}
                                <input type="hidden" name="ids[]" value="{{$product->id}}" />
                            </td>
                            <td class="product-name">{{$product->name}}</td>
                            <td>
                                <input type="number" class="form-control" name="old_price[]" value="{{$product->old_price}}" step="0.01" />
                            </td>
                            <td>
                                <input type="number" class="form-control" name="new_price[]" value="{{$product->new_price}}" step="0.01" />
                            </td>
                            <td>
                                <input type="number" class="form-control" name="stock[]" value="{{$product->stock}}" />
                            </td>
                        </tr>
                        
                        @if($product->prosizes && $product->prosizes->count() > 0)
                            @foreach($product->prosizes as $prosize)
                            <tr class="variant-row">
                                <td></td>
                                <td>
                                    <i class="mdi mdi-arrow-right-bold"></i> 
                                    Size: <strong>{{ $prosize->size->sizeName ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="variant_sizes[{{$product->id}}][{{$prosize->size_id}}][price]" 
                                           value="{{$prosize->price}}" 
                                           step="0.01" 
                                           placeholder="Price" />
                                </td>
                                <td colspan="2">
                                    <input type="number" class="form-control form-control-sm" 
                                           name="variant_sizes[{{$product->id}}][{{$prosize->size_id}}][stock]" 
                                           value="{{$prosize->stock}}" 
                                           placeholder="Stock" />
                                </td>
                            </tr>
                            @endforeach
                        @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
              <input type="submit" class="btn btn-success" value="Update All Prices" />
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
<script>
$(document).ready(function(){
    // Optional: Add any JavaScript for price editing
});
</script>
@endsection
