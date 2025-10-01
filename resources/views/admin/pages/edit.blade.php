<x-layouts.dashboard :title="__('dashboard.edit')">

<div class="p-6">
	<div class="flex items-center justify-between mb-4">
		<h1 class="text-2xl font-semibold">{{ __('Edit Page') }}</h1>
		<a href="{{ route('admin.pages.index') }}" class="text-gray-700 hover:underline">{{ __('Back') }}</a>
	</div>
    <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="space-y-6">
		@csrf
		@method('PUT')
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<div>
				<label class="block text-sm font-medium mb-1">Slug</label>
				<input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
			</div>
			<div class="flex items-center gap-2">
				<input type="hidden" name="is_published" value="0">
				<input type="checkbox" name="is_published" id="is_published" value="1" class="rounded border-gray-300" {{ $page->is_published ? 'checked' : '' }}>
				<label for="is_published" class="text-sm">{{ __('Published') }}</label>
			</div>
			<div>
                <label class="block text-sm font-medium mb-1">Canonical URL</label>
				<input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Meta Image</label>
				<input type="file" name="meta_image" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" />
                @if($page->meta_image)
                    <img src="{{ asset($page->meta_image) }}" alt="meta image" class="h-10 mt-2">
                @endif
                <p class="text-xs text-gray-500 mt-1">JPG, PNG, WEBP, SVG. Max 4MB.</p>
            </div>
		</div>

		<div class="border rounded-lg">
			<div class="border-b px-4 py-2 flex flex-wrap items-center gap-2">
				@foreach($locales as $loc)
					<button type="button" data-tab="#tab-{{ $loc }}" class="tab-btn px-3 py-1 rounded {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100' }}">{{ strtoupper($loc) }}</button>
				@endforeach
				<div class="ml-auto flex items-center gap-2">
					<span class="text-xs text-gray-500">Legal Preset:</span>
					<select id="legal-preset-selector" class="rounded border-gray-300 text-xs">
						<option value="">--</option>
						<option value='{"title":"Terms and Conditions","excerpt":"Standard terms overview.","content":"<h2>1. Introduction</h2><p>Lorem ipsum dolor sit amet...</p><h2>2. Use of Service</h2><p>Consectetur adipiscing elit...</p>","meta_title":"Terms - Checkers","meta_description":"Read our Terms and Conditions","meta_keywords":"terms, conditions"}'>Terms & Conditions</option>
						<option value='{"title":"Privacy Policy","excerpt":"How we handle your data.","content":"<h2>What we collect</h2><p>Lorem ipsum...</p><h2>How we use</h2><p>Dolor sit amet...</p>","meta_title":"Privacy - Checkers","meta_description":"Read our Privacy Policy","meta_keywords":"privacy, data"}'>Privacy Policy</option>
						<option value='{"title":"Cookie Policy","excerpt":"Cookies we use and why.","content":"<h2>Cookies</h2><p>Lorem ipsum dolor sit amet...</p>","meta_title":"Cookie Policy - Checkers","meta_description":"Cookies we use","meta_keywords":"cookies, policy"}'>Cookie Policy</option>
						<option value='{"title":"Refund Policy","excerpt":"When and how refunds apply.","content":"<h2>Eligibility</h2><p>Lorem ipsum...</p><h2>Process</h2><p>Dolor sit amet...</p>","meta_title":"Refund Policy - Checkers","meta_description":"Refund terms","meta_keywords":"refund, policy"}'>Refund Policy</option>
					</select>
				</div>
			</div>
			@foreach($locales as $loc)
			<div id="tab-{{ $loc }}" class="tab-pane px-4 py-4 {{ $loop->first ? '' : 'hidden' }}">
				<label class="block text-sm font-medium mb-1">{{ __('Title') }} ({{ strtoupper($loc) }})</label>
				<input type="text" name="title[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $page->getTranslation('title', $loc) }}" required>
				<label class="block text-sm font-medium mb-1">{{ __('Excerpt') }} ({{ strtoupper($loc) }})</label>
				<textarea name="excerpt[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="2">{{ $page->getTranslation('excerpt', $loc) }}</textarea>
				<label class="block text-sm font-medium mb-1">{{ __('Content') }} ({{ strtoupper($loc) }})</label>
				<textarea name="content[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="6">{{ $page->getTranslation('content', $loc) }}</textarea>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
					<div>
						<label class="block text-xs mb-1">Meta Title</label>
						<input type="text" name="meta_title[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $page->getTranslation('meta_title', $loc) }}" />
					</div>
					<div>
						<label class="block text-xs mb-1">Meta Description</label>
						<input type="text" name="meta_description[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $page->getTranslation('meta_description', $loc) }}" />
					</div>
					<div>
						<label class="block text-xs mb-1">Meta Keywords</label>
						<input type="text" name="meta_keywords[{{ $loc }}]" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $page->getTranslation('meta_keywords', $loc) }}" />
					</div>
				</div>
			</div>
			@endforeach
		</div>

		<div class="flex justify-end">
			<button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2">{{ __('Save Changes') }}</button>
		</div>
	</form>

	{{-- Page blocks --}}
	<div class="mt-10">
		<h2 class="text-xl font-semibold mb-3">{{ __('Page Sections') }}</h2>
		<form method="POST" action="{{ route('admin.pages.details.store', $page) }}" class="border rounded p-4 space-y-3">
			@csrf
			<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
				<div>
					<label class="block text-xs mb-1">Section Key</label>
					<input type="text" name="section_key" class="w-full rounded border-gray-300" placeholder="hero, faq, features..." required>
				</div>
				<div>
					<label class="block text-xs mb-1">Position</label>
					<input type="number" name="position" class="w-full rounded border-gray-300" value="0">
				</div>
				<div class="flex items-center gap-2 mt-6">
					<input type="hidden" name="is_active" value="0">
					<input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" checked>
					<span class="text-sm">{{ __('Active') }}</span>
				</div>
			</div>

			<div class="border rounded-lg mt-3">
				<div class="border-b px-4 py-2 flex flex-wrap items-center gap-2">
					@foreach($locales as $loc)
						<button type="button" data-tab="#block-{{ $loc }}" class="block-tab px-3 py-1 rounded {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100' }}">{{ strtoupper($loc) }}</button>
					@endforeach
					<div class="ml-auto flex items-center gap-2">
						<span class="text-xs text-gray-500">Presets:</span>
						<select id="preset-selector" class="rounded border-gray-300 text-xs">
							<option value="">--</option>
							<option value='{"section_key":"features","title":"Features","content":"","media":[{"icon":"icons/handshake.svg","title":"Lorem","desc":"Ipsum"}] }'>Features</option>
							<option value='{"section_key":"commission","title":"Commission","content":"10%\nWeekly\nProtection","media":[] }'>Commission</option>
							<option value='{"section_key":"faqs","title":"FAQs","content":"","media":[{"q":"Question?","a":"Answer."}] }'>FAQs</option>
							<option value='{"section_key":"testimonials","title":"Testimonials","content":"","media":[{"name":"John","role":"CEO","quote":"Great!","avatar":"images/user.jpg"}] }'>Testimonials</option>
							<option value='{"section_key":"logos","title":"Our Partners","content":"","media":[{"logo":"images/logo1.png","url":"https://example.com"}]}'>Logos</option>
						</select>
					</div>
				</div>
				@foreach($locales as $loc)
				<div id="block-{{ $loc }}" class="block-pane px-4 py-4 {{ $loop->first ? '' : 'hidden' }}">
					<label class="block text-sm font-medium mb-1">{{ __('Title') }} ({{ strtoupper($loc) }})</label>
					<input type="text" name="title[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3">
					<label class="block text-sm font-medium mb-1">{{ __('Content') }} ({{ strtoupper($loc) }})</label>
					<textarea name="content[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3" rows="4"></textarea>
					<label class="block text-sm font-medium mb-1">Media JSON ({{ strtoupper($loc) }})</label>
					<textarea name="media[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3" rows="3" placeholder='[{"icon":"icons/handshake.svg","title":"...","desc":"..."}]'></textarea>
				</div>
				@endforeach
			</div>

			<div class="flex justify-end mt-3">
				<button class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-6 py-2">{{ __('Add Section') }}</button>
			</div>
		</form>

		<div class="mt-6">
			@foreach($page->details->sortBy('position') as $detail)
				<div class="p-4 border rounded mb-3">
					<div class="flex items-center justify-between">
						<div>
							<span class="text-xs text-gray-500">{{ $detail->section_key }}</span>
							<span class="ml-2 text-xs px-2 py-0.5 rounded {{ $detail->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $detail->is_active ? __('Active') : __('Passive') }}</span>
						</div>
						<div class="text-sm text-gray-500">#{{ $detail->position }}</div>
					</div>
					<form method="POST" action="{{ route('admin.pages.details.update', $detail) }}" class="mt-3 space-y-3">
						@csrf
						@method('PUT')
						<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
							<div>
								<label class="block text-xs mb-1">Section Key</label>
					<input type="text" name="section_key" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $detail->section_key }}">
							</div>
							<div>
								<label class="block text-xs mb-1">Position</label>
					<input type="number" name="position" class="w-full rounded border-gray-300 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $detail->position }}">
							</div>
					<div class="flex items-center gap-2 mt-6">
						<input type="hidden" name="is_active" value="0">
						<input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" {{ $detail->is_active ? 'checked' : '' }}>
								<span class="text-sm">{{ __('Active') }}</span>
							</div>
						</div>
						<div class="border rounded-lg mt-2">
							<div class="border-b px-4 py-2 flex gap-2">
								@foreach($locales as $loc)
									<button type="button" data-tab="#detail-{{ $detail->id }}-{{ $loc }}" class="detail-tab px-3 py-1 rounded {{ $loop->first ? 'bg-blue-600 text-white' : 'bg-gray-100' }}">{{ strtoupper($loc) }}</button>
								@endforeach
							</div>
							@foreach($locales as $loc)
							<div id="detail-{{ $detail->id }}-{{ $loc }}" class="detail-pane px-4 py-4 {{ $loop->first ? '' : 'hidden' }}">
								<label class="block text-sm font-medium mb-1">{{ __('Title') }} ({{ strtoupper($loc) }})</label>
						<input type="text" name="title[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" value="{{ $detail->getTranslation('title', $loc) }}">
								<label class="block text-sm font-medium mb-1">{{ __('Content') }} ({{ strtoupper($loc) }})</label>
						<textarea name="content[{{ $loc }}]" class="w-full rounded border-gray-300 mb-3 dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" rows="3">{{ $detail->getTranslation('content', $loc) }}</textarea>
							</div>
							@endforeach
						</div>
					<div class="flex justify-end gap-2">
						<button class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-6 py-2">{{ __('Save Section') }}</button>
						<button type="submit" form="delete-detail-{{ $detail->id }}" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-6 py-2" onclick="return confirm('Delete?')">{{ __('Delete') }}</button>
					</div>
				</form>
				<form id="delete-detail-{{ $detail->id }}" method="POST" action="{{ route('admin.pages.details.destroy', $detail) }}" class="hidden">
					@csrf
					@method('DELETE')
				</form>
				</div>
			@endforeach
		</div>
	</div>

</div>

<script>
function tabs(scope, btnSel, paneSel){
	const root = document;
	root.querySelectorAll(btnSel).forEach(btn => {
		btn.addEventListener('click', () => {
			const parent = btn.closest('.border') || root;
			parent.querySelectorAll(btnSel).forEach(b => { b.classList.remove('bg-blue-600','text-white'); b.classList.add('bg-gray-100'); });
			parent.querySelectorAll(paneSel).forEach(p => p.classList.add('hidden'));
			btn.classList.add('bg-blue-600','text-white');
			btn.classList.remove('bg-gray-100');
			parent.querySelector(btn.getAttribute('data-tab')).classList.remove('hidden');
		});
	});
}
tabs(document,'.tab-btn','.tab-pane');
tabs(document,'.block-tab','.block-pane');
tabs(document,'.detail-tab','.detail-pane');

// Preset injector
const presetSel = document.getElementById('preset-selector');
if (presetSel) {
	presetSel.addEventListener('change', () => {
		if (!presetSel.value) return;
		try {
			const preset = JSON.parse(presetSel.value);
			const form = presetSel.closest('form');
			if (preset.section_key) {
				const keyInput = form.querySelector('input[name="section_key"]');
				if (keyInput) keyInput.value = preset.section_key;
			}
			// Fill current visible locale pane
			const pane = form.querySelector('.block-pane:not(.hidden)');
			if (pane) {
				const title = pane.querySelector('input[name^="title["]');
				const content = pane.querySelector('textarea[name^="content["]');
				const media = pane.querySelector('textarea[name^="media["]');
				if (title && preset.title) title.value = preset.title;
				if (content && typeof preset.content === 'string') content.value = preset.content;
				if (media && preset.media) media.value = JSON.stringify(preset.media);
			}
		} catch (e) {}
		presetSel.value = '';
	});
}

// Legal preset injector (fills current locale tab fields)
const legalSel = document.getElementById('legal-preset-selector');
if (legalSel) {
	legalSel.addEventListener('change', () => {
		if (!legalSel.value) return;
		try {
			const preset = JSON.parse(legalSel.value);
			// Find active main tab (page fields)
			const pane = document.querySelector('.tab-pane:not(.hidden)');
			if (pane) {
				const title = pane.querySelector('input[name^="title["]');
				const excerpt = pane.querySelector('textarea[name^="excerpt["]');
				const content = pane.querySelector('textarea[name^="content["]');
				const metaTitle = pane.querySelector('input[name^="meta_title["]');
				const metaDesc = pane.querySelector('input[name^="meta_description["]');
				const metaKeys = pane.querySelector('input[name^="meta_keywords["]');
				if (title && preset.title) title.value = preset.title;
				if (excerpt && preset.excerpt) excerpt.value = preset.excerpt;
				if (content && preset.content) content.value = preset.content;
				if (metaTitle && preset.meta_title) metaTitle.value = preset.meta_title;
				if (metaDesc && preset.meta_description) metaDesc.value = preset.meta_description;
				if (metaKeys && preset.meta_keywords) metaKeys.value = preset.meta_keywords;
			}
		} catch (e) {}
		legalSel.value = '';
	});
}
</script>
</x-layouts.dashboard>
