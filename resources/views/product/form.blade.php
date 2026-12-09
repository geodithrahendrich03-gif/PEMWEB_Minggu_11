<form method="POST" action="{{ $action }}" class="max-w-2xl space-y-5 rounded-xl border border-slate-200 p-6 dark:border-slate-800">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <ul class="list-disc space-y-1 rounded-lg bg-red-50 p-4 pl-8 text-sm text-red-700 dark:bg-red-950 dark:text-red-200">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div class="space-y-1">
        <label for="name" class="block text-sm font-medium">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product?->name ?? '') }}" required maxlength="255" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
        @error('name')
            <p class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1">
        <label for="description" class="block text-sm font-medium">Description</label>
        <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">{{ old('description', $product?->description ?? '') }}</textarea>
        @error('description')
            <p class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="space-y-1">
            <label for="price" class="block text-sm font-medium">Price</label>
            <input id="price" name="price" type="number" value="{{ old('price', $product?->price ?? '') }}" required min="0" max="99999999.99" step="0.01" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            @error('price')
                <p class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1">
            <label for="stock" class="block text-sm font-medium">Stock</label>
            <input id="stock" name="stock" type="number" value="{{ old('stock', $product?->stock ?? 0) }}" required min="0" max="2147483647" step="1" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 shadow-xs dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            @error('stock')
                <p class="text-sm text-red-600 dark:text-red-300">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-indigo-700">{{ $submitLabel }}</button>
        <a href="{{ route('product.index') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Cancel</a>
    </div>
</form>
