@extends('master.front')
@section('meta')
    <meta name="keywords" content="{{ $setting->meta_keywords }}">
    <meta name="description" content="{{ $setting->meta_description }}">
@endsection

@section('styleplugins')
    <style>
        .price-badge {
            width: 140px;
            height: 140px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            position: relative;
            margin: 0 auto;
            transition: all 0.3s ease;
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px var(--primary-color);
            text-decoration: none !important;
        }
        .price-badge:hover {
            transform: scale(1.1);
            box-shadow: 0 0 0 4px #fff, 0 0 0 6px var(--primary-color);
        }
        .price-badge-link {
            text-decoration: none !important;
        }
        .just-in-banner {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 30px;
            display: block;
        }
        .just-in-banner img {
            width: 100%;
            transition: transform 0.5s ease;
        }
        .just-in-banner:hover img {
            transform: scale(1.05);
        }
        .just-in-content {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            color: #fff;
            padding: 0 20px;
        }
        .just-in-content h4 {
            color: #fff;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .just-in-content .shop-now {
            display: inline-block;
            padding: 8px 25px;
            background: #fff;
            color: #000;
            font-weight: 600;
            border-radius: 20px;
            text-transform: uppercase;
            font-size: 12px;
        }
        .look-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            background: #f8f8f8;
            margin-bottom: 20px;
            border: 1px solid #eee;
            transition: all 0.3s ease;
            max-width: 250px;
            margin: 0 auto;
        }
        .look-thumb {
            position: relative;
            aspect-ratio: 9/16;
            background: #000;
            overflow: hidden;
        }
        .look-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .look-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 100%;
            text-align: center;
        }
        .shop-btn {
            display: inline-block;
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.9);
            color: #000;
            font-weight: 700;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .popular-category-circular {
            text-align: center;
            margin-bottom: 30px;
        }
        .popular-category-circular .img-wrapper {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 15px;
            border: 3px solid #eee;
            transition: all 0.3s ease;
            position: relative;
        }
        .popular-category-circular:hover .img-wrapper {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .popular-category-circular img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .popular-category-circular h4 {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            color: #333;
            letter-spacing: 0.5px;
        }
        .collection-banner {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
        }
        .collection-banner img {
            width: 100%;
            transition: transform 0.5s ease;
        }
        .collection-banner:hover img {
            transform: scale(1.05);
        }
        .collection-content {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            padding: 0 20px;
            color: #fff;
        }
        .collection-content h3 {
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        .collection-content p {
            font-size: 14px;
            margin-bottom: 15px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        .feature-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            grid-template-rows: auto auto;
            gap: 20px;
        }
        .grid-item {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
        }
        .grid-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .grid-item.large-vertical {
            grid-row: span 2;
        }
        .grid-item.large-horizontal {
            grid-column: span 1;
        }
        .testimonial-card {
            padding: 30px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin: 10px;
            text-align: center;
        }
        .testimonial-content p {
            font-style: italic;
            font-size: 18px;
            color: #555;
            line-height: 1.6;
        }
        .testimonial-footer h5 {
            margin-top: 20px;
            font-weight: 700;
            color: #333;
        }
    </style>
@endsection

@section('content')

    @php
        $looks = [
            (object)['type' => 'image', 'media' => 'placeholder.png', 'link' => '#', 'title' => 'Look 1'],
            (object)['type' => 'image', 'media' => 'placeholder.png', 'link' => '#', 'title' => 'Look 2'],
            (object)['type' => 'image', 'media' => 'placeholder.png', 'link' => '#', 'title' => 'Look 3'],
            (object)['type' => 'image', 'media' => 'placeholder.png', 'link' => '#', 'title' => 'Look 4'],
        ];
    @endphp

    {{-- Shop The Look Section --}}
    <section class="shop-the-look-section mt-50 mb-50">
        <div class="container">
            <h2 class="h3 mb-40 text-center">{{ __('Shop The Look') }}</h2>
            <div class="row">
                <div class="col-lg-12">
                    <div class="shop-the-look-slider owl-carousel">
                        @foreach($looks as $look)
                            <div class="slider-item">
                                <div class="look-card">
                                    <div class="look-thumb">
                                        @if($look->type == 'video')
                                            <video class="look-video" autoplay loop muted playsinline>
                                                <source src="{{ url('/core/public/storage/images/' . $look->media) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        @else
                                            <img src="{{ url('/core/public/storage/images/' . $look->media) }}" alt="Look Image">
                                        @endif
                                        <div class="look-overlay">
                                            <a href="{{ $look->link }}" class="shop-btn">{{ __('Shop Now') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($setting->is_slider == 1)
        <div class="slider-area-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <!-- Main Slider-->
                        <div class="hero-slider">
                            <div class="hero-slider-main owl-carousel dots-inside">
                                @foreach ($sliders as $slider)
                                    <div class="item
                                    @if (\DB::table('languages')->where('is_default', 1)->first()->rtl == 1) d-flex justify-content-end @endif
                                    "
                                        style="background: url('{{ url('/core/public/storage/images/' . $slider->photo) }}')">
                                        <div class="item-inner">
                                            <div class="from-bottom">
                                                @if ($slider->logo)
                                                    <img class="d-inline-block brand-logo"
                                                        src="{{ url('/core/public/storage/images/' . $slider->logo) }}" alt="logo">
                                                @endif
                                                <div class="title text-body">{{ $slider->title }}</div>
                                                <div class="subtitle text-body">{{ $slider->details }}</div>
                                            </div>
                                            @if ($slider->link != '#')
                                                <a class="btn btn-primary scale-up delay-1" href="{{ $slider->link }}">
                                                    <span>{{ __('Buy Now') }}</span>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    @if (isset($hero_banner))
                        <div class="col-lg-4 d-none d-lg-block">
                            <a href="{{ $hero_banner['url1'] }}" class="sright-image">
                                <img src="{{ url('/core/public/storage/images/' . $hero_banner['img1']) }}" alt="">
                                <div class="inner-content">

                                    @if (isset($hero_banner['subtitle1']))
                                        <p>{{ $hero_banner['subtitle1'] }}</p>
                                    @endif

                                    @if (isset($hero_banner['title1']))
                                        <h4>{{ $hero_banner['title1'] }}</h4>
                                    @endif
                                </div>
                            </a>
                            <a href="{{ $hero_banner['url2'] }}" class="sright-image mb-0">
                                <img src="{{ url('/core/public/storage/images/' . $hero_banner['img2']) }}" alt="">
                                <div class="inner-content">
                                    @if (isset($hero_banner['subtitle2']))
                                        <p>{{ $hero_banner['subtitle2'] }}</p>
                                    @endif
                                    @if (isset($hero_banner['title2']))
                                        <h4>{{ $hero_banner['title2'] }}</h4>
                                    @endif
                                </div>
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @endif

    {{-- Shop By Price Section --}}
    <section class="shop-by-price-section mt-50 mb-50">
        <div class="container text-center">
            <h2 class="h3 mb-40">{{ __('Shop By Price') }}</h2>
            <div class="row justify-content-center g-4">
                @php
                    $prices = [
                        ['label' => 'Under 399', 'max' => 399],
                        ['label' => 'Under 599', 'max' => 599],
                        ['label' => 'Under 999', 'max' => 999],
                        ['label' => 'Under 1999', 'max' => 1999],
                    ];
                @endphp
                @foreach($prices as $pItem)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('front.catalog') . '?minPrice=0&maxPrice=' . $pItem['max'] }}" class="price-badge-link">
                            <div class="price-badge">
                                <span class="price-text">{{ $pItem['label'] }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Just In Section --}}
    @if(isset($hero_banner))
    <section class="just-in-section mt-50 mb-50">
        <div class="container">
            <h2 class="h3 mb-40 text-center">{{ __('Just In') }}</h2>
            <div class="row gx-4">
                <div class="col-md-6 text-center">
                    <a href="{{ $hero_banner['url1'] }}" class="just-in-banner">
                        <img src="{{ url('/core/public/storage/images/' . $hero_banner['img1']) }}" alt="">
                        <div class="just-in-content">
                            <h4>{{ $hero_banner['title1'] ?? 'Collection One' }}</h4>
                            <span class="shop-now">{{ __('Shop Now') }}</span>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 text-center">
                    <a href="{{ $hero_banner['url2'] }}" class="just-in-banner">
                        <img src="{{ url('/core/public/storage/images/' . $hero_banner['img2']) }}" alt="">
                        <div class="just-in-content">
                            <h4>{{ $hero_banner['title2'] ?? 'Collection Two' }}</h4>
                            <span class="shop-now">{{ __('Shop Now') }}</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if ($setting->is_service == 1)
        <section class="service-section">
            <div class="container">
                <div class="row">
                    @foreach ($services as $service)
                        <div class="col-lg-3 col-sm-6 text-center mb-30">
                            <div class="single-service single-service2">
                                <img src="{{ url('/core/public/storage/images/' . $service->photo) }}" alt="Shipping">
                                <div class="content">
                                    <h6 class="mb-2">{{ $service->title }}</h6>
                                    <p class="text-sm text-muted mb-0">{{ $service->details }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Customer Stories Section --}}
    @if(count($reviews) > 0)
    <section class="customer-stories-section mt-50 mb-50 bg-light py-5">
        <div class="container text-center">
            <h2 class="h3 mb-40 text-center">{{ __('Customer Stories') }}</h2>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="customer-stories-slider owl-carousel">
                        @foreach ($reviews as $review)
                            <div class="slider-item">
                                <div class="testimonial-card">
                                    <div class="testimonial-content">
                                        <p>"{{ $review->review }}"</p>
                                    </div>
                                    <div class="testimonial-footer">
                                        <h5>{{ $review->user->first_name }} {{ $review->user->last_name }}</h5>
                                        <div class="rating-stars">
                                            {!! \Helper::renderStarRating($review->rating) !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- About Us Section --}}
    <section class="about-us-section mt-50 mb-50">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <img class="lazy img-fluid rounded shadow" data-src="{{ asset('assets/front/images/about-brand.jpg') }}" alt="About Us">
                </div>
                <div class="col-lg-6">
                    <div class="about-content pl-lg-5">
                        <h2 class="h3 mb-4">{{ __('Our Heritage') }}</h2>
                        <p class="mb-3">{{ __('Born out of a passion for preserving traditional craftsmanship, our brand brings together the finest textiles and artisanal jewelry from across the country.') }}</p>
                        <p class="mb-4">{{ __('Every piece in our collection tells a story of heritage, skill, and timeless beauty, designed for the modern connoisseur who values authenticity.') }}</p>
                        <a href="{{ route('front.page', 'about-us') }}" class="btn btn-outline-dark px-4" style="border-radius: 30px;">{{ __('READ OUR STORY') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($setting->campaign_status == 1)
        <div class="deal-of-day-section mt-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2 class="h3">{{ $setting->campaign_title }}</h2>
                            <div class="right-area">
                                <div class="countdown countdown-alt" data-date-time="{{ $setting->campaign_end_date }}">
                                </div>
                                <a class="right_link" href="{{ route('front.campaign') }}">{{ __('View All') }} <i
                                        class="icon-chevron-right"></i></a>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row g-3">

                    <div class="col-lg-12">
                        <div class="popular-category-slider owl-carousel">
                            @foreach ($campaign_items as $compaign_item)
                                <div class="slider-item">
                                    <div class="product-card">
                                        <div class="product-thumb">
                                            @if (!$compaign_item->item->is_stock())
                                                <div
                                                    class="product-badge bg-secondary border-default text-body
                                        ">
                                                    {{ __('out of stock') }}</div>
                                            @endif

                                            @if ($compaign_item->item->previous_price && $compaign_item->item->previous_price != 0)
                                                <div class="product-badge product-badge2 bg-info">
                                                    -{{ PriceHelper::DiscountPercentage($compaign_item->item) }}</div>
                                            @endif
                                            <img class="lazy"
                                                data-src="{{ url('/core/public/storage/images/' . $compaign_item->item->thumbnail) }}"
                                                alt="Product">
                                            <div class="product-button-group"><a class="product-button wishlist_store"
                                                    href="{{ route('user.wishlist.store', $compaign_item->item->id) }}"
                                                    title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                                <a data-target="{{ route('front.compare.product', $compaign_item->item->id) }}"
                                                    class="product-button product_compare" href="javascript:;"
                                                    title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>
                                                @if ($compaign_item->item->is_stock())
                                                    <a class="product-button add_to_single_cart"
                                                        data-target="{{ $compaign_item->item->id }}" href="javascript:;"
                                                        title="{{ __('To Cart') }}"><i class="icon-shopping-cart"></i>
                                                    </a>
                                                @else
                                                    <a class="product-button"
                                                        href="{{ route('front.product', $compaign_item->item->slug) }}"
                                                        title="{{ __('Details') }}"><i class="icon-arrow-right"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="product-card-body">

                                            <div class="product-category"><a
                                                    href="{{ route('front.catalog') . '?category=' . $compaign_item->item->category->slug }}">{{ $compaign_item->item->category->name }}</a>
                                            </div>
                                            <h3 class="product-title"><a
                                                    href="{{ route('front.product', $compaign_item->item->slug) }}">
                                                    {{ Str::limit($compaign_item->item->name, 35) }}
                                                </a></h3>
                                            <div class="rating-stars">
                                                {!! Helper::renderStarRating($compaign_item->item->reviews->avg('rating')) !!}
                                            </div>
                                            <h4 class="product-price">
                                                @if ($compaign_item->item->previous_price != 0)
                                                    <del>{{ PriceHelper::setPreviousPrice($compaign_item->item->previous_price) }}</del>
                                                @endif

                                                {{ PriceHelper::grandCurrencyPrice($compaign_item->item) }}
                                            </h4>

                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>
            </div>
        </div>
    @endif


    @if ($setting->is_three_c_b_first == 1)
        <div class="bannner-section mt-60">
            <div class="container ">
                <div class="row gx-3">
                    <div class="col-md-4">
                        <a href="{{ $banner_first['firsturl1'] }}" class="genius-banner">
                            <img src="{{ url('/core/public/storage/images/' . $banner_first['img1']) }}" alt="">
                            <div class="inner-content">
                                @if (isset($banner_first['subtitle1']))
                                    <p>{{ $banner_first['subtitle1'] }}</p>
                                @endif
                                @if (isset($banner_first['title1']))
                                    <h4>{{ $banner_first['title1'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ $banner_first['firsturl2'] }}" class="genius-banner">
                            <img src="{{ url('/core/public/storage/images/' . $banner_first['img2']) }}" alt="">
                            <div class="inner-content">
                                @if (isset($banner_first['subtitle2']))
                                    <p>{{ $banner_first['subtitle2'] }}</p>
                                @endif
                                @if (isset($banner_first['title2']))
                                    <h4>{{ $banner_first['title2'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ $banner_first['firsturl3'] }}" class="genius-banner">
                            <img src="{{ url('/core/public/storage/images/' . $banner_first['img3']) }}" alt="">
                            <div class="inner-content">
                                @if (isset($banner_first['subtitle3']))
                                    <p>{{ $banner_first['subtitle3'] }} </p>
                                @endif
                                @if (isset($banner_first['title3']))
                                    <h4>{{ $banner_first['title3'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif


    @if ($setting->is_popular_category == 1)
        <section class="popular-categories-section mt-50 mb-50">
            <div class="container">
                <div class="section-title">
                    <h2 class="h3">{{ __('Popular Categories') }}</h2>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="popular-category-slider owl-carousel">
                            @foreach ($popular_categories as $popular_categorie)
                                <div class="slider-item">
                                    <a href="{{ route('front.catalog') . '?category=' . $popular_categorie->slug }}" class="popular-category-circular">
                                        <div class="img-wrapper">
                                            <img src="{{ url('/core/public/storage/images/' . $popular_categorie->photo) }}" alt="{{ $popular_categorie->name }}">
                                        </div>
                                        <h4>{{ $popular_categorie->name }}</h4>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @else
        <section class="newproduct-section popular-category-sec mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2 class="h3">{{ $popular_category_title }}</h2>
                            <div class="links">
                                @foreach ($popular_categories as $key => $popular_categorie)
                                    <a class="category_get {{ $loop->first ? 'active' : '' }}"
                                        data-target="popular_category_view"
                                        data-href="{{ route('front.popular.category', [$popular_categorie->slug, 'popular_category', 'slider']) }}"
                                        href="javascript:;"
                                        class="{{ $loop->first ? 'active' : '' }}">{{ $popular_categorie->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="popular_category_view d-none">
                    <img src="{{ url('/core/public/storage/images/ajax_loader.gif') }}" alt="">
                </div>

                <div class="row" id="popular_category_view">
                    <div class="col-lg-12">
                        <div class="popular-category-slider  owl-carousel">
                            @foreach ($popular_category_items as $popular_category_item)
                                <div class="slider-item">
                                    <div class="product-card">
                                        <div class="product-thumb">

                                            @if (!$popular_category_item->is_stock())
                                                <div
                                                    class="product-badge bg-secondary border-default text-body
                                            ">
                                                    {{ __('out of stock') }}</div>
                                            @endif
                                            @if ($popular_category_item->previous_price && $popular_category_item->previous_price != 0)
                                                <div class="product-badge product-badge2 bg-info">
                                                    -{{ PriceHelper::DiscountPercentage($popular_category_item) }}</div>
                                            @endif
                                            <img class="lazy"
                                                data-src="{{ url('/core/public/storage/images/' . $popular_category_item->thumbnail) }}"
                                                alt="Product">
                                            <div class="product-button-group">
                                                <a class="product-button wishlist_store"
                                                    href="{{ route('user.wishlist.store', $popular_category_item->id) }}"
                                                    title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                                <a data-target="{{ route('front.compare.product', $popular_category_item->id) }}"
                                                    class="product-button product_compare" href="javascript:;"
                                                    title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>
                                                @include('includes.item_footer', [
                                                    'sitem' => $popular_category_item,
                                                ])
                                            </div>
                                        </div>
                                        <div class="product-card-body">
                                            <div class="product-category"><a
                                                    href="{{ route('front.catalog') . '?category=' . $popular_category_item->category->slug }}">{{ $popular_category_item->category->name }}</a>
                                            </div>
                                            <h3 class="product-title"><a
                                                    href="{{ route('front.product', $popular_category_item->slug) }}">
                                                    {{ Str::limit($popular_category_item->name, 35) }}
                                                </a></h3>
                                            <div class="rating-stars">
                                                {!! \Helper::renderStarRating($popular_category_item->reviews->avg('rating')) !!}
                                            </div>
                                            <h4 class="product-price">
                                                @if ($popular_category_item->previous_price != 0)
                                                    <del>{{ PriceHelper::setPreviousPrice($popular_category_item->previous_price) }}</del>
                                                @endif
                                                {{ PriceHelper::grandCurrencyPrice($popular_category_item) }}
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
    @endif

    {{-- Best Buys Section --}}
    <section class="best-buys-section mt-50 mb-50">
        <div class="container text-center">
            <h2 class="h3 mb-40 text-center">{{ __('Best Buys') }}</h2>
            <div class="row">
                <div class="col-lg-12">
                    <div class="popular-category-slider owl-carousel">
                        @foreach ($products->where('is_type', 'best')->orderBy('id', 'DESC')->take(10)->get() as $item)
                            <div class="slider-item">
                                <div class="product-card">
                                    <div class="product-thumb">
                                        @if (!$item->is_stock())
                                            <div class="product-badge bg-secondary border-default text-body">{{ __('out of stock') }}</div>
                                        @endif
                                        @if ($item->previous_price && $item->previous_price != 0)
                                            <div class="product-badge product-badge2 bg-info">-{{ PriceHelper::DiscountPercentage($item) }}</div>
                                        @endif
                                        <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $item->thumbnail) }}" alt="Product">
                                        <div class="product-button-group">
                                            <a class="product-button wishlist_store" href="{{ route('user.wishlist.store', $item->id) }}" title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                            <a data-target="{{ route('front.compare.product', $item->id) }}" class="product-button product_compare" href="javascript:;" title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>
                                            @include('includes.item_footer', ['sitem' => $item])
                                        </div>
                                    </div>
                                    <div class="product-card-body">
                                        <div class="product-category">
                                            <a href="{{ route('front.catalog') . '?category=' . $item->category->slug }}">{{ $item->category->name }}</a>
                                        </div>
                                        <h3 class="product-title">
                                            <a href="{{ route('front.product', $item->slug) }}">{{ Str::limit($item->name, 35) }}</a>
                                        </h3>
                                        <div class="rating-stars">
                                            {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                                        </div>
                                        <h4 class="product-price">
                                            @if ($item->previous_price != 0)
                                                <del>{{ PriceHelper::setPreviousPrice($item->previous_price) }}</del>
                                            @endif
                                            {{ PriceHelper::grandCurrencyPrice($item) }}
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Top Collections Section --}}
    @if ($setting->is_three_c_b_second == 1)
    <section class="top-collections-section mt-50 mb-50">
        <div class="container">
            <h2 class="h3 mb-40 text-center">{{ __('Top Collections') }}</h2>
            <div class="row gx-3">
                <div class="col-md-4">
                    <div class="collection-banner">
                        <img src="{{ url('/core/public/storage/images/' . $banner_secend['img1']) }}" alt="">
                        <div class="collection-content">
                            <h3>{{ $banner_secend['title1'] ?? 'Collection One' }}</h3>
                            <p>{{ $banner_secend['subtitle1'] ?? 'Premium Styles' }}</p>
                            <a href="{{ $banner_secend['url1'] }}" class="btn btn-primary btn-sm px-4">{{ __('EXPLORE COLLECTION') }}</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="collection-banner">
                        <img src="{{ url('/core/public/storage/images/' . $banner_secend['img2']) }}" alt="">
                        <div class="collection-content">
                            <h3>{{ $banner_secend['title2'] ?? 'Collection Two' }}</h3>
                            <p>{{ $banner_secend['subtitle2'] ?? 'Timeless Pieces' }}</p>
                            <a href="{{ $banner_secend['url2'] }}" class="btn btn-primary btn-sm px-4">{{ __('EXPLORE COLLECTION') }}</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="collection-banner">
                        <img src="{{ url('/core/public/storage/images/' . $banner_secend['img3']) }}" alt="">
                        <div class="collection-content">
                            <h3>{{ $banner_secend['title3'] ?? 'Collection Three' }}</h3>
                            <p>{{ $banner_secend['subtitle3'] ?? 'Royal Elegance' }}</p>
                            <a href="{{ $banner_secend['url3'] }}" class="btn btn-primary btn-sm px-4">{{ __('EXPLORE COLLECTION') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Feature Grid Section --}}
    <section class="feature-grid-section mt-50 mb-50 bg-light py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="feature-grid">
                        <div class="grid-item large-vertical" style="height: 500px;">
                            <img src="{{ url('/core/public/storage/images/' . $banner_third['img1']) }}" alt="">
                        </div>
                        <div class="grid-item large-horizontal" style="height: 240px;">
                            <img src="{{ url('/core/public/storage/images/' . $banner_third['img2']) }}" alt="">
                        </div>
                        <div class="grid-item small-vertical" style="height: 240px;">
                            <img src="{{ url('/core/public/storage/images/' . $banner_secend['img1']) }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="feature-text text-center text-lg-start pl-lg-4">
                        <h2 class="h1 mb-4">{{ __('Instant Saree') }}</h2>
                        <p class="mb-4">{{ __('Experience the grace of a saree in seconds. Our pre-draped collection offers comfort without compromising on traditional elegance.') }}</p>
                        <a href="{{ route('front.catalog') }}" class="btn btn-lg btn-dark px-5" style="border-radius: 30px;">{{ __('PRE-DRAPE NOW') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($setting->is_three_c_b_second == 1)
        <div class="bannner-section mt-60">
            <div class="container ">
                <div class="row gx-3">
                    <div class="col-md-4">
                        <a href="{{ $banner_secend['url1'] }}" class="genius-banner">
                            <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $banner_secend['img1']) }}"
                                alt="">
                            <div class="inner-content">
                                @if (isset($banner_secend['subtitle1']))
                                    <p>{{ $banner_secend['subtitle1'] }}</p>
                                @endif

                                @if (isset($banner_secend['title1']))
                                    <h4>{{ $banner_secend['title1'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ $banner_secend['url2'] }}" class="genius-banner">
                            <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $banner_secend['img2']) }}"
                                alt="">
                            <div class="inner-content">
                                @if (isset($banner_secend['subtitle2']))
                                    <p>{{ $banner_secend['subtitle2'] }}</p>
                                @endif

                                @if (isset($banner_secend['title2']))
                                    <h4> {{ $banner_secend['title2'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ $banner_secend['url3'] }}" class="genius-banner">
                            <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $banner_secend['img3']) }}"
                                alt="">
                            <div class="inner-content">
                                @if (isset($banner_secend['subtitle3']))
                                    <p>{{ $banner_secend['subtitle3'] }} </p>
                                @endif

                                @if (isset($banner_secend['title3']))
                                    <h4>{{ $banner_secend['title3'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($setting->is_highlighted == 1)
        <section class="selected-product-section speacial-product-sec mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <div class="links">
                                <a data-href="{{ route('front.get.product', 'feature') }}" data-target="type_product_view"
                                    href="javascript:;" class="product_get active">{{ __('Featured') }}</a>
                                <a data-href="{{ route('front.get.product', 'best') }}" data-target="type_product_view"
                                    class="product_get" href="javascript:;">{{ __('Best Seller') }}</a>
                                <a data-href="{{ route('front.get.product', 'top') }}" data-target="type_product_view"
                                    class="product_get" href="javascript:;">{{ __('Top Rated') }}</a>
                                <a data-href="{{ route('front.get.product', 'new') }}" data-target="type_product_view"
                                    class="product_get" href="javascript:;">{{ __('New Product') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="type_product_view d-none">
                        <img src="{{ url('/core/public/storage/images/ajax_loader.gif') }}" alt="">
                    </div>
                    <div class="col-lg-12" id="type_product_view">

                        <div class="features-slider  owl-carousel">
                            @foreach ($products->orderBy('id', 'DESC')->get() as $item)
                                @if ($item->is_type == 'feature')
                                    <div class="slider-item">
                                        <div class="product-card ">
                                            <div class="product-thumb">
                                                @if (!$item->is_stock())
                                                    <div
                                                        class="product-badge bg-secondary border-default text-body
                                                    ">
                                                        {{ __('out of stock') }}</div>
                                                @endif
                                                @if ($item->previous_price && $item->previous_price != 0)
                                                    <div class="product-badge product-badge2 bg-info">
                                                        -{{ PriceHelper::DiscountPercentage($item) }}</div>
                                                @endif
                                                <img class="lazy"
                                                    data-src="{{ url('/core/public/storage/images/' . $item->thumbnail) }}"
                                                    alt="Product">
                                                <div class="product-button-group"><a class="product-button wishlist_store"
                                                        href="{{ route('user.wishlist.store', $item->id) }}"
                                                        title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                                    <a data-target="{{ route('front.compare.product', $item->id) }}"
                                                        class="product-button product_compare" href="javascript:;"
                                                        title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>
                                                    @include('includes.item_footer', ['sitem' => $item])
                                                </div>
                                            </div>
                                            <div class="product-card-inner">
                                                <div class="product-card-body">
                                                    <div class="product-category"><a
                                                            href="{{ route('front.catalog') . '?category=' . $item->category->slug }}">{{ $item->category->name }}</a>
                                                    </div>
                                                    <h3 class="product-title"><a
                                                            href="{{ route('front.product', $item->slug) }}">
                                                            {{ Str::limit($item->name, 35) }}
                                                        </a></h3>
                                                    <div class="rating-stars">
                                                        {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                                                    </div>
                                                    <h4 class="product-price">
                                                        @if ($item->previous_price != 0)
                                                            <del>{{ PriceHelper::setPreviousPrice($item->previous_price) }}</del>
                                                        @endif
                                                        {{ PriceHelper::grandCurrencyPrice($item) }}
                                                    </h4>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>
        </section>
    @endif

    @if ($extra_settings->is_t1_falsh == 1)
        <div class="flash-sell-new-section mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 ">
                        <div class="section-title">
                            <h2 class="h3">{{ __('Flash Deal') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="main-content">
                            <div class="flash-deal-slider owl-carousel">
                                @foreach ($products->orderBy('id', 'DESC')->get() as $item)
                                    @if ($item->is_type == 'flash_deal' && $item->date != null)
                                        <div class="slider-item">
                                            <div class="product-card ">
                                                <div class="product-thumb">
                                                    @if (!$item->is_stock())
                                                        <div
                                                            class="product-badge bg-secondary border-default text-body
                                            ">
                                                            {{ __('out of stock') }}</div>
                                                    @endif
                                                    @if ($item->previous_price && $item->previous_price != 0)
                                                        <div class="product-badge product-badge2 bg-info">
                                                            -{{ PriceHelper::DiscountPercentage($item) }}</div>
                                                    @endif
                                                    <img class="lazy"
                                                        data-src="{{ url('/core/public/storage/images/' . $item->thumbnail) }}"
                                                        alt="Product">
                                                    <div class="product-button-group"><a
                                                            class="product-button wishlist_store"
                                                            href="{{ route('user.wishlist.store', $item->id) }}"
                                                            title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                                        <a data-target="{{ route('front.compare.product', $item->id) }}"
                                                            class="product-button product_compare" href="javascript:;"
                                                            title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>
                                                        @include('includes.item_footer', [
                                                            'sitem' => $item,
                                                        ])
                                                    </div>
                                                </div>
                                                <div class="product-card-inner">
                                                    <div class="product-card-body">

                                                        <div class="product-category"><a
                                                                href="{{ route('front.catalog') . '?category=' . $item->category->slug }}">{{ $item->category->name }}</a>
                                                        </div>
                                                        <h3 class="product-title"><a
                                                                href="{{ route('front.product', $item->slug) }}">
                                                                {{ Str::limit($item->name, 50) }}
                                                            </a></h3>
                                                        <div class="rating-stars">
                                                            {!! Helper::renderStarRating($item->reviews->avg('rating')) !!}
                                                        </div>
                                                        <h4 class="product-price">
                                                            @if ($item->previous_price != 0)
                                                                <del>{{ PriceHelper::setPreviousPrice($item->previous_price) }}</del>
                                                            @endif

                                                            {{ PriceHelper::grandCurrencyPrice($item) }}
                                                        </h4>
                                                        @if (date('d-m-y') != \Carbon\Carbon::parse($item->date)->format('d-m-y'))
                                                            <div class="countdown countdown-alt mb-3"
                                                                data-date-time="{{ $item->date }}">
                                                            </div>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($setting->is_two_column_category == 1)
        <div class="flash-sell-area mt-50">
            <div class="container">
                <div class="row gx-3 justify-content-center">
                    @foreach ($two_column_categoriess as $two_column_key => $two_column_category)
                        <div class="col-xl-4 col-lg-6">
                            <div class="section-title">
                                <h2 class="h3">{{ $two_column_category['name']->name }}</h2>
                            </div>
                            <div class="main-content">
                                <div class="newproduct-slider owl-carousel">
                                    @foreach ($two_column_categoriess[$two_column_key]['items']->chunk(4) as $two_column_category_itemt)
                                        <div class="slider-item">
                                            @foreach ($two_column_category_itemt as $two_column_category_item)
                                                <div class="product-card p-col">
                                                    <a class="product-thumb"
                                                        href="{{ route('front.product', $two_column_category_item->slug) }}">
                                                        @if (!$two_column_category_item->is_stock())
                                                            <div
                                                                class="product-badge bg-secondary border-default text-body
                                                    ">
                                                                {{ __('out of stock') }}</div>
                                                        @endif

                                                        <img class="lazy"
                                                            data-src="{{ url('/core/public/storage/images/' . $two_column_category_item->thumbnail) }}"
                                                            alt="Product">
                                                    </a>
                                                    <div class="product-card-body">
                                                        <h3 class="product-title"><a
                                                                href="{{ route('front.product', $two_column_category_item->slug) }}">
                                                                {{ Str::limit($two_column_category_item->name, 40) }}
                                                            </a></h3>
                                                        <div class="rating-stars">
                                                            {!! Helper::renderStarRating($two_column_category_item->reviews->avg('rating')) !!}
                                                        </div>
                                                        <h4 class="product-price">
                                                            @if ($two_column_category_item->previous_price != 0)
                                                                <del>{{ PriceHelper::setPreviousPrice($two_column_category_item->previous_price) }}</del>
                                                            @endif
                                                            {{ PriceHelper::grandCurrencyPrice($two_column_category_item) }}
                                                        </h4>
                                                    </div>
                                                </div>
                                            @endforeach

                                        </div>
                                    @endforeach
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    @endif

    @if ($setting->is_two_c_b == 1)
        <div class="bannner-section mt-50">
            <div class="container ">
                <div class="row gx-3">
                    <div class="col-md-6">
                        <a href="{{ $banner_third['url1'] }}" class="genius-banner">
                            <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $banner_third['img1']) }}"
                                alt="">
                            <div class="inner-content">
                                @if (isset($banner_third['subtitle1']))
                                    <p>{{ $banner_third['subtitle1'] }}</p>
                                @endif
                                @if (isset($banner_third['title1']))
                                    <h4>{{ $banner_third['title1'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ $banner_third['url2'] }}" class="genius-banner">
                            <img class="lazy" data-src="{{ url('/core/public/storage/images/' . $banner_third['img2']) }}"
                                alt="">
                            <div class="inner-content">
                                @if (isset($banner_third['subtitle2']))
                                    <p>{{ $banner_third['subtitle2'] }} </p>
                                @endif
                                @if (isset($banner_third['title2']))
                                    <h4>{{ $banner_third['title2'] }}</h4>
                                @endif
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($setting->is_featured_category == 1)
        <section class="selected-product-section featured_cat_sec sps-two mt-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2 class="h3">{{ $feature_category_title }}</h2>
                            <div class="links">
                                @foreach ($feature_categories as $key => $feature_category)
                                    <a class="category_get {{ $loop->first ? 'active' : '' }}"
                                        data-target="feature_category_view"
                                        data-href="{{ route('front.popular.category', [$feature_category->slug, 'feature_category', 'normal']) }}"
                                        href="javascript:;"
                                        class="{{ $loop->first ? 'active' : '' }}">{{ $feature_category->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="feature_category_view d-none">
                    <img src="{{ url('/core/public/storage/images/ajax_loader.gif') }}" alt="">
                </div>
                <div class="row g-3" id="feature_category_view">
                    @foreach ($feature_category_items as $feature_category_item)
                        <div class="col-gd">
                            <div class="product-card">
                                <div class="product-thumb">

                                    @if (!$feature_category_item->is_stock())
                                        <div
                                            class="product-badge bg-secondary border-default text-body
                                    ">
                                            {{ __('out of stock') }}</div>
                                    @endif
                                    @if ($feature_category_item->previous_price && $feature_category_item->previous_price != 0)
                                        <div class="product-badge product-badge2 bg-info">
                                            -{{ PriceHelper::DiscountPercentage($feature_category_item) }}</div>
                                    @endif
                                    <img class="lazy"
                                        data-src="{{ url('/core/public/storage/images/' . $feature_category_item->thumbnail) }}"
                                        alt="Product">
                                    <div class="product-button-group"><a class="product-button wishlist_store"
                                            href="{{ route('user.wishlist.store', $feature_category_item->id) }}"
                                            title="{{ __('Wishlist') }}"><i class="icon-heart"></i></a>
                                        <a data-target="{{ route('front.compare.product', $feature_category_item->id) }}"
                                            class="product-button product_compare" href="javascript:;"
                                            title="{{ __('Compare') }}"><i class="icon-repeat"></i></a>

                                        @include('includes.item_footer', [
                                            'sitem' => $feature_category_item,
                                        ])

                                    </div>
                                </div>
                                <div class="product-card-body">
                                    <div class="product-category"><a
                                            href="{{ route('front.catalog') . '?category=' . $feature_category_item->category->slug }}">{{ $feature_category_item->category->name }}</a>
                                    </div>
                                    <h3 class="product-title"><a
                                            href="{{ route('front.product', $feature_category_item->slug) }}">
                                            {{ Str::limit($feature_category_item->name, 35) }}
                                        </a></h3>
                                    <div class="rating-stars">
                                        {!! Helper::renderStarRating($feature_category_item->reviews->avg('rating')) !!}
                                    </div>
                                    <h4 class="product-price">
                                        @if ($feature_category_item->previous_price != 0)
                                            <del>{{ PriceHelper::setPreviousPrice($feature_category_item->previous_price) }}</del>
                                        @endif
                                        {{ PriceHelper::grandCurrencyPrice($feature_category_item) }}
                                    </h4>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
    @endif

    @if ($setting->is_blogs == 1)
        <div class="blog-section-h page_section mt-50 mb-30">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title">
                            <h2 class="h3">{{ __('Our Blog') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="home-blog-slider owl-carousel">
                            @foreach ($posts as $post)
                                <div class="slider-item">
                                    <a href="{{ route('front.blog.details', $post->slug) }}" class="blog-post">
                                        <div class="post-thumb">
                                            <img class="lazy"
                                                data-src="{{ url('/core/public/storage/images/' . json_decode($post->photo, true)[array_key_first(json_decode($post->photo, true))]) }}"
                                                alt="Blog Post">
                                        </div>
                                        <div class="post-body">

                                            <h3 class="post-title"> {{ Str::limit($post->title, 55) }}
                                            </h3>
                                            <ul class="post-meta">

                                                <li><i class="icon-user"></i>{{ __('Admin') }}</li>
                                                <li><i
                                                        class="icon-clock"></i>{{ date('jS F, Y', strtotime($post->created_at)) }}
                                                </li>
                                            </ul>
                                            <p>{{ Str::limit(strip_tags($post->details), 120) }}
                                            </p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($setting->is_popular_brand == 1)
        <section class="brand-section mt-30 mb-60">
            <div class="container ">
                <div class="row">
                    <div class="col-lg-12 ">
                        <div class="section-title">
                            <h2 class="h3">{{ __('Popular Brands') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="brand-slider owl-carousel">
                            @foreach ($brands as $brand)
                                <div class="slider-item">
                                    <a class="text-center"
                                        href="{{ route('front.catalog') . '?brand=' . $brand->slug }}">
                                        <img class="d-block hi-50 lazy"
                                            data-src="{{ url('/core/public/storage/images/' . $brand->photo) }}"
                                            alt="{{ $brand->name }}" title="{{ $brand->name }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

@endsection
