 @php
  $product_discount = 0;
@endphp
@foreach($cartinfo as $key=>$value)
<tr>
  <td><img height="30" src="{{asset($value->options->image)}}"></td>
  <td>{{$value->name}}</td>
  <td>{{$value->options->size_name ?? '-'}} </td>
  <td>{{$value->options->color_name ?? '-'}} </td>
  <td>
    <div class="qty-cart vcart-qty">
      <div class="quantity">
          <button type="button" class="minus cart_decrement" value="{{$value->qty}}"  data-id="{{$value->rowId}}">-</button>
          <input type="text" value="{{$value->qty}}" readonly />
          <button type="button" class="plus cart_increment" value="{{$value->qty}}" data-id="{{$value->rowId}}">+</button>
      </div>
  </div>
  </td>
  <td>{{$value->price}}</td>
  <td class="discount"><input type="number" class="product_discount" value="{{$value->options->product_discount}}" placeholder="0.00" data-id="{{$value->rowId}}">
  </td>
  <td>{{($value->price - $value->options->product_discount)*$value->qty}}</td>
  <td><button type="button" class="btn btn-danger btn-xs cart_remove" data-id="{{$value->rowId}}"><i class="fa fa-times"></i></button></td>
</tr>

@php
  $product_discount += $value->options->product_discount*$value->qty;
  Session::put('product_discount',$product_discount);
@endphp

@endforeach
<script>
    function cart_content(){
           $.ajax({
             type:"GET",
             url:"{{route('admin.order.cart_content')}}",
             dataType: "html",
             success: function(cartinfo){
               $('#cartTable').html(cartinfo)
             }
          });
      }
      function cart_details(){
           $.ajax({
             type:"GET",
             url:"{{route('admin.order.cart_details')}}",
             dataType: "html",
             success: function(cartinfo){
               $('#cart_details').html(cartinfo)
             }
          });
      }
    // Delegate events so refreshed rows keep working
    $(document).on('click', '.cart_increment', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var qty = $(this).val();
      if(qty <= 0){ return; }
        if(id){
              $.ajax({
               cache: false,
               type:"POST",
               data:{
                '_token': '{{ csrf_token() }}',
                'id':id,
                'qty':qty
               },
               url:"{{route('admin.order.cart_increment')}}",
               dataType: "json",
            success: function(){
                cart_content();
                cart_details();
            },
            error: function(xhr, status, error){
                console.error('Cart increment failed:', error);
            }
          });
        }
   });
    $(document).on('click', '.cart_decrement', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        var qty = $(this).val();
      if(qty <= 1){ return; }
      if(id){
              $.ajax({
               cache: false, 
               type:"POST",
               data:{
                '_token': '{{ csrf_token() }}',
                'id':id,
                'qty':qty
               },
               url:"{{route('admin.order.cart_decrement')}}",
               dataType: "json",
            success: function(){
                cart_content();
                cart_details();
            },
            error: function(xhr, status, error){
                console.error('Cart decrement failed:', error);
            }
          });
        }
   });
    $(document).on('click', '.cart_remove', function(e){
        e.preventDefault();
        var id = $(this).data('id');
        if(id){
              $.ajax({
               cache: false,
               type:"POST",
               data:{
                '_token': '{{ csrf_token() }}',
                'id':id
               },
               url:"{{route('admin.order.cart_remove')}}",
               dataType: "json",
              success: function(){
                cart_content();
                cart_details();
            },
            error: function(xhr, status, error){
                console.error('Cart remove failed:', error);
            }
          });
        }
   });
   $(document).on('change', '.product_discount', function(){
        var id = $(this).data('id');
        var discount = $(this).val();
          $.ajax({
           cache: false,
           type:"POST",
           data:{
            '_token': '{{ csrf_token() }}',
            'id':id,
            'discount':discount
           },
           url:"{{route('admin.order.product_discount')}}",
           dataType: "json",
          success: function(){
            cart_content();
            cart_details();
          },
          error: function(xhr, status, error){
            console.error('Discount update failed:', error);
            alert('Discount update failed. Please try again.');
          }
        });
   });
    $(".cartclear").click(function(e){
      $.ajax({
           cache: false,
           type:"GET",
           url:"{{route('admin.order.cart_clear')}}",
           dataType: "json",
          success: function(){
            cart_content();
            cart_details();
          }
       });
   });// pshippingfee from total
    $("#area").on("change", function () {
        var id = $(this).val();
        $.ajax({
            type: "GET",
            data: { id: id },
            url: "{{route('admin.order.cart_shipping')}}",
            dataType: "html",
            success: function(){
               cart_content();
               cart_details();
            }
        });
    });
</script>