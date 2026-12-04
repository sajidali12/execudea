@extends('admin.layout')

@section('title', 'Shopify Stores')
@section('page-title', 'Shopify Stores')

@section('content')
<div class="flex flex-wrap gap-3 justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Shopify Portfolio</h2>
    <div class="flex gap-3">
        <a href="{{ route('shopify-portfolio') }}" target="_blank" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
            <i class="fas fa-external-link-alt mr-2"></i>View Page
        </a>
        <a href="{{ route('admin.shopify-stores.create') }}" class="bg-primary hover:bg-primary text-white px-4 py-2 rounded-lg transition duration-200">
            <i class="fas fa-plus mr-2"></i>Add Store
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <span class="text-sm text-gray-600">Total: {{ $stores->total() }} stores</span>
    </div>

    @if($stores->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Store</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Live URL</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($stores as $store)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-lg overflow-hidden bg-gray-100 flex items-center justify-center shrink-0">
                                        @if($store->thumbnail_url)
                                            <img src="{{ $store->thumbnail_url }}" alt="" class="w-full h-full object-cover object-top">
                                        @else
                                            <i class="fab fa-shopify text-2xl text-gray-300"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900">{{ $store->name }}</h4>
                                        <p class="text-sm text-gray-500">{{ Str::limit($store->summary, 70) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">{{ $store->category }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($store->url)
                                    <a href="{{ $store->url }}" target="_blank" rel="noopener" class="text-primary hover:underline">
                                        {{ parse_url($store->url, PHP_URL_HOST) }} <i class="fas fa-external-link-alt text-xs"></i>
                                    </a>
                                @else
                                    <span class="text-gray-400">Not set</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <form action="{{ route('admin.shopify-stores.toggle', $store) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2 py-1 text-xs rounded-full {{ $store->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $store->is_active ? 'Visible' : 'Hidden' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $store->sort_order }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-3">
                                    <a href="{{ route('admin.shopify-stores.edit', $store) }}" class="text-indigo-600 hover:text-indigo-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.shopify-stores.destroy', $store) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Delete this store from the portfolio?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">{{ $stores->links() }}</div>
    @else
        <div class="px-6 py-8 text-center">
            <i class="fab fa-shopify text-gray-300 text-4xl mb-4"></i>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No Shopify stores yet</h3>
            <p class="text-gray-500 mb-4">Add your first store to show it on the Shopify portfolio page.</p>
            <a href="{{ route('admin.shopify-stores.create') }}" class="bg-primary hover:bg-primary text-white px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-plus mr-2"></i>Add Your First Store
            </a>
        </div>
    @endif
</div>
@endsection
