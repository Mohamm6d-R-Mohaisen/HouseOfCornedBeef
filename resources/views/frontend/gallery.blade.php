@extends('frontend.layout')

@section('title', 'Gallery')
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">
    <style>
        .gallery-item {
            overflow: hidden;
            border-radius: .5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform .3s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        .gallery-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: .5rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform .3s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        /* توحيد المقاس وجعل الصورة غير مضغوطة */
        .gallery-img {
            width: 100%;
            height: 200px;
            /* ارتفاع ثابت */
            object-fit: cover;
            /* قص عوضاً عن ضغط */
            display: block;
        }
    </style>
@endsection

@section('content')
    <section class="at-breadcrumb-area at-breadcrumb-space p-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="at-breadcrumb text-center position-relative">
                        <div class="at-breadcrumb-shape">
                            <img src="{{ asset('frontend_assets/assets/img/breadcurmb/breadcrumb-shape.png') }}"
                                alt="">
                        </div>
                        <h1 class="at-breadcrumb-title text-white z-index-2">Gallery</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-area py-5">
        <div class="container">
            {{-- <h1 class="text-center mb-4">Our Gallery</h1> --}}
            <div class="row g-3">
                @foreach ($images as $image)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="gallery-item">
                            <a href="{{ asset($image['path']) }}" data-fancybox="gallery"
                                data-caption="{{ $image['type'] }}">
                                <img src="{{ asset($image['path']) }}" class="gallery-img"
                                    style="height: 240px;width: 381px;object-fit: cover;object-position: center;" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection


@section('js')
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script>
        // Fancybox init (if needed)
        Fancybox.bind('[data-fancybox="gallery"]', {
            Thumbs: false,
            Toolbar: {
                display: [
                    "close"
                ]
            }
        });
    </script>
@endsection
