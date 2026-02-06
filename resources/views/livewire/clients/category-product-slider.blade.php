<div>
    {{--<div class="small-product-slider row row-7 mbn-40" id="product-list">
        @foreach($products as $product)
            <div class="col mb-40">
                <div class="on-sale-product">
                    <a href="single-product.html" class="image">
                        @if($product->image  && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="" style="height: 165px;">
                        @else
                            <img src="{{asset('clients/assets/images/product/on-sale-7.jpg')}}" alt="Image">
                        @endif
                    </a>

                    <div class="content text-center">
                        <h4 class="title"><a href="#">{{$product->name}}</a></h4>
                        <div class="ratting">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>--}}
    <div class=" row " id="product-list">
        @foreach($products as $product)
            <div class="col-md-3 mb-40 mr-3">
                <div class="on-sale-product">
                    <a href="single-product.html" class="image">
                        @if($product->image  && file_exists(public_path('storage/' . $product->image)))
                            <img src="{{ asset('storage/' . $product->image) }}" alt="" style="height: 165px;">
                        @else
                            <img src="{{asset('clients/assets/images/product/on-sale-7.jpg')}}" alt="Image">
                        @endif
                    </a>

                    <div class="content text-center">
                        <h4 class="title"><a href="#">{{$product->name}}</a></h4>
                        <div class="ratting">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-half-o"></i>
                            <i class="fa fa-star-o"></i>
                        </div>
                    </div>
                </div>

            </div>
        @endforeach
    </div>
</div>
