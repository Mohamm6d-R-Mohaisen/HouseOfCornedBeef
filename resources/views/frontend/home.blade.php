@extends('frontend.layout')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />

@endsection
@section('content')
    <main>
        <!-- slider-area start -->
        <section class="at-slider-area at-slider-space">
            <div class="at-slider-wrapper p-relative mt-30">
                <div class="swiper-container at-slider-active">
                    <div class="swiper-wrapper">
                        @foreach ($sliders as $slider)
                            <div class="swiper-slide">
                                <div class="at-slider-item at-slider-overlay">
                                    <div class="at-slider-bg" data-background="{{ asset($slider->image) }}" style="height: 800px;object-fit: cover;object-position: center;">
                                    </div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-xl-6 offset-xl-6 col-lg-7 offset-lg-5">
                                                <div class="at-slider-content z-index-2">
                                                    <div class="at-slider-title-box mb-0">
                                                        <h1 class="at-slider-title">{{$slider->title}}<br>
                                                            <span>{{ $slider->subtitle }}</span>
                                                        </h1>
                                                    </div>
                                                    <div class="at-slider-dsc mb-40 d-md-flex justify-content-center">
                                                        <p>{{$slider->description}}</p>
                                                    </div>
                                                    @if ($slider->button_text && $slider->button_link)
                                                        <div class="at-slider-action text-center">
                                                            <a href="{{ $slider->button_link }}" class="at-slider-btn">
                                                                <span>{{ $slider->button_text }}</span>
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="at-pagination d-none d-sm-block"></div>
            </div>
        </section>
        <!-- slider-area end -->

        <!-- about-area start -->
        <section class="at-about-area at-space">
            <div class="container">
                <div class="at-about-wrapper">
                    <div class="row align-items-center">
                        <div class="col-xl-3 col-lg-3 col-md-6 order-0 order-lg-0">
                            <div class="at-about-thumb text-center text-lg-start wow at-anim-top">
                                <img src="{{ asset($about->main_image) }}" alt="">
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 order-2 order-lg-1">
                            <div class="at-about-title-box text-center mb-10">
                                <div class="at-section-title-shape text-center">
                                    <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}" alt="">
                                </div>
                                <h3 class="at-section-title mb-20">{{ $about->title }}</h3>

                                <div class="at-about-content mb-30">
                                    <div class="row justify-content-center text-center">
                                        <div class="col-xl-12">
                                            <div class="at-about-tab-button">
                                                <nav>
                                                    <div class="nav nav-tab" id="nav-tab" role="tablist">
                                                        @foreach ($about->tabs as $index => $tab)
                                                            <button
                                                                class="nav-link @if ($index == 0) active @endif"
                                                                id="tab-{{ $index }}-tab" data-bs-toggle="tab"
                                                                data-bs-target="#tab-{{ $index }}" type="button">
                                                                {{ $tab->tab_title }}
                                                            </button>
                                                        @endforeach
                                                    </div>
                                                </nav>
                                            </div>

                                            <div class="tab-content mb-20" id="nav-tabContent">
                                                @foreach ($about->tabs as $index => $tab)
                                                    <div class="tab-pane fade @if ($index == 0) show active @endif"
                                                        id="tab-{{ $index }}" role="tabpanel">
                                                        <div class="at-about-item">
                                                            <div class="at-about-text">
                                                                <p>{!! nl2br(e($tab->tab_content)) !!}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($about->button_text && $about->button_link)
                                    <div class="at-about-action">
                                        <a href="{{ route('about_us') }}"
                                            class="at-btn-primary">{{ $about->button_text }}</a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 order-1 order-lg-2 d-none d-md-block">
                            <div class="at-about-thumb-box p-relative text-end">
                                <div class="at-about-img-1">
                                    <img src="{{ asset($about->side_image_1) }}" alt="">
                                </div>
                                <div class="at-about-img-2 d-none d-xxl-block">
                                    <img src="{{ asset($about->side_image_2) }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-area end -->

        <!-- categories-area start -->
        @if ($sections['category_section']?->is_active)
            <section class="at-categorie-area at-space p-relative" style="padding-top: 0;">
                <div class="container">
                    <div class="at-categorie-wrapper">
                        <div class="row">
                            <div class="col-xxl-7 col-xl-6 order-1 order-xl-0">
                                <span class="at-categorie-subtitle mb-75" style="font-size: 27px;">{{ $sections['category_section']?->title }}</span>
                                <div class="at-categorie-content">
                                    @foreach ($categories as $category)
                                        <div class="at-categorie-item at-hover-reveal-item p-relative">
                                            <a href="#">
                                                <span class="at-categorie-text mb-10">{{ $category->subtitle }}</span>
                                                <h3 class="at-categorie-title">{{ $category->title }}</h3>
                                            </a>
                                            <div class="at-hover-reveal-bg"
                                                data-background="{{ asset($category->image) }} "></div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="at-categorie-thumb wow at-anim-right" data-wow-duration="1.5s" data-wow-delay="0.1s">
                            <img data-speed="0.85" src="{{ asset($sections['category_section']?->image) }}"
                                style="height: 685px;width: 685px;object-fit: cover;object-position: center;" alt="">
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- categories-area end -->

        <!-- testimonial-area start -->
        @if ($sections['testimonial_section']?->is_active)
            <section class="at-testimonial-area at-space green-bg">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-6">
                            <div class="at-testimonial-title-box mb-75 text-center">
                                <div class="at-section-title-shapes text-center">
                                    <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}"
                                        alt="">
                                </div>
                                <h3 class="at-section-title at-title-animation mb-30">Users feedback</h3>
                            </div>
                        </div>
                    </div>
                    <div class="at-testimonial-wrapp p-relative">
                        <div class="at-testimonial-qoute-box">
                            <div class="at-testimonial-qoute-1 d-none d-sm-block">
                                <span>
                                    <svg width="178" height="336" viewBox="0 0 178 336" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1" clip-path="url(#clip0_550_522)">
                                            <path
                                                d="M155 4H25C13.972 4 5 12.972 5 24V314C5 325.028 13.972 334 25 334H65C79.185 334 84.635 322.822 84.982 314.815C84.982 314.815 175 24.502 175 24C175 12.972 166.028 4 155 4ZM75.225 312.518C75.076 312.998 75 313.497 75 314C75 314.025 74.921 316.728 73.653 319.264C72.037 322.495 69.288 324 65 324H25C19.486 324 15 319.514 15 314V24C15 18.486 19.486 14 25 14H155C160.284 14 164.624 18.12 164.977 23.316L75.225 312.518ZM355 4H225C213.972 4 205 12.972 205 24V314C205 325.028 213.972 334 225 334H265C279.185 334 284.635 322.822 284.982 314.815C284.982 314.815 375 24.502 375 24C375 12.972 366.029 4 355 4ZM275.225 312.518C275.077 312.998 275 313.497 275 314C275 314.025 274.921 316.728 273.653 319.264C272.037 322.495 269.288 324 265 324H225C219.486 324 215 319.514 215 314V24C215 18.486 219.486 14 225 14H355C360.284 14 364.624 18.12 364.977 23.316L275.225 312.518Z"
                                                fill="#B58C67" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_550_522">
                                                <rect width="178" height="336" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                            </div>
                            <div class="at-testimonial-qoute-2 d-none d-sm-block">
                                <span>
                                    <svg width="178" height="336" viewBox="0 0 178 336" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g opacity="0.1" clip-path="url(#clip0_550_524)">
                                            <path
                                                d="M23 332L153 332C164.028 332 173 323.028 173 312L173 22C173 10.972 164.028 2 153 2L113 1.99999C98.815 1.99999 93.365 13.178 93.018 21.185C93.018 21.185 3 311.498 3 312C3 323.028 11.972 332 23 332ZM102.775 23.482C102.924 23.002 103 22.503 103 22C103 21.975 103.079 19.272 104.347 16.736C105.963 13.505 108.712 12 113 12L153 12C158.514 12 163 16.486 163 22L163 312C163 317.514 158.514 322 153 322L23 322C17.716 322 13.376 317.88 13.023 312.684L102.775 23.482ZM-177 332L-47 332C-35.972 332 -27 323.028 -27 312L-27 22C-27 10.972 -35.972 1.99998 -47 1.99998L-87 1.99998C-101.185 1.99998 -106.635 13.178 -106.982 21.185C-106.982 21.185 -197 311.498 -197 312C-197 323.028 -188.029 332 -177 332ZM-97.225 23.482C-97.077 23.002 -97 22.503 -97 22C-97 21.975 -96.921 19.272 -95.653 16.736C-94.037 13.505 -91.288 12 -87 12L-47 12C-41.486 12 -37 16.486 -37 22L-37 312C-37 317.514 -41.486 322 -47 322L-177 322C-182.284 322 -186.624 317.88 -186.977 312.684L-97.225 23.482Z"
                                                fill="#B58C67" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_550_524">
                                                <rect width="178" height="336" fill="white"
                                                    transform="translate(178 336) rotate(-180)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="swiper-container fix at-testimonial-active">
                            <div class="swiper-wrapper">
                                @foreach ($testimonials as $testimonial)
                                    <div class="swiper-slide">
                                        <div class="at-testimonial-item text-center">
                                            <div class="row justify-content-center">
                                                <div class="col-xl-7 col-lg-8 col-md-9">
                                                    
                                                    <div class="at-testimonial-dsc mb-40">
                                                        <p>{{ $testimonial->message }}</p>
                                                    </div>
                                                    <div
                                                        class="at-testimonial-authore d-flex align-items-center justify-content-center">
                                                       
                                                        <div class="at-testimonial-author-content text-start">
                                                            <h3 class="at-testimonial-author-title">
                                                                {{ $testimonial->name }}</h3>
                                                            <span>{{ $testimonial->position }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="at-testimonial-control d-block text-center">
                                <div class="at-testimonial-number mt-60"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- testimonial-area end -->

        @if ($sections['text_slider_section']?->is_active)
            <section class="at-text-slider-area fix p-relative">
    <div class="at-text-box">
        {{-- السطر الأول --}}
        <div class="at-text-slider-inner pt-50 pb-35">
            <div class="swiper-container rolling-active" dir="rtl">
                <div class="swiper-wrapper slide-transtion">
                    @foreach($text_sliders->take(7) as $item)
                        <div class="swiper-slide">
                            <div class="at-text-item">
                                <h3 class="at-text-slider-title">
                                    {{ $item->title }}
                                    @if($item->image)
                                        <span class="at-text-slider-shape">
                                            <img src="{{ asset($item->image) }}" alt="" style="height: 60px;width: 120px;object-fit: cover;object-position: center;">
                                        </span>
                                    @endif
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- السطر الثاني --}}
        <div class="at-text-slider-inner pt-50 pb-35">
            <div class="swiper-container rolling-active">
                <div class="swiper-wrapper slide-transtion">
                    @foreach($text_sliders->slice(3)->take(3) as $item)
                        <div class="swiper-slide">
                            <div class="at-text-item">
                                <h3 class="at-text-slider-title">
                                    {{ $item->title }}
                                    @if($item->image)
                                        <span class="at-text-slider-shape">
                                            <img src="{{ asset($item->image) }}" alt="" style="height: 60px;width: 120px;object-fit: cover;object-position: center;">
                                        </span>
                                    @endif
                                </h3>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

        @endif

        <!-- meal-area start -->
        @if ($sections['menu_section']?->is_active)
            <section class="at-menus-inner-area at-space">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        {{-- Left image/branding --}}
                        <div class="col-xl-5 col-lg-5 col-md-8 col-sm-9">
                            <div class="at-menus-left">
                                <div class="at-menus-thumb p-relative" data-tilt="">
                                    <img src="{{ asset($sections['menu_section']->image) }}" alt="">
                                    <div class="at-menus-brand d-none d-sm-block">
                                        <div class="at-circle-logo circle-bg">
                                            <img src="{{ asset('frontend_assets/assets/img/logo/circle-brand.png') }}"
                                                alt="">
                                            <div class="logo-icon">
                                                <img src="{{ url($settings->valueOf('company_logo')) }}"
                                                    style="width: 85px;" alt="">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Tabs & items --}}
                        <div class="col-xl-7 col-lg-7">
                            <div class="at-menus-list-box">
                                {{-- Tab buttons --}}
                                <div class="at-menus-tab-button mb-80">
                                    <nav>
                                        <div class="nav nav-tab" id="nav-tab2" role="tablist">
                                            @foreach ($menus as $idx => $menu)
                                                <button class="nav-link @if ($idx == 0) active @endif"
                                                    style="margin-right: 17px;padding-right: 30px;font-size: 26px;"
                                                    id="nav-{{ $menu->id }}-tab" data-bs-toggle="tab"
                                                    data-bs-target="#nav-{{ $menu->id }}" type="button"
                                                    role="tab" aria-controls="nav-{{ $menu->id }}"
                                                    aria-selected="{{ $idx == 0 ? 'true' : 'false' }}">
                                                    {{ $menu->name }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </nav>
                                </div>

                                {{-- Tab panes --}}
                                <div class="tab-content mb-20" id="nav-tabContent2">
                                    @foreach ($menus as $idx => $menu)
                                        <div class="tab-pane fade @if ($idx == 0) show active @endif"
                                            id="nav-{{ $menu->id }}" role="tabpanel"
                                            aria-labelledby="nav-{{ $menu->id }}-tab" tabindex="0">
                                            @foreach ($menu->items as $item)
                                                <div
                                                    class="at-menus-list d-flex align-items-center @if ($loop->first && $idx == 0) active @endif">
                                                    <div class="at-menus-list-thumb mr-20">
                                                        <a href="#">
                                                            <img src="{{ asset($item->image) }}"
                                                                style="height: 100px;width: 100px;object-fit: cover;object-position: center;"
                                                                alt="{{ $item->title }}">
                                                        </a>
                                                    </div>
                                                    <div class="at-menus-list-content">
                                                        <div
                                                            class="at-menus-title-box d-flex align-items-center justify-content-between">
                                                            <h3 class="menus-title">
                                                                <a href="#">{{ $item->title }}</a>


                                                            </h3>
                                                            <span
                                                                class="at-menus-price">${{ number_format($item->price, 2) }}</span>
                                                        </div>
                                                        <p class="at-menus-dsc">{{ $item->description }}</p>
                                                        <a href="https://www.clover.com/online-ordering/house-of-corned-beef-milwaukee"
                                                            class="at-btn-secondary at-line-hover">Order Pickup</a>
                                                        <span>or</span>
                                                        <a href="https://slicelife.com/restaurants/wi/milwaukee/53218/house-of-corned-beef/menu?utm_campaign=google-order-action-link&rwg_token=ACgRB3eXlJYqsEZDjRVn90NxU_HzENtto1dEj_jaVgYgYphsT0RTEqniVOn9t1_84KQhxGXK8n-5rT_IdXYk6OQOiCwLAZanVA%3D%3D"
                                                            class="at-btn-secondary at-line-hover">Order Delivery</a>

                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                                <div class="text-end">
                                    <a href="{{ route('menu') }}" class="at-btn-secondary at-line-hover">Explore More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- meal-area end -->

        <!-- event-area start -->
        @if ($sections['event_section']?->is_active)
            <section class="at-event-area at-event fix at-space-bottom">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xxl-6 col-xl-7 col-lg-8 col-md-10 col-sm-11">
                            <div class="at-event-title-box z-index-2 mb-80 text-center">
                                <div class="at-section-title-shape text-center">
                                    <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}"
                                        alt="">
                                </div>
                                <h3 class="at-section-title at-title-animation mb-30">
                                    {{ $sections['event_section']?->title }} </h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="at-event-wrapp">
                    <div class="swiper-container at-event-active">
                        <div class="swiper-wrapper">
                            @foreach ($events as $event)
                                <div class="swiper-slide">
                                    <div class="at-event-item">
                                        <div class="at-event-thumb mb-40">
                                            <a href="#">
                                                <img src="{{ asset($event->image) }}" alt="">
                                            </a>
                                        </div>
                                        <div class="at-event-content text-center">
                                            <h3 class="at-event-title mb-25">
                                                <a class="at-line-hover" href="#">{{ $event->title }}</a>
                                            </h3>
                                            <span class="at-event-meta mb-10">{{ $event->date }}</span>
                                            <span class="at-event-meta">Time: <span>{{ $event->time }}</span></span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- event-area end -->

        <!-- contat-area start -->
        <section class="at-contact-area">
            <div class="container">
                <div class="row">

                    <!-- عنوان القسم يظهر أولًا -->
                    <div class="col-12 text-center mb-60">
                        <div class="at-section-title-shape light-bg text-center mx-auto">
                            <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}" alt="Shape">
                        </div>
                        <h3 class="at-section-title at-title-animation">
                            Find us anytime here <br> in this dope place
                        </h3>
                    </div>

                    <!-- الصف الأول: iframe (الخريطة) والصورة جنبًا إلى جنب -->
                    <div class="row align-items-start">

                        <!-- iframe (الخريطة) على اليسار -->
                        <div class="col-md-6 mb-4 mb-md-0">
                            <div class="at-contact-map fix wow at-anim-top" data-wow-duration="1.4s"
                                data-wow-delay="0.1s">
                                <iframe src="{{ $settings->valueOf('map_embed') }}" width="100%" height="450"
                                    style="border:0;" allowfullscreen loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>

                            <!-- معلومات الاتصال تحت iframe -->
                            <div class="mt-4">
                                <p class="mb-40 text-center text-md-start">
                                    <a href="tel:{{ $settings->valueOf('phone') }}">
                                        {{ $settings->valueOf('address') }}, {{ $settings->valueOf('phone') }}
                                    </a>
                                    <br>
                                    <a href="mailto:{{ $settings->valueOf('email') }}">
                                        {{ $settings->valueOf('email') }}
                                    </a>
                                </p>
                            </div>
                        </div>

                        <!-- الصورة على اليمين -->
                        <div class="col-md-6">
                            <div class="at-contact-thumb wow at-anim-top" data-wow-duration="1.5s" data-wow-delay="0.1s">
                                <img src="{{ asset($settings->valueOf('find_us')) }}" alt="Find Us Image">
                            </div>

                            <!-- ساعات العمل تحت الصورة -->
                            <div class="mt-4">
                                <h3 class="at-about-opening-title mb-25 text-white">Opening Hours:</h3>
                                @foreach ($about->openingHours as $day => $hours)
                                    @if (!empty($hours['from']) && !empty($hours['to']))
                                        <p>
                                            {{ $hours->day }}
                                            <span>{{ $hours['from'] }} - {{ $hours['to'] }}</span>
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                    </div>

                    <!-- زر "Contact Us" في المنتصف -->
                    <div class="col-12 mt-5 text-center">
                        <a href="{{ route('contact') }}" class="at-btn-primary">Contact Us</a>
                    </div>

                </div>
            </div>
        </section>
        <!-- contaat-area end -->

        <!-- brand-area start -->
        @if ($sections['client_section']?->is_active)
            <div class="at-brand-area at-space">
                <div class="container">
                    <div class="at-brand-wrapp pt-40 pb-40 mb-25 fix">
                        <div class="swiper-container at-brand-active">
                            <div class="swiper-wrapper slide-transtion">
                                @foreach ($clients as $client)
                                    <div class="swiper-slide">
                                        <div class="at-brand-thumb">
                                            <a href="{{ $client->link ?? '#' }}" target="_blank">
                                                <img src="{{ asset($client->logo) }}" alt="{{ $client->name }}">
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <p class="at-section-note mb-0 text-center">
                        <span class="text-white">{{ $clients->count() }}+</span> happy sponsors with Our Amazing Collection 
                    </p>
                </div>
            </div>
        @endif
        <!-- brand-area end -->

        <!-- instagram-area start -->
        {{-- @if ($sections['instagram_section']?->is_active)
            <section class="at-instagram-area fix at-space-top">
                <div class="container-fluid gx-0">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="at-instagram-wrapp p-relative">
                                <div class="at-instagram-box">
                                    <h3 class="at-instagram-title z-index-2">Instagram</h3>
                                    <span class="at-instagram-circle"></span>
                                </div>
                                <div class="at-instagram-slider">
                                    <div class="swiper-container at-instagram-active">
                                        <div class="swiper-wrapper">
                                            @foreach ($instagrams as $instagram)
                                                <div class="swiper-slide">
                                                    <div class="at-instagram-item">
                                                        <div class="at-instagram-thumb">
                                                            <a href="{{ $instagram->link }}">
                                                                <img src="{{ asset($instagram->image) }}" alt=""
                                                                    style="width:420px; height:380px; object-fit:cover; object-position:center;">
                                                            </a>
                                                        </div>
                                                        <div class="at-instagram-social">
                                                            <a href="{{ $instagram->link }}">
                                                                <i class="fa-brands fa-instagram"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif --}}
        <!-- instagram-area end -->
    </main>
@endsection

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#booking-form').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: $(this).attr('action'),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.message) {
                            toastr.success(response.message);
                        } else {
                            toastr.success('Booking saved successfully!');
                        }
                        $('#booking-form')[0].reset();
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error('An error occurred while processing your booking.');
                        }
                    }
                });
            });
        });
    </script>

    <!-- Add your scripts here -->
    <script>
        // Initialize sliders and other JS functionality
        // document.addEventListener('DOMContentLoaded', function() {
        // Initialize main slider
        // new Swiper('.at-slider-active', {
        //     loop: true,
        //     pagination: {
        //         el: '.at-pagination',
        //         clickable: true,
        //     },
        // });

        // Initialize testimonial slider
        // new Swiper('.at-testimonial-active', {
        //     loop: true,
        //     pagination: {
        //         el: '.at-testimonial-number',
        //         type: 'fraction',
        //     },
        // });

        // Initialize event slider
        // new Swiper('.at-event-active', {
        //     slidesPerView: 3,
        //     spaceBetween: 30,
        //     loop: true,
        //     breakpoints: {
        //         0: {
        //             slidesPerView: 1,
        //         },
        //         768: {
        //             slidesPerView: 2,
        //         },
        //         992: {
        //             slidesPerView: 3,
        //         }
        //     }
        // });

        // Initialize brand slider
        // new Swiper('.at-brand-active', {
        //     slidesPerView: 5,
        //     spaceBetween: 30,
        //     loop: true,
        //     autoplay: {
        //         delay: 2500,
        //         disableOnInteraction: false,
        //     },
        //     breakpoints: {
        //         0: {
        //             slidesPerView: 2,
        //         },
        //         576: {
        //             slidesPerView: 3,
        //         },
        //         768: {
        //             slidesPerView: 4,
        //         },
        //         992: {
        //             slidesPerView: 5,
        //         }
        //     }
        // });

        // Initialize instagram slider
        //     new Swiper('.at-instagram-active', {
        //         slidesPerView: 4,
        //         spaceBetween: 0,
        //         loop: true,
        //         breakpoints: {
        //             0: {
        //                 slidesPerView: 2,
        //             },
        //             768: {
        //                 slidesPerView: 3,
        //             },
        //             992: {
        //                 slidesPerView: 4,
        //             }
        //         }
        //     });
        // });
    </script>
@endsection
