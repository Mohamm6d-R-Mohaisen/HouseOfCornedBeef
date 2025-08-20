@extends('frontend.layout')
@section('css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"  rel="stylesheet" />
<style>
 
    
   
    
         .at-service-icon {
         margin-bottom: 30px;
         transition: all 0.3s ease;
     }
     
     .at-service-icon i {
         font-size: 40px;
         transition: all 0.3s ease;
     }
     
     .at-service-item:hover .at-service-icon i {
         transform: scale(1.2);
     }
    
         /* تصميم ساعات العمل الأصلي محفوظ */
    
    /* تحسين تصميم العناوين */
    .at-section-title {
        position: relative;
        padding-bottom: 15px;
    }
    
  
    
    /* تأثيرات responsive للصور */
    @media (max-width: 768px) {
        .at-about-thumb-main img {
            height: 300px !important;
        }
        
        .at-cursor-point-area img {
            width: 150px !important;
            height: 200px !important;
        }
        
        .at-history-thumb img {
            height: 200px !important;
        }
    }
    
    @media (max-width: 576px) {
        .at-about-thumb-main img {
            height: 250px !important;
            border-radius: 10px !important;
        }
        
        .at-cursor-point-area img {
            width: 120px !important;
            height: 160px !important;
        }
    }
</style>
@endsection
@section('content')
<main>
    <!-- hero-area start -->
    <section class="at-breadcrumb-area at-breadcrumb-space p-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                <div class="at-breadcrumb text-center position-relative">
                    <div class="at-breadcrumb-shape">
                        <img src="{{ asset('frontend_assets/assets/img/breadcurmb/breadcrumb-shape.png') }}" alt="">
                    </div>
                    <h1 class="at-breadcrumb-title text-white z-index-2">{{ $breadcrumb->page_title ?? 'About Us' }}</h1>
                </div>
                </div>
            </div>
        </div>
    </section>
    <!-- hero-area end -->
   
    <!-- about-area start -->
<section class="at-about-area at-space-bottom">
    <div class="container">
        <div class="at-about-3-wrapper">
            <div class="row">
                <div class="col-xl-7 col-lg-6">
                    <div class="at-about-thumb-wrapp p-relative">
                        <div class="at-about-thumb-main fix">
                            <img data-speed="0.85" src="{{ asset($about->side_image_1) }}" alt="Main Image" style="width: 500px; height: 600px; object-fit: cover; border-radius: 10px;">
                        </div>
                        <div class="at-about-thumb-secondary fix d-lg-flex align-items-lg-start">
                            @if ($about->button_link && $about->side_image_1)
                                <a href="{{ $about->button_link }}" class="at-cursor-point-area d-none d-md-block at-cta-text mr-60">
                                    <img data-speed="0.85" src="{{ asset($about->side_image_2) }}" alt="Side Image 1" style="width: 300px; height: 300px; object-fit: cover; border-radius: 10px;">
                                </a>
                            @endif
                            <div class="at-about-opening text-center text-sm-start">
                                <h3 class="at-about-opening-title mb-25 text-white">Opening Hours:</h3>
                                @foreach($about->openingHours as $day => $hours)
                                    @if(!empty($hours['from']) && !empty($hours['to']))
                                        <p>
                                            {{  $hours->day }}
                                            <span>
                                                {{ $hours['from'] }} - {{ $hours['to'] }}
                                            </span>
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="at-about-title-box">
                        <div class="at-section-title-shape light-bg text-center">
                            <img src="{{ asset('frontend_assets/assets/img/shape/s-shape-1.png') }}" alt="Shape">
                        </div>
                        <h3 class="at-section-title at-title-animation mb-45">
                            {!! nl2br(e($about->title)) !!}
                        </h3>
                        @if ($about->tabs && $about->tabs->count())
                            @foreach ($about->tabs as $tab)
                                <p>{!! $tab->content ?? '' !!}</p>
                            @endforeach
                        @else
                            <p>Welcome to <span>La.Revi</span>, one of the best restaurants in the country.
                                This is the place where food meets passion and where the world’s finest chefs
                                are creating the culinary masterpieces.</p>
                        @endif
                        @if ($about->button_text && $about->button_link)
                            <a href="{{ $about->button_link }}" class="btn btn-theme mt-3">
                                {{ $about->button_text }}
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- about-area end -->

       <!-- history-area start -->
       <section class="at-history-area at-history green-bg at-space">
               <div class="container-fluid">
                  <div class="swiper-container at-history-active fix">
                     <div class="swiper-wrapper">  
                        @foreach($achievements as $achievement)
                        <div class="swiper-slide">
                           <div class="at-history-item">
                              <span class="at-history-since mb-5">{{ $achievement->year }}</span>
                              
                              <div class="at-history-thumb">
                                 <a href="#">
                                    <img src="{{ asset($achievement->image) }}" alt="" style="width: 100%; height: 250px; object-fit: cover; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                 </a>
                              </div>
                           </div>
                        </div>
                        @endforeach

                     </div>
                  </div>
               </div>
            </section>
            <!-- history-area end -->

              <!-- service area start -->
            <section class="at-service-area at-service at-space">
               <div class="container">
                  <div class="row justify-content-center">
                     <div class="col-xl-7">
                        <div class="at-service-title-box text-center mb-80">
                           <div class="at-section-title-shape text-center">
                              <img src="{{ ('frontend_assets/assets/img/shape/s-shape-2.png') }}" alt="">
                           </div>
                           <h3 class="at-section-title at-reveal-anim">@isset($sections['service_section']){{$sections['service_section']->title}}@endisset</h3>
                        </div>
                     </div>
                  </div>
                  <div class="at-service-wrapp">
                     <div class="row justify-content-center">
                        @foreach($services as $service)
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                           <div class="at-service-item text-center">
                              <div class="at-service-icon mb-50">
                                 <span>
                                    <i class="{{ $service->icon }}" ></i>
                                 </span>
                              </div>
                              <div class="at-service-content">
                                 <h3 class="at-service-title mb-20">
                                    <a href="#">{{ $service->name }}</a>
                                 </h3>
                                 <p>{!! $service->description !!}</p>
                                 <div class="at-service-action mt-40">
                                    <a href="#" class="at-service-btn">
                                       <span>
                                          <svg width="18" height="8" viewBox="0 0 18 8" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                             <path
                                                d="M17.6283 3.70504C17.6671 3.74374 17.6979 3.78972 17.7189 3.84034C17.7399 3.89096 17.7507 3.94523 17.7507 4.00004C17.7507 4.05484 17.7399 4.10911 17.7189 4.15973C17.6979 4.21035 17.6671 4.25633 17.6283 4.29504L14.295 7.62837C14.2563 7.66711 14.2103 7.69784 14.1597 7.71881C14.109 7.73977 14.0548 7.75056 14 7.75056C13.8894 7.75056 13.7832 7.70661 13.705 7.62837C13.6268 7.55013 13.5828 7.44402 13.5828 7.33337C13.5828 7.22272 13.6268 7.11661 13.705 7.03837L16.3275 4.4167H0.666667C0.55616 4.4167 0.450179 4.37281 0.372039 4.29467C0.293899 4.21653 0.25 4.11054 0.25 4.00004C0.25 3.88953 0.293899 3.78355 0.372039 3.70541C0.450179 3.62727 0.55616 3.58337 0.666667 3.58337H16.3275L13.705 0.961705C13.6268 0.883466 13.5828 0.777351 13.5828 0.666705C13.5828 0.556058 13.6268 0.449944 13.705 0.371705C13.7832 0.293466 13.8894 0.249512 14 0.249512C14.1106 0.249512 14.2168 0.293466 14.295 0.371705L17.6283 3.70504Z"
                                                fill="currentColor" />
                                          </svg>
                                          <svg width="18" height="8" viewBox="0 0 18 8" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                             <path
                                                d="M17.6283 3.70504C17.6671 3.74374 17.6979 3.78972 17.7189 3.84034C17.7399 3.89096 17.7507 3.94523 17.7507 4.00004C17.7507 4.05484 17.7399 4.10911 17.7189 4.15973C17.6979 4.21035 17.6671 4.25633 17.6283 4.29504L14.295 7.62837C14.2563 7.66711 14.2103 7.69784 14.1597 7.71881C14.109 7.73977 14.0548 7.75056 14 7.75056C13.8894 7.75056 13.7832 7.70661 13.705 7.62837C13.6268 7.55013 13.5828 7.44402 13.5828 7.33337C13.5828 7.22272 13.6268 7.11661 13.705 7.03837L16.3275 4.4167H0.666667C0.55616 4.4167 0.450179 4.37281 0.372039 4.29467C0.293899 4.21653 0.25 4.11054 0.25 4.00004C0.25 3.88953 0.293899 3.78355 0.372039 3.70541C0.450179 3.62727 0.55616 3.58337 0.666667 3.58337H16.3275L13.705 0.961705C13.6268 0.883466 13.5828 0.777351 13.5828 0.666705C13.5828 0.556058 13.6268 0.449944 13.705 0.371705C13.7832 0.293466 13.8894 0.249512 14 0.249512C14.1106 0.249512 14.2168 0.293466 14.295 0.371705L17.6283 3.70504Z"
                                                fill="currentColor" />
                                          </svg>
                                       </span>
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                        @endforeach               
                     </div>
                  </div>
               </div>
            </section>
            <!-- service area end -->
            <!-- cta-area start -->
            <section class="at-cta-area at-cta-bg p-relative at-space" data-background="{{ asset('frontend_assets/assets/img/cta/pexels-lachlan-ross-5967859.jpg') }}">
            <div class="at-cta-brand">
                  <div class="at-circle-logo circle-bg">
                     <img src="{{ asset('frontend_assets/assets/img/logo/circle-brand.png') }}" alt="">
                     <div class="logo-icon">
                        <img src="{{url($settings->valueOf('company_logo'))}}" alt="" style="width: 85px;">
                     </div>
                  </div>
               </div>
               <div class="container">
                  <div class="at-cta-wrapper">
                     <div class="row align-items-center">
                        <div class="col-xl-5 col-lg-5">
                           <div class="at-cta-title-box text-center text-lg-start z-index-2">
                              <h3 class="at-section-title at-title-animation">Weekly newsletter</h3>
                              <p>Subscribe to receive the latest news, announcements, and special offers</p>
                           </div>
                        </div>
                        <div class="col-xl-7 col-lg-7">
                           <form id="newsletter-form" action="{{route('newsletter.subscribe')}}" method="post">
                            @csrf
                              <div class="at-cta-form-box d-md-flex align-items-center justify-content-end">
                                 <div class="at-cta-input">
                                    <input type="text" name="name" placeholder="Your name">
                                    <span class="at-cta-input-icon text-white"><i class="fas fa-user"></i></span>
                                 </div>
                                 <div class="at-cta-input">
                                    <input type="email" name="email" placeholder="Business email">
                                    <span class="at-cta-input-icon text-white">
                                      <i class="fa-regular fa-envelope-open"></i>
                                    </span>
                                 </div>
                                 <div class="at-cta-action text-center text-md-end">
                                    <button class="at-btn-primary solid-btn" type="submit">subscribe</button>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </section>
            <!-- cta-area end -->

</main>
@endsection

@section('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Add your scripts here -->
    <script>
        // Initialize sliders and other JS functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize testimonial slider
            new Swiper('.at-testimonial-active', {
                loop: true,
                pagination: {
                    el: '.at-testimonial-number',
                    type: 'fraction',
                },
            });

            // Initialize brand slider
            new Swiper('.at-brand-active', {
                slidesPerView: 5,
                spaceBetween: 30,
                loop: true,
                autoplay: {
                    delay: 2500,
                    disableOnInteraction: false,
                },
                breakpoints: {
                    0: {
                        slidesPerView: 2,
                    },
                    576: {
                        slidesPerView: 3,
                    },
                    768: {
                        slidesPerView: 4,
                    },
                    992: {
                        slidesPerView: 5,
                    }
                }
            });

            // Initialize instagram slider
            new Swiper('.at-instagram-active', {
                slidesPerView: 4,
                spaceBetween: 0,
                loop: true,
                breakpoints: {
                    0: {
                        slidesPerView: 2,
                    },
                    768: {
                        slidesPerView: 3,
                    },
                    992: {
                        slidesPerView: 4,
                    }
                }
            });

            // Newsletter form submission
            $('#newsletter-form').on('submit', function (e) {
                e.preventDefault();

                let formData = {
                    _token: "{{ csrf_token() }}",
                    name: $('input[name="name"]').val(),
                    email: $('input[name="email"]').val()
                };

                // Basic validation
                if (!formData.email) {
                    toastr.error("Please enter your email address.");
                    return;
                }

                $.ajax({
                    url: "{{ route('newsletter.subscribe') }}",
                    type: "POST",
                    data: formData,
                    success: function (res) {
                        if (res.status === 'success') {
                            toastr.success(res.message);
                            $('#newsletter-form')[0].reset();
                        } else {
                            toastr.error(res.message);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.responseJSON?.message) {
                            toastr.error(xhr.responseJSON.message);
                        } else {
                            toastr.error("An error occurred while subscribing.");
                        }
                    }
                });
            });
        });
    </script>
@endsection
