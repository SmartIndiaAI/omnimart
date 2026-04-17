@foreach($items as $item)
    <div class="col-lg-2 col-md-4 col-6">
        <div class="product-card">
            <div class="product-thumb">
                @if (!$item->is_stock())
                    <div class="product-badge bg-secondary border-default text-body">
                        {{ __('out of stock') }}
                    </div>
                @endif

                @if ($item->previous_price && $item->previous_price != 0)
                    <div class="product-badge product-badge2 bg-info">
                        -{{ \App\Helpers\PriceHelper::DiscountPercentage($item) }}
                    </div>
                @endif

                <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $item->thumbnail) }}" alt="Product">

                <div class="product-button-group">
                    <a class="product-button wishlist_store" href="{{ route('user.wishlist.store', $item->id) }}" title="{{ __('Wishlist') }}">
                        <i class="icon-heart"></i>
                    </a>
                    <a data-target="{{ route('front.compare.product', $item->id) }}" class="product-button product_compare" href="javascript:;" title="{{ __('Compare') }}">
                        <i class="icon-repeat"></i>
                    </a>
                    @if ($item->is_stock())
                        <a class="product-button add_to_single_cart" data-target="{{ $item->id }}" href="javascript:;" title="{{ __('To Cart') }}">
                            <i class="icon-shopping-cart"></i>
                        </a>
                    @else
                        <a class="product-button" href="{{ route('front.product', $item->slug) }}" title="{{ __('Details') }}">
                            <i class="icon-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="product-card-body">
                <div class="product-category">
                    <a href="{{ route('front.catalog') . '?category=' . $item->category->slug }}">
                        {{ $item->category->name }}
                    </a>
                </div>

                <h3 class="product-title">
                    <a href="{{ route('front.product', $item->slug) }}">
                        {{ Str::limit($item->name, 35) }}
                    </a>
                </h3>

                <div class="rating-stars">
                    {!! \App\Helpers\Helper::renderStarRating($item->reviews->avg('rating')) !!}
                </div>

                <h4 class="product-price">
                    @if ($item->previous_price != 0)
                        <del>{{ \App\Helpers\PriceHelper::setPreviousPrice($item->previous_price) }}</del>
                    @endif
                    {{ \App\Helpers\PriceHelper::grandCurrencyPrice($item) }}
                </h4>
            </div>
        </div>
    </div>
@endforeach
