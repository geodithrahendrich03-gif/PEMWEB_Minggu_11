@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">{{ $product->name }}</h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $product->slug }}</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('product.edit', $product) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">Edit</a>
            <a href="{{ route('product.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-900">Back</a>
        </div>
    </div>

    <dl class="grid max-w-3xl gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Price</dt>
            <dd class="mt-2 text-lg font-semibold">{{ number_format((float) $product->price, 2) }}</dd>
        </div>
        <div class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Stock</dt>
            <dd class="mt-2 text-lg font-semibold">{{ $product->stock }}</dd>
        </div>
        <div class="rounded-xl border border-slate-200 p-5 sm:col-span-2 dark:border-slate-800">
            <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Description</dt>
            <dd class="mt-2 whitespace-pre-line text-slate-700 dark:text-slate-300">{{ $product->description ?: 'No description.' }}</dd>
        </div>
    </dl>
@endsection
