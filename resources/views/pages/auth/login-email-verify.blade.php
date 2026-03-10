<x-layouts::auth :title="__('Enter login code')">
    <div class="flex flex-col gap-6 mt-10">
        {{-- <x-auth-header
            :title="__('Check your email')"
            :description="__('We have sent a one-time login code to :email. Enter it below to continue.', ['email' => $email])"
        /> --}}

        <form method="POST" action="{{ route('login.email.verify.store') }}">
            @csrf

            <div class="space-y-5 text-center">
                <div class="flex items-center justify-center my-5">
                    <flux:otp
                        length="6"
                        name="code"
                        label="OTP Code"
                        label:sr-only
                        class="mx-auto"
                    />
                </div>

                @error('code')
                    <flux:text color="red">
                        {{ $message }}
                    </flux:text>
                @enderror

                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full"
                >
                    {{ __('Continue') }}
                </flux:button>
            </div>
        </form>

        <div class="mt-5 space-x-0.5 text-sm leading-5 text-center">
            <span class="opacity-50">{{ __('Didn\'t receive the code?') }}</span>
            <div class="inline font-medium underline cursor-pointer opacity-80">
                <a href="{{ route('login.email') }}">{{ __('Send a new code') }}</a>
            </div>
        </div>
    </div>
</x-layouts::auth>

