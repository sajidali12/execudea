@extends('admin.layout')

@section('title', 'Edit Shopify Store')
@section('page-title', 'Edit Shopify Store')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Shopify Store</h2>
            <a href="{{ route('admin.shopify-stores.index') }}" class="text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left mr-2"></i>Back to Shopify Stores
            </a>
        </div>

        <form action="{{ route('admin.shopify-stores.update', $store) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.shopify-stores._form')

            <div class="flex justify-end space-x-4 mt-8">
                <a href="{{ route('admin.shopify-stores.index') }}"
                   class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary transition duration-200">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
