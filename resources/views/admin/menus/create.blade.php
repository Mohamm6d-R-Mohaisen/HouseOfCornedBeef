@extends('admin.layouts.master', ['is_active_parent' => 'menus', 'is_active' => 'menus'])
@section('title', isset($menu) ? 'Edit menu' : __('admin.global.add_new_menu'))

@section('content')
    <form id="kt_form" class="form row d-flex flex-column flex-lg-row addForm"
          data-kt-redirect="{{ route('admin.menus.index') }}"
          action="{{ isset($menu) ? route('admin.menus.update', $menu->id) : route('admin.menus.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @isset($menu) @method('PATCH') @endisset

        <div class="d-flex flex-column flex-row-fluid gap-3 col-lg-9">
            <div class="card card-flush generalDataTap">
                <div class="card-body">
                    <div class="mb-5">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $menu->name ?? '' }}">
                    </div>
                    <div class="mb-5">
                        <label class="required form-label">Subtitle</label>
                        <input type="text" name="subtitle" class="form-control" value="{{ $menu->subtitle ?? '' }}">
                    </div>
                </div>
            </div>
            <div class="card card-flush mt-5">
                <div class="card-header">
                    <h3 class="card-title">Menu Items</h3>
                    <button type="button" id="addItem" class="btn btn-primary m-5">Add Item</button>
                </div>
                <div class="card-body">
                    <input type="hidden" id="itemIndexValue" value="{{ isset($menu) ? $menu->items->count() : 0 }}">
                    <div id="itemsContainer">
                        @if(isset($menu))
                            @foreach($menu->items as $idx => $item)
                                <div class="item-row mb-4" data-index="{{ $idx }}">
                                    <input type="hidden" name="items[{{ $idx }}][order]" value="{{ $item->order }}">
                                                                         <div class="row g-3">
                                        <div class="col-3">
                                            <input name="items[{{ $idx }}][title]" class="form-control"
                                                   placeholder="Title" value="{{ $item->title }}">
                                        </div>
                                        <div class="col-3">
                                            <input name="items[{{ $idx }}][description]" class="form-control"
                                                   placeholder="Description" value="{{ $item->description }}">
                                        </div>
                                        <div class="col-2">
                                            <input name="items[{{ $idx }}][price]" type="number" step="0.01"
                                                   class="form-control" placeholder="Price" value="{{ $item->price }}">
                                        </div>
                                        <div class="col-2">
                                            @if(isset($item->image) && $item->image)
                                                <input type="hidden" name="items[{{ $idx }}][current_image]" value="{{ $item->image }}">
                                                <div class="mb-2">
                                                    <img src="{{ asset($item->image) }}" alt="Current Image" class="img-thumbnail" style="max-width: 100px; max-height: 80px;">
                                                </div>
                                            @endif
                                            <input name="items[{{ $idx }}][image]" type="file" class="form-control">
                                        </div>
                                        <div class="col-1 d-flex align-items-center justify-content-center">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="items[{{ $idx }}][is_home]" value="1" {{ $item->is_home ? 'checked' : '' }}>
                                                <label class="form-check-label">Home</label>
                                            </div>
                                        </div>
                                        <div class="col-1 d-flex align-items-center">
                                            <button type="button" class="btn btn-sm btn-danger removeItem">×</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                                                    @endif
                    </div>
                </div>
            </div>

            {{-- أزرار الحفظ --}}
            <div class="page-buttuns mt-5">
                <div class="d-flex justify-content-end">
                    <button type="submit" id="kt_submit" class="btn btn-primary">
                        <span class="indicator-label">{{ __('admin.admins.save') }}</span>
                        <span class="indicator-progress">{{ __('admin.admins.please_wait') }}
                            <span class="spinner-border spinner-border-sm ms-2"></span>
                        </span>
                    </button>
                    <a href="{{ route('admin.menus.index') }}" class="btn btn-light ms-3">
                        {{ __('admin.form.cancel') }}
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('admin_assets/js/dashboard/handleSubmitForm.js') }}"></script>
    <script>
        var itemIndex = parseInt(document.getElementById('itemIndexValue').value);
        
        document.getElementById('addItem').addEventListener('click', function() {
            const container = document.getElementById('itemsContainer');
            const idx = itemIndex++;
            const html = `
            <div class="item-row mb-4" data-index="${idx}">
                <input type="hidden" name="items[${idx}][order]" value="${idx}">
                <div class="row g-3">
                    <div class="col-3">
                        <input name="items[${idx}][title]" class="form-control" placeholder="Title">
                    </div>
                    <div class="col-3">
                        <input name="items[${idx}][description]" class="form-control" placeholder="Description">
                    </div>
                    <div class="col-2">
                        <input name="items[${idx}][price]" type="number" step="0.01" class="form-control" placeholder="Price">
                    </div>
                    <div class="col-2">
                        <input name="items[${idx}][image]" type="file" class="form-control">
                    </div>
                    <div class="col-1 d-flex align-items-center justify-content-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="items[${idx}][is_home]" value="1">
                            <label class="form-check-label">Home</label>
                        </div>
                    </div>
                    <div class="col-1 d-flex align-items-center">
                        <button type="button" class="btn btn-sm btn-danger removeItem">×</button>
                    </div>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
        });

        document.getElementById('itemsContainer').addEventListener('click', function(e) {
            if (e.target.classList.contains('removeItem')) {
                e.target.closest('.item-row').remove();
            }
        });
    </script>
@endpush
