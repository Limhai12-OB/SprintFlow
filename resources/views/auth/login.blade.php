<x-guest-layout title="Sign In">
    <div class="space-y-6">
        <div class="space-y-1">
            <h2 class="text-lg font-semibold tracking-tight text-ink">Sign in to your account</h2>
            <p class="text-sm text-ink-muted">Enter your email address and password to continue.</p>
        </div>

        @if (session('status'))
            <x-alert type="success">{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf

            <x-input
                name="email"
                label="Email address"
                type="email"
                autocomplete="username"
                placeholder="name@sprintflow.test"
                :required="true"
                autofocus
            />

            <x-input
                name="password"
                label="Password"
                type="password"
                autocomplete="current-password"
                placeholder="Enter your password"
                :required="true"
            />

            <div class="flex items-center justify-between gap-2">
                <label for="remember" class="inline-flex items-center gap-2 text-sm text-ink-muted cursor-pointer select-none">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-border text-primary focus:ring-primary/30"
                    >
                    <span>Remember me</span>
                </label>
            </div>

            <x-button type="submit" class="w-full">
                Sign in
            </x-button>
        </form>
    </div>
</x-guest-layout>
