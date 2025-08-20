@extends('admin.layouts.master', ['is_active_parent' => 'categories', 'is_active' => 'categories'])
@section('title', isset($category) ? __('admin.global.edit_category') : __('admin.global.add_new_category'))

@section('content')
<form id="kt_form" class="form row d-flex flex-column flex-lg-row addForm"
      data-kt-redirect="{{ route('admin.categories.index') }}"
      action="{{ isset($category) ? route('admin.categories.update', $category->id) : route('admin.categories.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    @isset($category)
        @method('PATCH')
    @endisset

    <div class="page-content-header mb-5">
        <h2 class="table-title">{{ isset($category) ? __('admin.global.edit_category') : __('admin.global.add_new_category') }}</h2>
    </div>

    <!-- Sidebar: Image -->
    <div class="d-flex flex-column gap-5 col-lg-3 mb-7">
        <div class="card card-flush">
            <div class="card-header justify-content-center p-5">
                <div class="image-input image-input-outline" data-kt-image-input="true">
                    <div class="image-input-wrapper w-200px h-200px"
                         style="background-image: url({{ isset($category) && $category->image ? asset($category->image) : asset('admin_assets/media/svg/files/blank-image.svg') }})">
                    </div>
                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                           data-kt-image-input-action="change" title="Change image">
                        <i class="bi bi-pencil-fill fs-7"></i>
                        <input type="file" name="image" accept=".png, .jpg, .jpeg" />
                    </label>
                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                          data-kt-image-input-action="cancel" title="Cancel image">
                        <i class="bi bi-x fs-2"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-9">
        <div class="card card-flush">
            <div class="card-body">
                <div class="mb-5">
                    <label class="required form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter category title" value="{{ isset($category) ? $category->title : '' }}">
                </div>

                <div class="mb-5">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control"
                           placeholder="Enter subtitle"
                           value="{{ isset($category) ? $category->subtitle : '' }}">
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
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light ms-3">{{ __('admin.form.cancel') }}</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
@endpush
