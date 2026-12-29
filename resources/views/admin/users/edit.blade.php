<x-app-layout title="Edit User">
    <div class="max-w-2xl space-y-6">
        <div class="space-y-2">
            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-muted hover:text-ink transition-colors"
            >
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Back to User Management</span>
            </a>

            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-2xl font-semibold tracking-tight text-ink">Edit User</h2>
                <x-badge :variant="$user->role->badgeVariant()">
                    {{ $user->role->label() }}
                </x-badge>
            </div>
            <p class="text-sm text-ink-muted">
                Update account details, role assignment, or optionally set a new password for <span class="font-medium text-ink">{{ $user->name }}</span>.
            </p>
        </div>

        @if ($isLastAdmin)
            <x-alert type="info" title="Last Admin safeguard active">
                At least one Admin account is required. You can update this account&rsquo;s details or password, but its Admin role cannot be changed until another Admin exists.
            </x-alert>
        @endif

        <section class="bg-surface border border-border rounded-xl p-6 shadow-card">
            <form method="POST" action="{{ route('admin.users.update', $user) }}" novalidate>
                @csrf
                @method('PATCH')

                @include('admin.users._form', [
                    'user' => $user,
                    'roles' => $roles,
                    'isEdit' => true,
                    'isLastAdmin' => $isLastAdmin,
                    'submitLabel' => 'Save Changes',
                ])
            </form>
        </section>
    </div>
</x-app-layout>
