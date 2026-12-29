@php
    $currentUser = auth()->user();

    $plannedModules = [
        ['label' => 'Projects', 'icon' => 'folder-kanban', 'ticket' => 'SF-009'],
        ['label' => 'Backlog', 'icon' => 'list-todo', 'ticket' => 'SF-012'],
        ['label' => 'Kanban Board', 'icon' => 'kanban', 'ticket' => 'SF-015'],
        ['label' => 'Sprints', 'icon' => 'repeat', 'ticket' => 'SF-017'],
        ['label' => 'Bug Reports', 'icon' => 'bug', 'ticket' => 'SF-020'],
        ['label' => 'Attention Feed', 'icon' => 'alert-triangle', 'ticket' => 'SF-021'],
        ['label' => 'Time Logs', 'icon' => 'clock', 'ticket' => 'SF-023'],
        ['label' => 'Notifications', 'icon' => 'bell', 'ticket' => 'SF-020'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title }} — {{ config('app.name', 'SprintFlow') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-background text-ink font-sans antialiased">
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white">
            Skip to content
        </a>

        <div class="min-h-screen flex">
            {{-- Mobile drawer backdrop --}}
            <div data-sidebar-backdrop class="fixed inset-0 z-30 hidden bg-ink/40 lg:hidden" aria-hidden="true"></div>

            {{-- Shared Responsive Sidebar --}}
            <aside
                data-sidebar-panel
                aria-label="Primary navigation"
                class="fixed inset-y-0 left-0 z-40 w-60 -translate-x-full bg-surface border-r border-border flex flex-col justify-between transition-transform duration-200 ease-out lg:static lg:translate-x-0 lg:shrink-0"
            >
                <div class="flex flex-col gap-5 p-4 overflow-y-auto">
                    {{-- Brand header --}}
                    <div class="flex items-center justify-between px-2 pt-1">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 focus:outline-none focus:ring-2 focus:ring-primary/40 rounded-lg">
                            <x-brand-logo size="sm" />
                            <span class="text-base font-semibold tracking-tight text-ink">SprintFlow</span>
                        </a>
                        <button
                            type="button"
                            data-sidebar-close
                            aria-label="Close navigation menu"
                            class="lg:hidden p-1.5 rounded-lg text-ink-muted hover:bg-surface-muted hover:text-ink cursor-pointer"
                        >
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>

                    {{-- Active implemented navigation --}}
                    <nav aria-label="Main" class="flex flex-col gap-1">
                        <a
                            href="{{ route('dashboard') }}"
                            @if (request()->routeIs('dashboard')) aria-current="page" @endif
                            class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary-container text-primary-container-text' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                        >
                            <x-icon name="layout-dashboard" class="w-4 h-4 shrink-0" />
                            <span>Dashboard</span>
                        </a>
                    </nav>

                    {{-- Planned workspace destinations (non-interactive until implemented) --}}
                    <div class="border-t border-border pt-4 flex flex-col gap-2">
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                            Workspace Modules
                        </p>
                        <div class="flex flex-col gap-0.5" aria-label="Upcoming modules">
                            @foreach ($plannedModules as $module)
                                <span
                                    aria-disabled="true"
                                    title="Planned in {{ $module['ticket'] }}"
                                    class="flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-sm text-ink-muted/70 cursor-not-allowed select-none"
                                >
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <x-icon :name="$module['icon']" class="w-4 h-4 shrink-0" />
                                        <span class="truncate">{{ $module['label'] }}</span>
                                    </span>
                                    <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-surface-muted text-ink-muted shrink-0">Soon</span>
                                </span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Admin-only navigation --}}
                    @can('viewAny', \App\Models\User::class)
                        <div class="border-t border-border pt-4 flex flex-col gap-2">
                            <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                                Administration
                            </p>
                            <nav aria-label="Administration" class="flex flex-col gap-1">
                                <a
                                    href="{{ route('admin.users.index') }}"
                                    @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary-container text-primary-container-text' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                                >
                                    <x-icon name="users" class="w-4 h-4 shrink-0" />
                                    <span class="truncate">User Management</span>
                                </a>
                            </nav>
                        </div>
                    @endcan
                </div>

                {{-- Sidebar User Summary & Logout --}}
                <div class="p-4 border-t border-border flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-primary-container text-primary-container-text flex items-center justify-center text-xs font-semibold shrink-0" aria-hidden="true">
                            {{ $currentUser->initials() }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink truncate">{{ $currentUser->name }}</p>
                            <p class="text-xs text-ink-muted truncate">{{ $currentUser->role->label() }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button
                            type="submit"
                            aria-label="Log out"
                            title="Log out"
                            class="p-2 rounded-lg text-ink-muted hover:bg-danger-bg hover:text-danger transition-colors cursor-pointer"
                        >
                            <x-icon name="log-out" class="w-4 h-4" />
                        </button>
                    </form>
                </div>
            </aside>

            {{-- Main Content Shell --}}
            <div class="flex-1 flex flex-col min-w-0">
                <header class="h-16 bg-surface border-b border-border px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
                    <div class="flex items-center gap-3 min-w-0">
                        <button
                            type="button"
                            data-sidebar-open
                            aria-label="Open navigation menu"
                            aria-expanded="false"
                            class="lg:hidden p-2 -ml-2 rounded-lg text-ink-muted hover:bg-surface-muted hover:text-ink cursor-pointer"
                        >
                            <x-icon name="menu" class="w-5 h-5" />
                        </button>
                        <h1 class="text-lg font-semibold tracking-tight text-ink truncate">{{ $title }}</h1>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <x-badge :variant="$currentUser->role->badgeVariant()" class="hidden sm:inline-flex">
                            Role: {{ $currentUser->role->label() }}
                        </x-badge>

                        <div class="hidden md:flex items-center gap-2 pl-2">
                            <span class="w-7 h-7 rounded-full bg-primary text-white flex items-center justify-center text-xs font-semibold" aria-hidden="true">
                                {{ $currentUser->initials() }}
                            </span>
                            <span class="text-sm font-medium text-ink max-w-40 truncate">{{ $currentUser->name }}</span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button type="submit" variant="secondary" size="sm">
                                <x-icon name="log-out" class="w-4 h-4" />
                                <span class="hidden sm:inline">Log out</span>
                            </x-button>
                        </form>
                    </div>
                </header>

                <main id="main-content" class="flex-1 p-4 sm:p-6 lg:p-8 w-full max-w-7xl mx-auto space-y-6">
                    @if (session('status'))
                        <x-alert type="info">{{ session('status') }}</x-alert>
                    @endif

                    @if (session('success'))
                        <x-alert type="success">{{ session('success') }}</x-alert>
                    @endif

                    @if (session('warning'))
                        <x-alert type="warning">{{ session('warning') }}</x-alert>
                    @endif

                    @if (session('error'))
                        <x-alert type="error">{{ session('error') }}</x-alert>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
