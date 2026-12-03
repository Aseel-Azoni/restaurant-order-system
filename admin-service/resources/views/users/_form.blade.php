<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $user->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $user->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="role_id" class="form-label">Role</label>
    <select id="role_id" name="role_id"
            class="form-select @error('role_id') is-invalid @enderror">
        <option value="">-- Select role --</option>
        @foreach ($roles as $role)
            <option value="{{ $role->id }}"
                {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                {{ ucfirst($role->name) }}
            </option>
        @endforeach
    </select>
    @error('role_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        Password @isset($user) <small class="text-muted">(leave empty to keep the current one)</small> @endisset
    </label>
    <input type="password" id="password" name="password"
           class="form-control @error('password') is-invalid @enderror">
    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">Confirm Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>