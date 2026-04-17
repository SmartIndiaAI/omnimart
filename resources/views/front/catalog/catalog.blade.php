<div class="row g-3" id="main_div">
    @if($items->count() > 0)
        @if ($checkType != 'list')
            @foreach ($items as $item)
            <div class="col-xxl-3 col-md-4 col-6">
                <div class="product-card ">
                    @if ($item->is_stock())
                        <div class="product-badge
                            @if($item->is_type == 'feature')
                            bg-warning
                            @elseif($item->is_type == 'new')
                            bg-danger
                            @elseif($item->is_type == 'top')
                            bg-info
                            @elseif($item->is_type == 'best')
                            bg-dark
                            @elseif($item->is_type == 'flash_deal')
                            bg-success
                            @endif
                            "> {{ __($item->is_type != 'undefine' ?  (str_replace('_',' ',__("$item->is_type"))) : '') }}
                        </div>
                    @else
                    <div class="product-badge bg-secondary border-default text-body
                    ">{{__('out of stock')}}</div>
                    @endif

                @if($item->previous_price && $item->previous_price !=0)
                <div class="product-badge product-badge2 bg-info"> -{{PriceHelper::DiscountPercentage($item)}}</div>
                @endif
                <div class="product-thumb">
                    <img class="lazy" src="{{url('/core/public/storage/images/'.$item->thumbnail)}}" alt="Product">
                    <div class="product-button-group">
                        <a class="product-button wishlist_store" href="{{route('user.wishlist.store',$item->id)}}" title="{{__('Wishlist')}}"><i class="icon-heart"></i></a>
                        <a class="product-button product_compare" href="javascript:;" data-target="{{route('front.compare.product',$item->id)}}" title="{{__('Compare')}}"><i class="icon-repeat"></i></a>
                        @include('includes.item_footer',['sitem' => $item])
                    </div>
                </div>
                <div class="product-card-body">
                    <div class="product-category">
                        <a href="{{route('front.catalog').'?category='.$item->category->slug}}">{{$item->category->name}}</a>
                    </div>
                    <h3 class="product-title"><a href="{{route('front.product',$item->slug)}}">
                        {{ Str::limit($item->name, 38) }}
                    </a></h3>
                    <div class="rating-stars">
                        {!! Helper::renderStarRating($item->reviews->avg('rating'))!!}
                    </div>
                    <h4 class="product-price">
                        @if ($item->previous_price !=0)
                        <del>{{PriceHelper::setPreviousPrice($item->previous_price)}}</del>
                        @endif
                        {{PriceHelper::grandCurrencyPrice($item)}}
                    </h4>
                </div>

                </div>
            </div>
            @endforeach
        @else
            @foreach ($items as $item)
                <div class="col-lg-12">
                    <div class="product-card product-list">
                        <div class="product-thumb" >
                        @if ($item->is_stock())

                            <div class="product-badge
                                @if($item->is_type == 'feature')
                                bg-warning
                                @elseif($item->is_type == 'new')
                                bg-danger
                                @elseif($item->is_type == 'top')
                                bg-info
                                @elseif($item->is_type == 'best')
                                bg-dark
                                @elseif($item->is_type == 'flash_deal')
                                bg-success
                                @endif
                                ">{{ __($item->is_type != 'undefine' ?  ucfirst(str_replace('_',' ',$item->is_type)) : '') }}
                            </div>
                            @else
                            <div class="product-badge bg-secondary border-default text-body
                            ">{{__('out of stock')}}</div>
                            @endif
                            @if($item->previous_price && $item->previous_price !=0)
                            <div class="product-badge product-badge2 bg-info"> -{{PriceHelper::DiscountPercentage($item)}}</div>
                            @endif

                            <img class="lazy" src="{{url('/core/public/storage/images/'.$item->thumbnail)}}" alt="Product">
                            <div class="product-button-group">
                                <a class="product-button wishlist_store" href="{{route('user.wishlist.store',$item->id)}}" title="{{__('Wishlist')}}"><i class="icon-heart"></i></a>
                                <a data-target="{{route('front.compare.product',$item->id)}}" class="product-button product_compare" href="javascript:;" title="{{__('Compare')}}"><i class="icon-repeat"></i></a>
                                @include('includes.item_footer',['sitem' => $item])
                            </div>
                        </div>
                            <div class="product-card-inner">
                                <div class="product-card-body">
                                    <div class="product-category"><a href="{{route('front.catalog').'?category='.$item->category->slug}}">{{$item->category->name}}</a></div>
                                    <h3 class="product-title"><a href="{{route('front.product',$item->slug)}}">
                                        {{ Str::limit($item->name, 52) }}
                                    </a></h3>
                                    <div class="rating-stars">
                                        {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                                    </div>
                                    <h4 class="product-price">
                                        @if ($item->previous_price !=0)
                                        <del>{{PriceHelper::setPreviousPrice($item->previous_price)}}</del>
                                        @endif
                                        {{PriceHelper::grandCurrencyPrice($item)}}
                                    </h4>
                                    <p class="text-sm sort_details_show  text-muted hidden-xs-down my-1">
                                    {{ Str::limit(strip_tags($item->sort_details), 100) }}
                                    </p>
                                </div>


                            </div>
                        </div>
                </div>
            @endforeach
        @endif
    @else
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body text-center">
                    <h4 class="h4 mb-0">{{ __('No Product Found') }}</h4>
                </div>
            </div>
        </div>
    @endif
</div>


<!-- Pagination-->
<div class="row mt-15" id="item_pagination">
    <div class="col-lg-12 text-center">
        {{$items->links()}}
    </div>
</div>

<script type="text/javascript" src="{{asset('assets/front/js/catalog.js')}}"></script>

<style>
    .explore-more-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 40px;
    }
    .explore-banner {
        position: relative;
        border-radius: 10px;
        overflow: hidden;
        aspect-ratio: 16/9;
    }
    .explore-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .explore-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 14px;
        transition: background 0.3s;
    }
    .explore-banner:hover .explore-overlay {
        background: rgba(0,0,0,0.5);
    }
    .something-similar-section {
        margin-top: 50px;
        padding: 30px;
        background: #f9f9f9;
        border-radius: 15px;
    }
    .brand-story-links a {
        display: inline-block;
        margin-right: 15px;
        margin-bottom: 10px;
        color: #666;
        font-size: 13px;
        text-decoration: underline;
    }
</style>

{{-- Explore More Section --}}
<div class="explore-more-section">
    <h4 class="h5 mt-50 mb-20">{{ __('Explore More') }}</h4>
    <div class="explore-more-grid">
        @php
            $explore_items = [
                ['name' => 'Bridal wear', 'link' => '#'],
                ['name' => 'Luxury Jewels', 'link' => '#'],
                ['name' => 'Festive Edit', 'link' => '#'],
                ['name' => 'New Arrivals', 'link' => '#'],
            ];
        @endphp
        @foreach($explore_items as $eItem)
            <a href="{{ $eItem['link'] }}" class="explore-banner">
                <img src="{{ asset('assets/front/images/placeholder.jpg') }}" alt="{{ $eItem['name'] }}">
                <div class="explore-overlay">{{ $eItem['name'] }}</div>
            </a>
        @endforeach
    </div>
</div>

{{-- Something Similar Section --}}
<div class="something-similar-section">
    <h4 class="h5 mb-20">{{ __('Something Similar') }}</h4>
    <div class="brand-story-links">
        @foreach($brands as $brand)
            <a href="{{ route('front.catalog') . '?brand=' . $brand->slug }}">{{ $brand->name }}</a>
        @endforeach
        <a href="#">Bridal Jewelry</a>
        <a href="#">Kundan Necklace</a>
        <a href="#">Silk Sarees</a>
        <a href="#">Designer Lehengas</a>
    </div>
</div>
