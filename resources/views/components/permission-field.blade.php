@props(['role', 'permissions'])

<div class="form-group">
    <label>Permissions à côcher</label>
    <div class="row">
        @foreach ($permissions as $permission)
            <div class="col-md-6 mb-2">
                <label class="css-control css-control-primary css-checkbox">
                    <input type="checkbox" class="css-control-input" name="permissions[]" value="{{ $permission->name }}"
                        @checked($role?->hasPermissionTo($permission->name))>
                    <span class="css-control-indicator"></span>
                    {{ __('permissions.' . $permission->name) }}
                </label>
            </div>
        @endforeach

        @error('permissions')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
</div>
