<div class="mb-3">
    <label for="name" class="form-label">{{ __('app.name') }}</label>
    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="email" class="form-label">{{ __('app.email') }}</label>
    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="role_id" class="form-label">{{ __('app.role') }}</label>
    <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror">
        <option value="">{{ __('app.select_role') }}</option>
        @foreach ($roles as $role)
            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>{{ __('app.roles.' . $role->name) }}</option>
        @endforeach
    </select>
    @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="password" class="form-label">{{ __('app.password') }} @isset($user) <small class="text-muted">{{ __('app.keep_password') }}</small> @endisset</label>
    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label for="password_confirmation" class="form-label">{{ __('app.confirm_password') }}</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
</div>
<button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">{{ __('app.cancel') }}</a>
