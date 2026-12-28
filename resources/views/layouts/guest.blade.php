<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' — '.config('app.name', 'SprintFlow') : config('app.name', 'SprintFlow') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-background text-ink font-sans antialiased">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-12">
            <main class="w-full max-w-md flex flex-col gap-6">
                <div class="flex flex-col items-center gap-3 text-center">
                    <x-brand-logo size="md" />
                    <div>
                        <h1 class="text-2xl font-semibold tracking-tight text-ink">SprintFlow</h1>
                        <p class="text-sm text-ink-muted mt-1">Lightweight project management for student engineering teams</p>
                    </div>
                </div>

                <div class="bg-surface border border-border rounded-xl p-6 sm:p-8 shadow-card">
                    {{ $slot }}
                </div>

                <p class="text-center text-xs text-ink-muted">
                    {{ config('app.name', 'SprintFlow') }} &middot; Accounts are managed by your workspace administrator.
                </p>
            </main>
        </div>
    </body>
</html>
