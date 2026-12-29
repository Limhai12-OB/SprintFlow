<x-app-layout title="Dashboard">
    <div class="space-y-6">
        {{-- Welcome Banner --}}
        <section class="bg-surface border border-border rounded-xl p-6 shadow-card">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-semibold tracking-tight text-ink">
                            Welcome, {{ $user->name }}
                        </h2>
                        <x-badge :variant="$user->role->badgeVariant()">
                            {{ $user->role->label() }}
                        </x-badge>
                    </div>
                    <p class="text-sm text-ink-muted">
                        Your SprintFlow workspace shell is ready. Project, backlog, board, and sprint features will appear here as each ticket is completed.
                    </p>
                </div>
                <div class="text-xs text-ink-muted sm:text-right shrink-0">
                    <p>Timezone</p>
                    <p class="font-mono font-medium text-ink mt-0.5">{{ config('app.timezone') }}</p>
                </div>
            </div>
        </section>

        {{-- Account & Role Foundation Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Account Summary --}}
            <section class="bg-surface border border-border rounded-xl p-6 shadow-card space-y-4">
                <div class="flex items-center gap-2.5">
                    <x-icon name="shield" class="w-4 h-4 text-primary" />
                    <h3 class="text-base font-semibold text-ink">Account details</h3>
                </div>

                <dl class="divide-y divide-border text-sm">
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <dt class="text-ink-muted">Full name</dt>
                        <dd class="font-medium text-ink text-right">{{ $user->name }}</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <dt class="text-ink-muted">Email</dt>
                        <dd class="font-mono text-xs text-ink text-right break-all">{{ $user->email }}</dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <dt class="text-ink-muted">Global role</dt>
                        <dd>
                            <x-badge :variant="$user->role->badgeVariant()">
                                {{ $user->role->label() }}
                            </x-badge>
                        </dd>
                    </div>
                    <div class="py-2.5 flex items-center justify-between gap-4">
                        <dt class="text-ink-muted">Role identifier</dt>
                        <dd class="font-mono text-xs text-ink">{{ $user->role->value }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Role Authorization Preview --}}
            <section class="bg-surface border border-border rounded-xl p-6 shadow-card space-y-4">
                <div class="flex items-center gap-2.5">
                    <x-icon name="lock" class="w-4 h-4 text-primary" />
                    <h3 class="text-base font-semibold text-ink">Global access level</h3>
                </div>
                <p class="text-sm text-ink-muted">
                    Server-side authorization is enforced with Laravel Gates and Policies. Project-specific access will be added when projects and memberships are implemented.
                </p>

                <ul class="space-y-2.5 text-sm">
                    <li class="flex items-center justify-between gap-3 py-1.5 border-b border-border">
                        <span class="text-ink">Manage user accounts <span class="font-mono text-xs text-ink-muted">(SF-007)</span></span>
                        @can('manage-users')
                            <x-badge variant="success">Allowed</x-badge>
                        @else
                            <x-badge variant="neutral">Restricted</x-badge>
                        @endcan
                    </li>
                    <li class="flex items-center justify-between gap-3 py-1.5 border-b border-border">
                        <span class="text-ink">View all projects <span class="font-mono text-xs text-ink-muted">(SF-008)</span></span>
                        @can('view-all-projects')
                            <x-badge variant="success">Allowed</x-badge>
                        @else
                            <x-badge variant="neutral">Assigned only</x-badge>
                        @endcan
                    </li>
                    <li class="flex items-center justify-between gap-3 py-1.5">
                        <span class="text-ink">Create projects &amp; sprints <span class="font-mono text-xs text-ink-muted">(SF-009 / SF-017)</span></span>
                        @can('create-projects')
                            <x-badge variant="success">Allowed</x-badge>
                        @else
                            <x-badge variant="neutral">Restricted</x-badge>
                        @endcan
                    </li>
                </ul>
            </section>
        </div>

        {{-- Modules Overview (No fake metrics or broken links) --}}
        <section class="bg-surface border border-border rounded-xl p-6 shadow-card space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-semibold text-ink">SprintFlow modules</h3>
                    <p class="text-sm text-ink-muted mt-0.5">Authentication and admin account tools are active. Project, backlog, board, and sprint modules are planned next.</p>
                </div>
                <x-badge variant="neutral" class="font-mono self-start sm:self-auto">SF-007 baseline</x-badge>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([
                    ['name' => 'Admin Users', 'ticket' => 'SF-007', 'icon' => 'users', 'note' => 'Role assignment & accounts', 'available' => true],
                    ['name' => 'Projects', 'ticket' => 'SF-008–009', 'icon' => 'folder-kanban', 'note' => 'Profiles & memberships', 'available' => false],
                    ['name' => 'Backlog', 'ticket' => 'SF-011–013', 'icon' => 'list-todo', 'note' => 'Epics, stories & ordering', 'available' => false],
                    ['name' => 'Kanban Board', 'ticket' => 'SF-014–015', 'icon' => 'kanban', 'note' => 'WIP limits & history', 'available' => false],
                    ['name' => 'Sprints', 'ticket' => 'SF-016–018', 'icon' => 'repeat', 'note' => 'Planning & snapshots', 'available' => false],
                    ['name' => 'Bug Reports', 'ticket' => 'SF-019–020', 'icon' => 'bug', 'note' => 'Triage & notifications', 'available' => false],
                    ['name' => 'Attention Feed', 'ticket' => 'SF-021', 'icon' => 'alert-triangle', 'note' => 'Blocked, WIP & S1 alerts', 'available' => false],
                    ['name' => 'Time Logging', 'ticket' => 'SF-022–023', 'icon' => 'clock', 'note' => 'Logged vs. estimated', 'available' => false],
                ] as $item)
                    <div class="rounded-lg border border-border bg-background/60 p-4 flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <x-icon :name="$item['icon']" class="w-4 h-4 {{ $item['available'] ? 'text-primary' : 'text-ink-muted' }}" />
                            <span class="font-mono text-[11px] text-ink-muted">{{ $item['ticket'] }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-ink">{{ $item['name'] }}</p>
                            <p class="text-xs text-ink-muted mt-0.5">{{ $item['note'] }}</p>
                        </div>
                        @if ($item['available'])
                            @can('viewAny', \App\Models\User::class)
                                <a href="{{ route('admin.users.index') }}" class="text-[11px] font-medium text-primary hover:underline mt-auto pt-1">
                                    Available — manage users
                                </a>
                            @else
                                <span class="text-[11px] font-medium text-ink-muted mt-auto pt-1">Available (Admin only)</span>
                            @endcan
                        @else
                            <span class="text-[11px] font-medium text-ink-muted mt-auto pt-1">Not yet available</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>
