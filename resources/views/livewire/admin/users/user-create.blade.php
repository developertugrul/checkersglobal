<div class="p-6 bg-white rounded-lg shadow-sm">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ __('Create User') }}</h2>
            <p class="text-gray-600 mt-1">{{ __('Add a new user to the system') }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            {{ __('Back to Users') }}
        </a>
    </div>

    <!-- Form -->
    <form wire:submit="saveUser" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Information -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Basic Information') }}</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Full Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="name"
                                   type="text"
                                   id="name"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror"
                                   placeholder="{{ __('Enter full name') }}">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Email Address') }} <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="email"
                                   type="email"
                                   id="email"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                                   placeholder="{{ __('Enter email address') }}">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Username') }}
                            </label>
                            <input wire:model="username"
                                   type="text"
                                   id="username"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('username') border-red-500 @enderror"
                                   placeholder="{{ __('Enter username (optional)') }}">
                            @error('username')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Password') }}</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Password') }} <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="password"
                                   type="password"
                                   id="password"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('password') border-red-500 @enderror"
                                   placeholder="{{ __('Enter password') }}">
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Confirm Password') }} <span class="text-red-500">*</span>
                            </label>
                            <input wire:model="password_confirmation"
                                   type="password"
                                   id="password_confirmation"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="{{ __('Confirm password') }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Settings -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('User Settings') }}</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="userType" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('User Type') }} <span class="text-red-500">*</span>
                            </label>
                            <select wire:model="userType"
                                    id="userType"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('userType') border-red-500 @enderror">
                                <option value="">{{ __('Select user type') }}</option>
                                <option value="admin">{{ __('Admin') }}</option>
                                <option value="agency">{{ __('Agency') }}</option>
                                <option value="provider">{{ __('Provider') }}</option>
                                <option value="customer">{{ __('Customer') }}</option>
                            </select>
                            @error('userType')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="agencyId" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Agency') }}
                            </label>
                            <select wire:model="agencyId"
                                    id="agencyId"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('agencyId') border-red-500 @enderror">
                                <option value="">{{ __('Select agency (optional)') }}</option>
                                <!-- Agency options will be loaded dynamically -->
                            </select>
                            @error('agencyId')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="taxiProviderId" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Taxi Provider') }}
                            </label>
                            <select wire:model="taxiProviderId"
                                    id="taxiProviderId"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('taxiProviderId') border-red-500 @enderror">
                                <option value="">{{ __('Select taxi provider (optional)') }}</option>
                                <!-- Taxi provider options will be loaded dynamically -->
                            </select>
                            @error('taxiProviderId')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="topUserId" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('Referred By') }}
                            </label>
                            <select wire:model="topUserId"
                                    id="topUserId"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 @error('topUserId') border-red-500 @enderror">
                                <option value="">{{ __('Select referring user (optional)') }}</option>
                                <!-- User options will be loaded dynamically -->
                            </select>
                            @error('topUserId')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Permissions -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Permissions') }}</h3>

                    <div class="space-y-4">
                        <div class="flex items-center">
                            <input wire:model="isActive"
                                   type="checkbox"
                                   id="isActive"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="isActive" class="ml-2 block text-sm text-gray-900">
                                {{ __('Active User') }}
                            </label>
                        </div>

                        <div class="flex items-center">
                            <input wire:model="isAdmin"
                                   type="checkbox"
                                   id="isAdmin"
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="isAdmin" class="ml-2 block text-sm text-gray-900">
                                {{ __('Admin Privileges') }}
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                {{ __('Cancel') }}
            </a>
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <svg wire:loading wire:target="saveUser" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                {{ __('Create User') }}
            </button>
        </div>
    </form>
</div>
