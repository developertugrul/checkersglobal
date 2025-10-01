<x-layouts.dashboard :title="__('dashboard.create')">

<div class="p-6">
	<h1 class="text-2xl font-semibold mb-4">{{ __('Create Page') }}</h1>
    <form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" class="space-y-6">
		@csrf
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium mb-1">Slug</label>
				<input type="text" name="slug" value="{{ old('slug') }}" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
			</div>
			<div class="flex items-center gap-2">
				<input type="hidden" name="is_published" value="0">
				<input type="checkbox" name="is_published" id="is_published" value="1" class="rounded border-gray-300" checked>
				<label for="is_published" class="text-sm">{{ __('Published') }}</label>
			</div>
            <div>
                <label class="block text-sm font-medium mb-1">Canonical URL</label>
				<input type="url" name="canonical_url" value="{{ old('canonical_url') }}" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Meta Image</label>
				<input type="file" name="meta_image" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP, SVG. Max 4MB.</p>
            </div>
		</div>

		<div class="border rounded-lg">
			<div class="border-b px-4 py-2 flex gap-2">
				@foreach($locales as $loc)
					<button type="button" data-tab="#tab-{{ $loc }}" class="tab-btn px-3 py-1 rounded {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100' }}">{{ strtoupper($loc) }}</button>
				@endforeach
			</div>
			@foreach($locales as $loc)
			<div id="tab-{{ $loc }}" class="tab-pane px-4 py-4 {{ $loop->first ? '' : 'hidden' }}">
				<label class="block text-sm font-medium mb-1">{{ __('Title') }} ({{ strtoupper($loc) }})</label>
				<input type="text" name="title[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" required>
				<label class="block text-sm font-medium mb-1">{{ __('Excerpt') }} ({{ strtoupper($loc) }})</label>
				<textarea name="excerpt[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="2"></textarea>
				<label class="block text-sm font-medium mb-1">{{ __('Content') }} ({{ strtoupper($loc) }})</label>
				<textarea name="content[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="6"></textarea>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
					<div>
						<label class="block text-xs mb-1">Meta Title</label>
						<input type="text" name="meta_title[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
					</div>
					<div>
						<label class="block text-xs mb-1">Meta Description</label>
						<input type="text" name="meta_description[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
					</div>
					<div>
						<label class="block text-xs mb-1">Meta Keywords</label>
						<input type="text" name="meta_keywords[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
					</div>
				</div>
			</div>
			@endforeach
		</div>

		<div class="flex justify-end">
			<button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2">{{ __('Save') }}</button>
		</div>
	</form>
</div>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
	btn.addEventListener('click', () => {
		document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('bg-blue-600','text-white'));
		document.querySelectorAll('.tab-btn').forEach(b => b.classList.add('bg-gray-100'));
		document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
		btn.classList.add('bg-blue-600','text-white');
		btn.classList.remove('bg-gray-100');
		document.querySelector(btn.getAttribute('data-tab')).classList.remove('hidden');
	});
});
</script>
</x-layouts.dashboard>
