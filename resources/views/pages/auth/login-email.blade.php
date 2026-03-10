<x-layouts::auth :title="__('Log in with email code')">
    <div class="flex flex-col gap-6 mt-10">
        {{-- <x-auth-header
            :title="__('Log in with password and code')"
            :description="__('Enter your email and password. We will send a one-time code to your email to complete the login.')"
        /> --}}

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.email.store') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <flux:input
                name="password"
                :label="__('Password')"
                type="password"
                required
                autocomplete="current-password"
                :placeholder="__('Password')"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">
                    {{ __('Continue') }}
                </flux:button>
            </div>

    
    
   


        </form>

        {{-- <div class="space-x-1 text-sm text-center rtl:space-x-reverse text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Prefer regular login?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Log in with password only') }}</flux:link>
        </div> --}}

        <div class="flex justify-end text-sm text-zinc-600 dark:text-zinc-400">
            <flux:link :href="route('password.request')" wire:navigate>{{ __('Forgot password?') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
