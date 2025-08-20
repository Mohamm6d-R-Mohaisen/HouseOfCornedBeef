@extends('frontend.layout')
@section('css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <style>
        .scroll-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-tab::-webkit-scrollbar {
            display: none;
        }
    </style>
@endsection
@section('content')
    <main>
        <!-- hero-area start -->
        @if ($sections['menu_section']?->is_active)
            <section class="at-breadcrumb-area at-breadcrumb-space p-relative">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-7">
                            <div class="at-breadcrumb text-center position-relative">
                                <div class="at-breadcrumb-shape">
                                    <img src="{{ asset('frontend_assets/assets/img/breadcurmb/breadcrumb-shape.png') }}"
                                        alt="">
                                </div>
                                <h1 class="at-breadcrumb-title text-white z-index-2">{{ $sections['menu_section']->title }}
                                </h1>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
        <!-- hero-area end -->

        <!-- menus-area start -->
        <section class="at-menus-area fix pb-60">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="at-menus-list-box menus-inner">
                            <div class="at-menus-tab-button mb-90 position-relative">
                                <button
                                    class="scroll-btn left-btn position-absolute top-50 translate-middle-y start-0 z-1 btn btn-light shadow-sm"><i
                                        class="fas fa-chevron-left"></i></button>

                                <nav class="mx-5">
                                    <div class="nav nav-tab d-flex flex-nowrap overflow-hidden" id="nav-tab"
                                        role="tablist" style="scroll-behavior: smooth;">
                                        @foreach ($menus as $index => $menu)
                                            <button
                                                class="nav-link @if ($index == 0) active @endif me-2 pl-3"
                                                id="nav-{{ $index }}-tab" data-bs-toggle="tab"
                                                data-bs-target="#nav-{{ $index }}" type="button" role="tab">
                                                {{ $menu->name }}
                                            </button>
                                        @endforeach
                                    </div>
                                </nav>

                                <button
                                    class="scroll-btn right-btn position-absolute top-50 translate-middle-y end-0 z-1 btn btn-light shadow-sm"><i
                                        class="fas fa-chevron-right"></i></button>
                            </div>

                            <div class="tab-content mb-20" id="nav-tabContent">
                                @foreach ($menus as $index => $menu)
                                    @php
                                        $chunks = $menu->items->chunk(ceil($menu->items->count() / 2));
                                    @endphp
                                    <div class="tab-pane fade @if ($index == 0) show active @endif"
                                        id="nav-{{ $index }}" role="tabpanel">
                                        <div class="at-menus-item">
                                            <div class="row">
                                                <div class="col-xl-6">
                                                    <div class="at-menus-left mr-20">
                                                        @foreach ($chunks[0] as $item)
                                                            <div class="at-menus-list d-flex align-items-center">
                                                                <div class="at-menus-list-thumb mr-20">
                                                                    <a href="#"><img src="{{ asset($item->image) }}"
                                                                            style="width: 100px; height: 100px;"
                                                                            alt=""></a>
                                                                </div>
                                                                <div class="at-menus-list-content">
                                                                    <div
                                                                        class="at-menus-title-box d-flex align-items-center justify-content-between">
                                                                        <h3 class="menus-title">
                                                                            <a href="#">{{ $item->title }}</a>

                                                                        </h3>
                                                                        <span
                                                                            class="at-menus-price">${{ $item->price }}</span>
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
                                                </div>

                                                <div class="col-xl-6">
                                                    <div class="at-menus-right">
                                                        @if (isset($chunks[1]))
                                                            @foreach ($chunks[1] as $item)
                                                                <div class="at-menus-list d-flex align-items-center">
                                                                    <div class="at-menus-list-thumb mr-20">
                                                                        <a href="#"><img
                                                                                src="{{ asset($item->image) }}"
                                                                                style="width: 100px; height: 100px;"
                                                                                alt=""></a>
                                                                    </div>
                                                                    <div class="at-menus-list-content">
                                                                        <div
                                                                            class="at-menus-title-box d-flex align-items-center justify-content-between">
                                                                            <h3 class="menus-title">
                                                                                <a href="#">{{ $item->title }}</a>

                                                                            </h3>
                                                                            <span
                                                                                class="at-menus-price">${{ $item->price }}</span>
                                                                        </div>
                                                                        <p class="at-menus-dsc">{{ $item->description }}
                                                                        </p>
                                                                        <a href="https://www.clover.com/online-ordering/house-of-corned-beef-milwaukee"
                                                            class="at-btn-secondary at-line-hover">Order Pickup</a>
                                                        <span>or</span>
                                                        <a href="https://slicelife.com/restaurants/wi/milwaukee/53218/house-of-corned-beef/menu?utm_campaign=google-order-action-link&rwg_token=ACgRB3eXlJYqsEZDjRVn90NxU_HzENtto1dEj_jaVgYgYphsT0RTEqniVOn9t1_84KQhxGXK8n-5rT_IdXYk6OQOiCwLAZanVA%3D%3D"
                                                            class="at-btn-secondary at-line-hover">Order Delivery</a>


                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- menus-area end -->

        <!-- about-area start -->
        <section class="at-about-2-area green-bg at-space">
            <div class="container">
                <div class="at-about-2-wrapper">
                    <div class="row align-items-end">
                        {{-- <div class="col-xl-6">
                            <div class="at-about-2-thumb-box p-relative">
                                <div class="at-about-thumb-main wow at-anim-top" data-wow-duration="1.2s"
                                    data-wow-delay="0.1s">
                                    <img src="{{ asset($about->side_image_1) }}" alt="">
                                </div>
                                <div class="at-about-thumb-secondary d-none d-md-block wow at-anim-top"
                                    data-wow-duration="1.5s" data-wow-delay="0.3s">
                                    <img src="{{ asset($about->side_image_2) }}" alt="">
                                </div>
                            </div>
                        </div> --}}
                        <div class="col-xl-6">
                           <div class="at-about-2-thumb-box p-relative">
                              <div class="at-about-thumb-main wow at-anim-top" data-wow-duration="1.2s" data-wow-delay="0.1s">
                                 <img src="{{ asset($about->side_image_1) }}" alt="">
                              </div>
                              <div class="at-about-thumb-secondary d-none d-md-block wow at-anim-top" data-wow-duration="1.5s" data-wow-delay="0.3s">
                                 <img src="{{ asset($about->side_image_2) }}" alt="">
                              </div>
                           </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="at-about-2-content text-center text-md-start z-index-2 ml-40">
                                <div class="at-about-2-title-box mb-35">
                                    <div class="at-section-title-shape light-bg text-center">
                                        <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}"
                                            alt="">
                                    </div>
                                    <h3 class="at-section-title at-title-animation mb-40">{{ $about->title }}</h3>
                                    <p>{{ $about->description }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-area end -->
    </main>
@endsection

@section('js')
    <script>
        document.querySelector('.right-btn').addEventListener('click', function() {
            document.querySelector('#nav-tab').scrollBy({
                left: 150,
                behavior: 'smooth'
            });
        });
        document.querySelector('.left-btn').addEventListener('click', function() {
            document.querySelector('#nav-tab').scrollBy({
                left: -150,
                behavior: 'smooth'
            });
        });
    </script>
@endsection
