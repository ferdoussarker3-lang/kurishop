@if($products)
<div class="search_product">
		<ul>
		@foreach($products as $value)
		<a href="{{route('product',$value->slug)}}">
			<li>
					<div class="search_img">
						<img src="{{asset($value->image?$value->image->image:'')}}" alt="{{$value->name}}">
					</div>
					<div class="search_content">
						<p class="name">{{$value->name}}</p>
						{{-- Show price: uses shared price partial to display range/single correctly --}}
						<div class="price-wrap">
							@include('frontEnd.partials.price', ['product' => $value])
						</div>
					</div>
			</li>
		</a>
		@endforeach
	</ul>
</div>
@endif