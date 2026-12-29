<x-app-layout title="User Management">
    <div class="space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink">
                    Team Accounts ({{ $users->total() }})
                </h2>
                <p class="text-sm text-ink-muted mt-0.5">
                    Manage SprintFlow user accounts and global role assignments.
                </p>
            </div>

            <x-button :href="route('admin.users.create')" variant="primary" class="self-start sm:self-auto shrink-0">
                <x-icon name="user-plus" class="w-4 h-4" />
                <span>Create User</span>
            </x-button>
        </div>

        {{-- Search Bar --}}
        <section class="bg-surface border border-border rounded-xl p-4 shadow-card">
            <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1 min-w-0">
                    <label for="user-search" class="sr-only">Search users by name or email</label>
                    <x-icon name="search" class="w-4 h-4 text-ink-muted absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input
                        id="user-search"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Search by name or email..."
                        class="block w-full rounded-lg border border-border bg-surface pl-10 pr-3.5 py-2 text-sm text-ink placeholder:text-ink-muted/70 transition-colors focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <x-button type="submit" variant="secondary" size="sm">
                        Search
                    </x-button>

                    @if ($search !== '')
                        <x-button :href="route('admin.users.index')" variant="ghost" size="sm">
                            Reset
                        </x-button>
                    @endif
                </div>
            </form>
        </section>

        {{-- Users Table Card --}}
        <section class="bg-surface border border-border rounded-xl shadow-card overflow-hidden">
            @if ($users->isEmpty())
                <div class="p-10 text-center flex flex-col items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-surface-muted flex items-center justify-center text-ink-muted">
                        <x-icon :name="$search !== '' ? 'search-x' : 'users'" class="w-6 h-6" />
                    </div>

                    @if ($search !== '')
                        <div class="space-y-1">
                            <h3 class="text-base font-semibold text-ink">
                                No users match &ldquo;{{ $search }}&rdquo;
                            </h3>
                            <p class="text-sm text-ink-muted">
                                Try checking the spelling or clearing your search filter.
                            </p>
                        </div>
                        <x-button :href="route('admin.users.index')" variant="secondary" size="sm" class="mt-1">
                            Reset search
                        </x-button>
                    @else
                        <div class="space-y-1">
                            <h3 class="text-base font-semibold text-ink">No user accounts found</h3>
                            <p class="text-sm text-ink-muted">
                                Get started by creating the first team account.
                            </p>
                        </div>
                        <x-button :href="route('admin.users.create')" variant="primary" size="sm" class="mt-1">
                            <x-icon name="user-plus" class="w-4 h-4" />
                            <span>Create User</span>
                        </x-button>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-background border-b border-border">
                            <tr>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-xs font-medium text-ink-muted uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-xs font-medium text-ink-muted uppercase tracking-wider">Email</th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-xs font-medium text-ink-muted uppercase tracking-wider">Role</th>
                                <th scope="col" class="px-4 sm:px-6 py-3 text-xs font-medium text-ink-muted uppercase tracking-wider text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($users as $user)
                                <tr class="hover:bg-background/60 transition-colors">
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <span class="w-8 h-8 rounded-full bg-primary-container text-primary-container-text flex items-center justify-center text-xs font-semibold shrink-0" aria-hidden="true">
                                                {{ $user->initials() }}
                                            </span>
                                            <span class="text-sm font-medium text-ink">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                        <span class="font-mono text-xs text-ink-muted">{{ $user->email }}</span>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap">
                                        <x-badge :variant="$user->role->badgeVariant()">
                                            {{ $user->role->label() }}
                                        </x-badge>
                                    </td>
                                    <td class="px-4 sm:px-6 py-3.5 whitespace-nowrap text-right">
                                        <a
                                            href="{{ route('admin.users.edit', $user) }}"
                                            class="inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:text-primary-hover hover:underline focus:outline-none focus:ring-2 focus:ring-primary/40 rounded px-1.5 py-1"
                                        >
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Edit</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="px-4 sm:px-6 py-4 border-t border-border bg-background/40">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
</x-app-layout>
