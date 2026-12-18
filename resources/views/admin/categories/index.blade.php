@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4">
        <div class="bg-white border border-stone-200 rounded-2xl p-6 space-y-4">
            <h1 class="font-serif text-2xl font-extrabold text-stone-950">Add Section</h1>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Name</label>
                    <input type="text" name="name" required placeholder="e.g. Politics"
                        class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Badge Color</label>
                        <input type="color" name="color" value="#DC2626" class="w-full h-10 rounded-xl border border-stone-300 p-1">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Order</label>
                        <input type="number" name="sort_order" value="0" min="0"
                            class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full px-3.5 py-2 text-sm rounded-xl border border-stone-300"></textarea>
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_featured" value="1" checked class="rounded text-red-600">
                    <span>Show in homepage spotlights</span>
                </label>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-500 text-white text-sm font-semibold cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8">
        <div class="bg-white border border-stone-200 rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-200">
                <h2 class="font-serif text-xl font-bold">Existing Sections ({{ $categories->count() }})</h2>
            </div>
            <div class="divide-y divide-stone-100">
                @foreach($categories as $category)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex-1 grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                            @csrf
                            @method('PUT')
                            <div class="sm:col-span-4">
                                <input type="text" name="name" value="{{ $category->name }}" required
                                    class="w-full px-3 py-1.5 text-sm font-semibold rounded-lg border border-stone-300">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="color" name="color" value="{{ $category->color }}" class="w-full h-9 rounded-lg border border-stone-300 p-0.5">
                            </div>
                            <div class="sm:col-span-2">
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}"
                                    class="w-full px-3 py-1.5 text-sm rounded-lg border border-stone-300">
                            </div>
                            <div class="sm:col-span-2 text-xs text-stone-500">
                                {{ $category->articles_count }} articles
                            </div>
                            <div class="sm:col-span-2">
                                <button type="submit" class="w-full px-3 py-1.5 text-xs font-semibold rounded-lg bg-stone-900 text-white cursor-pointer">
                                    Update
                                </button>
                            </div>
                            <input type="hidden" name="description" value="{{ $category->description }}">
                            @if($category->is_featured)
                                <input type="hidden" name="is_featured" value="1">
                            @endif
                        </form>

                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                              onsubmit="return confirm('Delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">
                                Delete
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
