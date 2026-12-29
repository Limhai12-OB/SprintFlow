@php
    $selectedRole = old('role', $user?->role?->value ?? \App\Enums\UserRole::Developer->value);
    $roleHasError = $errors->has('role');
@endphp

<div class="space-y-5">
    <x-input
        name="name"
        label="Full name"
        type="text"
        :value="$user?->name"
        autocomplete="name"
        placeholder="Jordan Lee"
        :required="true"
        autofocus
    />

    <x-input
        name="email"
        label="Email address"
        type="email"
        :value="$user?->email"
        autocomplete="email"
        placeholder="jordan.lee@sprintflow.test"
        :required="true"
    />

    <div class="space-y-1.5">
        <label for="role" class="block text-sm font-medium text-ink">
            Role
            <span class="text-danger" aria-hidden="true">*</span>
        </label>

        <select
            id="role"
            name="role"
            required
            aria-invalid="{{ $roleHasError ? 'true' : 'false' }}"
            @if ($roleHasError) aria-describedby="role-error" @endif
            class="block w-full rounded-lg border px-3.5 py-2.5 text-sm text-ink bg-surface transition-colors focus:outline-none focus:ring-2 {{ $roleHasError
                ? 'border-danger focus:border-danger focus:ring-danger/20'
                : 'border-border focus:border-primary focus:ring-primary/20' }}"
        >
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected($selectedRole === $role->value)>
                    {{ $role->label() }}
                </option>
            @endforeach
        </select>

        @if ($isLastAdmin ?? false)
            <p class="text-xs text-ink-muted">
                This is the last remaining Admin account. Its Admin role cannot be removed until another Admin account exists.
            </p>
        @endif

        <x-input-error id="role-error" :messages="$errors->get('role')" />
    </div>

    <div class="border-t border-border pt-5 space-y-5">
        <div class="space-y-1">
            <h3 class="text-sm font-semibold text-ink">
                {{ $isEdit ? 'Change password (optional)' : 'Account password' }}
            </h3>
            <p class="text-xs text-ink-muted">
                @if ($isEdit)
                    Leave both password fields blank to keep the current password. New passwords must be at least 8 characters.
                @else
                    Password must be at least 8 characters and match the confirmation field.
                @endif
            </p>
        </div>

        <x-input
            name="password"
            :label="$isEdit ? 'New password' : 'Password'"
            type="password"
            autocomplete="new-password"
            :placeholder="$isEdit ? 'Leave blank to keep current password' : 'Minimum 8 characters'"
            :required="! $isEdit"
        />

        <x-input
            name="password_confirmation"
            :label="$isEdit ? 'Confirm new password' : 'Confirm password'"
            type="password"
            autocomplete="new-password"
            :placeholder="$isEdit ? 'Repeat new password if changing' : 'Re-enter password'"
            :required="! $isEdit"
        />
    </div>

    <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
        <x-button :href="route('admin.users.index')" variant="secondary">
            Cancel
        </x-button>
        <x-button type="submit" variant="primary">
            {{ $submitLabel }}
        </x-button>
    </div>
</div>
