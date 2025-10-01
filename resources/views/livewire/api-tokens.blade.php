<section class="w-full">

    <x-settings.layout :heading="__('API Tokens')" :subheading="__('Manage your API tokens for external applications')">
        <!-- Create New Token Form -->
        <div class="mb-8 p-6 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">{{ __('Create New Token') }}</h3>

            <form wire:submit="createToken" class="space-y-4">
                <div>
                    <flux:input wire:model="tokenName" :label="__('Token Name')" type="text" required autofocus
                        placeholder="e.g., My Mobile App" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        {{ __('Permissions') }}
                    </label>
                    <div class="space-y-2">
                        @foreach ($availableAbilities as $ability => $description)
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="abilities" value="{{ $ability }}"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">{{ $description }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <flux:input wire:model="expiresAt" :label="__('Expires At (Optional)')" type="datetime-local"
                        placeholder="Leave empty for no expiration" />
                </div>

                <div class="flex items-center gap-4">
                    <flux:button variant="primary" type="submit" class="w-full">
                        {{ __('Create Token') }}
                    </flux:button>
                </div>
            </form>
        </div>

        <!-- New Token Display -->
        @if (session('new_token'))
            <div
                class="mb-8 p-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <h3 class="text-lg font-medium text-green-900 dark:text-green-100 mb-4">
                    {{ __('Token Created Successfully!') }}
                </h3>
                <p class="text-sm text-green-700 dark:text-green-300 mb-4">
                    {{ __('Please copy your token now. You won\'t be able to see it again!') }}
                </p>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-green-900 dark:text-green-100 mb-2">
                        {{ __('Token Name') }}
                    </label>
                    <input type="text" value="{{ session('token_name') }}"
                        class="w-full px-3 py-2 border border-green-300 dark:border-green-700 rounded-md bg-green-50 dark:bg-green-900/20 text-green-900 dark:text-green-100">
                </div>

                                    <div class="mb-4">
                        <label class="block text-sm font-medium text-green-900 dark:text-green-100 mb-2">
                            {{ __('API Token') }}
                        </label>
                                                <div class="flex" x-data="{
                            copied: false,
                            copyToken() {
                                const input = document.getElementById('token-display');
                                if (!input) return;

                                input.focus();
                                input.select();

                                if (navigator.clipboard && window.isSecureContext) {
                                    navigator.clipboard.writeText(input.value)
                                        .then(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2000);
                                        })
                                        .catch(() => {
                                            this.copied = true;
                                            setTimeout(() => this.copied = false, 2000);
                                        });
                                } else {
                                    const successful = document.execCommand('copy');
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 2000);
                                }
                            }
                        }">
                            <input type="text" value="{{ session('new_token') }}" id="token-display"
                                class="flex-1 px-3 py-2 border border-green-300 dark:border-green-700 rounded-l-md bg-green-50 dark:bg-green-900/20 text-green-900 dark:text-green-100 font-mono text-sm"
                                style="user-select: text;" readonly>
                            <button type="button"
                                x-on:click="copyToken()"
                                :class="copied ? 'bg-green-700' : 'bg-green-600 hover:bg-green-700'"
                                class="px-4 py-2 text-white rounded-r-md text-sm font-medium transition-colors duration-200">
                                <span x-text="copied ? '{{ __('Copied!') }}' : '{{ __('Copy') }}'"></span>
                            </button>
                        </div>
                        <div x-show="copied" x-transition class="mt-2">
                            <p class="text-sm text-green-600 dark:text-green-400">
                                {{ __('Token copied to clipboard!') }}
                            </p>
                        </div>
                    </div>

                <div class="text-xs text-green-600 dark:text-green-400">
                    <p class="mb-2"><strong>{{ __('Usage Example:') }}</strong></p>
                    <code class="block bg-green-100 dark:bg-green-900/30 p-2 rounded">
                        curl -H "Authorization: Bearer {{ session('new_token') }}" {{ url('/api/user') }}
                    </code>
                </div>
            </div>
        @endif

        <!-- Existing Tokens List -->
        <div class="space-y-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ __('Your API Tokens') }}</h3>

            @if (count($tokens) > 0)
                <div class="space-y-4">
                    @foreach ($tokens as $token)
                        <div
                            class="p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        {{ $token['name'] }}
                                    </h4>
                                    <div
                                        class="mt-1 flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                                        <span>{{ __('Created:') }}
                                            {{ \Carbon\Carbon::parse($token['created_at'])->format('M j, Y g:i A') }}</span>
                                        @if ($token['last_used_at'])
                                            <span>{{ __('Last used:') }}
                                                {{ \Carbon\Carbon::parse($token['last_used_at'])->format('M j, Y g:i A') }}</span>
                                        @endif
                                        @if ($token['expires_at'])
                                            <span class="text-orange-600 dark:text-orange-400">
                                                {{ __('Expires:') }}
                                                {{ \Carbon\Carbon::parse($token['expires_at'])->format('M j, Y g:i A') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <flux:button variant="danger" size="sm"
                                        wire:click="deleteToken({{ $token['id'] }})"
                                        wire:confirm="{{ __('Are you sure you want to delete this token?') }}">
                                        {{ __('Delete') }}
                                    </flux:button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="text-gray-400 dark:text-gray-500">
                        <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        <p class="text-sm">{{ __('No API tokens found.') }}</p>
                        <p class="text-xs mt-1">{{ __('Create your first token above to get started.') }}</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Success/Error Messages -->
        @if (session('message'))
            <div
                class="mt-4 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <p class="text-sm text-green-700 dark:text-green-300">{{ session('message') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <p class="text-sm text-red-700 dark:text-red-300">{{ session('error') }}</p>
            </div>
        @endif
    </x-settings.layout>
</section>


