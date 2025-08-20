<label class="form-check form-switch form-check-custom form-check-solid">
    <input class="form-check-input active_operation" style="margin: 0 auto;" type="checkbox" name="status" value="1" data-url="{{route('admin.categories.activate_is_home' , $instance->id)}}" {{ $instance->is_home == 1 ? 'checked' : '' }} data-title="{{ $instance->name }}" />
    <span class="form-check-label fw-bold text-muted"></span>
</label> 