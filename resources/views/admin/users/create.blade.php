<x-app-layout title="Create User">
    <div class="max-w-2xl space-y-6">
        <div class="space-y-2">
            <a
                href="{{ route('admin.users.index') }}"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-muted hover:text-ink transition-colors"
            >
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>Back to User Management</span>
            </a>

            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink">Create User</h2>
                <p class="text-sm text-ink-muted mt-0.5">
                    Add a new SprintFlow account and assign its global role.
                </p>
            </div>
        </div>

        <section class="bg-surface border border-border rounded-xl p-6 shadow-card">
            <form method="POST" action="{{ route('admin.users.store') }}" novalidate>
                @csrf

                @include('admin.users._form', [
                    'user' => null,
                    'roles' => $roles,
                    'isEdit' => false,
                    'isLastAdmin' => false,
                    'submitLabel' => 'Create User',
                ])
            </form>
        </section>
    </div>
</x-app-layout>
