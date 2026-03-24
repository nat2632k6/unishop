<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Quên mật khẩu? Không sao. Nhập email của bạn và chúng tôi sẽ gửi link đặt lại mật khẩu.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                Quay lại đăng nhập
            </a>
            
            <x-primary-button>
                Gửi link đặt lại mật khẩu
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
