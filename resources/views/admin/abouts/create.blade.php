@extends('admin.layouts.master', ['is_active_parent' => 'abouts', 'is_active' => 'abouts'])
@section('title', isset($about) ? __('admin.global.edit_about') : __('admin.global.add_new_about'))

@section('content')
    <form id="kt_form" class="form row d-flex flex-column flex-lg-row addForm"
          data-kt-redirect="{{ route('admin.abouts.index') }}"
          action="{{ isset($about) ? route('admin.abouts.update', $about->id) : route('admin.abouts.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @isset($about)
            @method('PATCH')
        @endisset

        <!-- Sidebar: Images -->
        <div class="d-flex flex-column gap-5 col-lg-3 mb-7">
            @foreach(['main_image', 'side_image_1', 'side_image_2'] as $key)
                <div class="card card-flush">
                    <div class="card-header justify-content-center">
                        <h3 class="card-title">{{ ucfirst(str_replace('_', ' ', $key)) }}</h3>
                    </div>
                    <div class="card-header card-header justify-content-center p-5">
                        <div class="card-toolbar">
                            <div class="image-input image-input-outline" data-kt-image-input="true">
                                <div class="image-input-wrapper w-200px h-200px"
                                     style="background-image: url({{ isset($about) && $about->$key ? asset($about->$key) : asset('admin_assets/media/svg/files/blank-image.svg') }})">
                                </div>
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                       data-kt-image-input-action="change">
                                    <i class="bi bi-pencil-fill fs-7"></i>
                                    <input type="file" name="{{ $key }}" accept=".png, .jpg, .jpeg" />
                                </label>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                      data-kt-image-input-action="cancel">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                      data-kt-image-input-action="remove">
                                    <i class="bi bi-x fs-2"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Main Content -->
        <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-9">
            <div class="card card-flush generalDataTap">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-5">
                            <label class="required form-label">{{ __('Title') }}</label>
                            <input type="text" name="title" class="form-control" value="{{ $about->title ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="form-label">{{ __('Button Text') }}</label>
                            <input type="text" name="button_text" class="form-control" value="{{ $about->button_text ?? '' }}">
                        </div>
                        <div class="col-md-12 mb-5">
                            <label class="form-label">{{ __('Button Link') }}</label>
                            <input type="text" name="button_link" class="form-control" value="{{ $about->button_link ?? '' }}">
                        </div>
                    </div>

                    <hr>

                    <h4 class="mb-3">{{ __('Tabs') }}</h4>
                    <div id="about-tabs-container">
                        @if(isset($about) && $about->tabs)
                            @foreach($about->tabs as $index => $tab)
                                @include('admin.abouts.sub.tab_repeater', ['index' => $index, 'tab' => $tab])
                            @endforeach
                        @else
                            @include('admin.abouts.sub.tab_repeater', ['index' => 0])
                        @endif
                    </div>

                    <button type="button" class="btn btn-light-primary mt-3" id="add-tab-row">
                        <i class="bi bi-plus-circle"></i> {{ __('Add Tab') }}
                    </button>
                </div>
            </div>
            <div class="card card-flush generalDataTap">
                <div class="salesTitle">
                    <h3>Opening Hours</h3>
                </div>
                <div class="card-body pt-0" id="opening-hours-wrapper">
                    @php
                        $openingHours = isset($about) ? $about->openingHours : [];
                    @endphp
            
                    @foreach(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'] as $day)
                        @php
                            $hour = $openingHours->firstWhere('day', $day);
                        @endphp
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">{{ $day }}</label>
                                <input type="hidden" name="opening_hours[{{ $day }}][day]" value="{{ $day }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="opening_hours[{{ $day }}][from]" class="form-control" placeholder="From"
                                    value="{{ $hour ? $hour->from : '' }}">
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="opening_hours[{{ $day }}][to]" class="form-control" placeholder="To"
                                    value="{{ $hour ? $hour->to : '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="page-buttuns mt-5">
            <div class="d-flex justify-content-end">
                <button type="submit" id="kt_submit" class="btn btn-primary">
                    <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                    <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
                <a href="{{ route('admin.abouts.index') }}" class="btn btn-light me-5">{{ __('admin.form.cancel') }}</a>
            </div>
        </div>
    </form>

    <template id="tab-template">
        @include('admin.abouts.sub.tab_repeater', ['index' => '__INDEX__'])
    </template>
@endsection

@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>

    <script>
        let tabIndex = {{ isset($about) ? $about->tabs->count() : 1 }};
        document.getElementById('add-tab-row').addEventListener('click', function () {
            const container = document.getElementById('about-tabs-container');
            const template = document.getElementById('tab-template').innerHTML;
            const rendered = template.replace(/__INDEX__/g, tabIndex);
            container.insertAdjacentHTML('beforeend', rendered);
            tabIndex++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-tab-btn')) {
                e.target.closest('.tab-row').remove();
            }
        });
    </script>
@endpush
