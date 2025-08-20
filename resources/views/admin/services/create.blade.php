@extends('admin.layouts.master', ['is_active_parent' => 'services', 'is_active' => 'services'])
@section('title', isset($service) ? 'Edit service' : __('admin.global.add_new_service'))

@section('content')
    <form id="kt_form" class="form row d-flex flex-column flex-lg-row addForm" data-kt-redirect="{{ route('admin.services.index') }}"
          action="{{ isset($service) ? route('admin.services.update', $service->id) : route('admin.services.store') }}" method="POST">
        @csrf
        @isset($service)
            @method('PATCH')
        @endisset

        <div class="page-content-header">
            <h2 class="table-title">{{ isset($service) ? 'Edit service' : __('admin.global.add_new_service') }}</h2>
        </div>
        
        <!-- Main Content: Service Details -->
        <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-12">
            <div class="card card-flush generalDataTap">
                <div class="card-header">
                    <h3 class="card-title">{{ __('admin.global.name_and_description') }}</h3>
                </div>
                <div class="card-body pt-0">
                    <div class="row">
                        <div class="col-md-6 mb-5">
                            <label class="required form-label">Icon</label>
                            <input type="text" name="icon" class="form-control" placeholder="Enter Icon Class (e.g., fas fa-star)"
                                   value="{{ isset($service) ? $service->icon : '' }}">
                            <div class="form-text text-muted">Enter FontAwesome icon class or any icon class</div>
                        </div>
                        <div class="col-md-6 mb-5">
                            <label class="required form-label">{{ __('admin.form.title') }}</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter Service Title"
                                   value="{{ isset($service) ? $service->name : ''}}">
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="required form-label">{{ __('admin.form.description') }}</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Enter Service Description">{{ isset($service) ? $service->description : '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Submit Buttons -->
        <div class="page-buttuns mt-5">
            <div class="row justify-content-between">
                <div class="d-flex justify-content-end">
                    <button type="submit" id="kt_submit" class="btn btn-primary">
                        <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                        <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                        </span>
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-light me-5 cancel">{{ __('admin.form.cancel') }}</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
@endpush
