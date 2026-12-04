<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopifyStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShopifyStoreController extends Controller
{
    public function index()
    {
        $stores = ShopifyStore::ordered()->paginate(20);
        return view('admin.shopify-stores.index', compact('stores'));
    }

    public function create()
    {
        return view('admin.shopify-stores.create', [
            'store' => new ShopifyStore(['is_active' => true, 'sort_order' => 0]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('shopify-stores', 'public');
        }

        ShopifyStore::create($data);

        return redirect()->route('admin.shopify-stores.index')->with('success', 'Shopify store added successfully!');
    }

    public function edit(ShopifyStore $shopifyStore)
    {
        return view('admin.shopify-stores.edit', [
            'store' => $shopifyStore,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, ShopifyStore $shopifyStore)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteThumbnail($shopifyStore);
            $data['thumbnail'] = $request->file('thumbnail')->store('shopify-stores', 'public');
        } elseif ($request->boolean('remove_thumbnail')) {
            $this->deleteThumbnail($shopifyStore);
            $data['thumbnail'] = null;
        }

        $shopifyStore->update($data);

        return redirect()->route('admin.shopify-stores.index')->with('success', 'Shopify store updated successfully!');
    }

    public function destroy(ShopifyStore $shopifyStore)
    {
        $this->deleteThumbnail($shopifyStore);
        $shopifyStore->delete();

        return redirect()->route('admin.shopify-stores.index')->with('success', 'Shopify store deleted successfully!');
    }

    public function toggle(ShopifyStore $shopifyStore)
    {
        $shopifyStore->update(['is_active' => !$shopifyStore->is_active]);

        return redirect()->route('admin.shopify-stores.index')->with('success', 'Store visibility updated!');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'summary' => 'nullable|string|max:1000',
            'tags' => 'nullable|string|max:500',
            'url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'sort_order' => 'nullable|integer',
        ]);

        $tags = collect(explode(',', (string) $request->input('tags')))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();

        return [
            'name' => $request->input('name'),
            'category' => trim($request->input('category')),
            'summary' => $request->input('summary'),
            'tags' => $tags,
            'url' => $request->input('url'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function deleteThumbnail(ShopifyStore $store): void
    {
        if ($store->thumbnail && Storage::disk('public')->exists($store->thumbnail)) {
            Storage::disk('public')->delete($store->thumbnail);
        }
    }

    /** Suggestions for the category field; admins can also type a new one. */
    private function categories(): array
    {
        $defaults = ['Fashion', 'Beauty', 'Home & Living', 'Electronics', 'Food & Beverage', 'Health & Fitness', 'Jewellery', 'General'];

        return collect($defaults)
            ->merge(ShopifyStore::query()->distinct()->pluck('category'))
            ->unique()
            ->values()
            ->all();
    }
}
