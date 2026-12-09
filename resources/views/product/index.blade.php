@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Products</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Manage products stored in your database.</p>
        </div>

        <a href="{{ route('product.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">Add Product</a>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center dark:border-slate-700">
            <p class="text-sm text-slate-600 dark:text-slate-400">No products found.</p>
            <a href="{{ route('product.create') }}" class="mt-4 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white">Create your first product</a>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
            <table class="min-w-full divide-y divide-slate-200 text-sm dark:divide-slate-800">
                <thead class="bg-slate-50 dark:bg-slate-900">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Name</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Slug</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Price</th>
                        <th class="px-4 py-3 text-left font-medium text-slate-600 dark:text-slate-300">Stock</th>
                        <th class="px-4 py-3 text-right font-medium text-slate-600 dark:text-slate-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                    @foreach ($products as $product)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-slate-600 dark:text-slate-400">{{ $product->slug }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $product->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $product->stock }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('product.show', $product) }}" class="font-medium text-indigo-600 hover:underline dark:text-indigo-400">View</a>
                                    <a href="{{ route('product.edit', $product) }}" class="font-medium text-slate-700 hover:underline dark:text-slate-300">Edit</a>
                                    <form method="POST" action="{{ route('product.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-medium text-red-600 hover:underline dark:text-red-400">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
