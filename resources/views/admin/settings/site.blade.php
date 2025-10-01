<x-layouts.dashboard :title="__('dashboard.general_settings')">
    <div class="p-6">
        <h1 class="text-2xl font-semibold mb-4">{{ __('Site Settings') }}</h1>
        <form method="POST" action="{{ route('admin.settings.site.update') }}" enctype="multipart/form-data"
            class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Site Name') }}</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Primary Email') }}</label>
                    <input type="email" name="primary_email"
                        value="{{ old('primary_email', $settings->primary_email) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Support Email') }}</label>
                    <input type="email" name="support_email"
                        value="{{ old('support_email', $settings->support_email) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Primary Phone') }}</label>
                    <input type="text" name="primary_phone"
                        value="{{ old('primary_phone', $settings->primary_phone) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">{{ __('Secondary Phone') }}</label>
                    <input type="text" name="secondary_phone"
                        value="{{ old('secondary_phone', $settings->secondary_phone) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp', $settings->whatsapp) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Logo</label>
                    <input type="file" name="logo" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                    @if ($settings->logo_path)
                        <img src="{{ asset($settings->logo_path) }}" alt="logo" class="h-10 mt-2">
                    @endif
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Favicon</label>
                    <input type="file" name="favicon" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                    @if ($settings->favicon_path)
                        <img src="{{ asset($settings->favicon_path) }}" alt="favicon" class="h-6 mt-2">
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-1">Facebook</label>
                    <input type="url" name="facebook_url"
                        value="{{ old('facebook_url', $settings->facebook_url) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Instagram</label>
                    <input type="url" name="instagram_url"
                        value="{{ old('instagram_url', $settings->instagram_url) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Twitter/X</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings->twitter_url) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">LinkedIn</label>
                    <input type="url" name="linkedin_url"
                        value="{{ old('linkedin_url', $settings->linkedin_url) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">YouTube</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings->youtube_url) }}"
                        class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                </div>
            </div>

            <div class="border rounded-lg">
                <div class="border-b px-4 py-2 flex gap-2">
                    @foreach ($locales as $loc)
                        <button type="button" data-tab="#set-{{ $loc }}"
                            class="set-tab px-3 py-1 rounded {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100' }}">{{ strtoupper($loc) }}</button>
                    @endforeach
                </div>
                @foreach ($locales as $loc)
                    <div id="set-{{ $loc }}" class="set-pane px-4 py-4 {{ $loop->first ? '' : 'hidden' }}">
                        <label class="block text-sm font-medium mb-1">{{ __('Slogan') }}
                            ({{ strtoupper($loc) }})</label>
                        <input type="text" name="slogan[{{ $loc }}]"
                            class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"
                            value="{{ $settings->getTranslation('slogan', $loc) }}">
                        <label class="block text-sm font-medium mb-1">{{ __('Footer Text') }}
                            ({{ strtoupper($loc) }})</label>
                        <textarea name="footer_text[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="3">{{ $settings->getTranslation('footer_text', $loc) }}</textarea>
                        <label class="block text-sm font-medium mb-1">{{ __('Address') }}
                            ({{ strtoupper($loc) }})</label>
                        <textarea name="address[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="2">{{ $settings->getTranslation('address', $loc) }}</textarea>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs mb-1">Default Meta Title</label>
                                <input type="text" name="default_meta_title[{{ $loc }}]"
                                    class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"
                                    value="{{ $settings->getTranslation('default_meta_title', $loc) }}" />
                            </div>
                            <div>
                                <label class="block text-xs mb-1">Default Meta Description</label>
                                <input type="text" name="default_meta_description[{{ $loc }}]"
                                    class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"
                                    value="{{ $settings->getTranslation('default_meta_description', $loc) }}" />
                            </div>
                            <div>
                                <label class="block text-xs mb-1">Default Meta Keywords</label>
                                <input type="text" name="default_meta_keywords[{{ $loc }}]"
                                    class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200"
                                    value="{{ $settings->getTranslation('default_meta_keywords', $loc) }}" />
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Map Embed URL</label>
                <input type="url" name="map_embed_url"
                    value="{{ old('map_embed_url', $settings->map_embed_url) }}"
                    class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
            </div>

            <div class="flex justify-end">
                <button
                    class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2">{{ __('Save Settings') }}</button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.set-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.set-tab').forEach(b => b.classList.remove('bg-blue-600',
                    'text-white'));
                document.querySelectorAll('.set-tab').forEach(b => b.classList.add('bg-gray-100'));
                document.querySelectorAll('.set-pane').forEach(p => p.classList.add('hidden'));
                btn.classList.add('bg-blue-600', 'text-white');
                btn.classList.remove('bg-gray-100');
                document.querySelector(btn.getAttribute('data-tab')).classList.remove('hidden');
            });
        });
    </script>

</x-layouts.dashboard>
