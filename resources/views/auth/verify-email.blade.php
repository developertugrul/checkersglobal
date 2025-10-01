<x-layout.frontend.landing-layout>
    <div class="container my-24 mx-auto grid items-center justify-center gap-6">
        <div class="flex flex-col gap-6 rounded-xl bg-white p-8 shadow-md">
            <p class="text-center text-gray-700">
                {{ __('auth.verify_email_message') }}
            </p>

            @if (session('status') == 'verification-link-sent')
                <p class="text-center font-medium text-green-600">
                    {{ __('auth.verification_link_sent') }}
                </p>
            @endif

            <div class="flex flex-col items-center justify-between space-y-3">
                <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                    @csrf
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded">
                        {{ __('auth.resend_verification_email') }}
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-gray-600 hover:text-gray-800">
                        {{ __('auth.log_out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout.frontend.landing-layout>

