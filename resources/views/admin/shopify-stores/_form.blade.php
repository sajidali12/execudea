@php $input = 'w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent'; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Name -->
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Store Name <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $store->name) }}" required
               class="{{ $input }} @error('name') border-red-500 @enderror" placeholder="e.g. Urban Threads">
        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- Category -->
    <div>
        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Industry / Category <span class="text-red-500">*</span></label>
        <input type="text" id="category" name="category" list="category-options" required
               value="{{ old('category', $store->category) }}"
               class="{{ $input }} @error('category') border-red-500 @enderror" placeholder="Pick or type a category">
        <datalist id="category-options">
            @foreach($categories as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>
        @error('category') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        <p class="text-sm text-gray-500 mt-1">Used for the filter buttons on the portfolio page.</p>
    </div>

    <!-- Live URL -->
    <div>
        <label for="url" class="block text-sm font-medium text-gray-700 mb-2">Live Store URL</label>
        <input type="url" id="url" name="url" value="{{ old('url', $store->url) }}"
               class="{{ $input }} @error('url') border-red-500 @enderror" placeholder="https://www.example.com">
        @error('url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        <p class="text-sm text-gray-500 mt-1">Powers the "Check Store" button. Leave empty to hide it.</p>
    </div>

    <!-- Summary -->
    <div class="md:col-span-2">
        <label for="summary" class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
        <textarea id="summary" name="summary" rows="3"
                  class="{{ $input }} @error('summary') border-red-500 @enderror"
                  placeholder="One or two lines on what you built for this store">{{ old('summary', $store->summary) }}</textarea>
        @error('summary') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <!-- Tags -->
    <div>
        <label for="tags" class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
        <input type="text" id="tags" name="tags" value="{{ old('tags', implode(', ', $store->tags ?? [])) }}"
               class="{{ $input }} @error('tags') border-red-500 @enderror" placeholder="Custom Theme, Klaviyo, Speed">
        @error('tags') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        <p class="text-sm text-gray-500 mt-1">Separate tags with commas.</p>
    </div>

    <!-- Sort Order -->
    <div>
        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $store->sort_order ?? 0) }}"
               class="{{ $input }} @error('sort_order') border-red-500 @enderror">
        @error('sort_order') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        <p class="text-sm text-gray-500 mt-1">Lower numbers appear first.</p>
    </div>

    <!-- Thumbnail -->
    <div class="md:col-span-2">
        <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-2">Store Screenshot</label>
        <div class="flex flex-col md:flex-row gap-4 items-start">
            <div class="w-40 h-52 rounded-lg overflow-hidden border border-gray-200 bg-gray-50 flex items-center justify-center shrink-0">
                <img id="thumb-preview" src="{{ $store->thumbnail_url }}" alt=""
                     class="w-full h-full object-cover object-top {{ $store->thumbnail_url ? '' : 'hidden' }}">
                <i id="thumb-empty" class="fab fa-shopify text-4xl text-gray-300 {{ $store->thumbnail_url ? 'hidden' : '' }}"></i>
            </div>
            <div class="flex-1">
                <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                       class="{{ $input }} @error('thumbnail') border-red-500 @enderror">
                @error('thumbnail') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                <p class="text-sm text-gray-500 mt-1">
                    JPG, PNG or WebP, max 5 MB. A tall full-page screenshot (about 1280 × 2500 px) works best:
                    it scrolls inside the card when visitors hover over it.
                </p>
                @if($store->thumbnail)
                    <label class="inline-flex items-center mt-3 text-sm text-red-600">
                        <input type="checkbox" name="remove_thumbnail" value="1" class="w-4 h-4 mr-2 border-gray-300 rounded">
                        Remove current screenshot
                    </label>
                @endif
            </div>
        </div>
    </div>

    <!-- Active -->
    <div class="md:col-span-2">
        <label class="flex items-center">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   {{ old('is_active', $store->is_active) ? 'checked' : '' }}
                   class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
            <span class="ml-2 text-sm text-gray-700">Show on the Shopify portfolio page</span>
        </label>
    </div>
</div>

<script>
document.getElementById('thumbnail').addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (!file) return;
    var img = document.getElementById('thumb-preview');
    img.src = URL.createObjectURL(file);
    img.classList.remove('hidden');
    document.getElementById('thumb-empty').classList.add('hidden');
});
</script>
