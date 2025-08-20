<div class="repeater-item border rounded p-4 mb-4 position-relative">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Tab Title</label>
            <input type="text" name="tabs[{{ $index }}][tab_title]" class="form-control"
                   value="{{ old("tabs.$index.tab_title", $tab['tab_title'] ?? '') }}"
                   placeholder="Enter tab title">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Tab Content</label>
            <input type="text" name="tabs[{{ $index }}][tab_content]" class="form-control"
                   value="{{ old("tabs.$index.tab_content", $tab['tab_content'] ?? '') }}"
                   placeholder="Enter tab content">
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label d-block">Is Active</label>
            <div class="form-check form-switch">
                <input type="hidden" name="tabs[{{ $index }}][is_active]" value="0">
                <input class="form-check-input" type="checkbox" name="tabs[{{ $index }}][is_active]" value="1"
                       {{ old("tabs.$index.is_active", $tab['is_active'] ?? false) ? 'checked' : '' }}>
            </div>
        </div>

        {{-- hidden id field for updating --}}
        @if(isset($tab['id']))
            <input type="hidden" name="tabs[{{ $index }}][id]" value="{{ $tab['id'] }}">
        @endif
    </div>

    {{-- Delete button --}}
    <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-3 remove-tab-item">
        <i class="bi bi-x"></i> Remove
    </button>
</div>
