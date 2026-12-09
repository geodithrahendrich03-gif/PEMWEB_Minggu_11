<nav class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-semibold tracking-tight text-slate-900">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-sm font-bold text-white">
                        {{ strtoupper(substr(config('app.name', 'L'), 0, 1)) }}
                    </span>
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>

                <div class="hidden sm:flex items-center gap-1">
                    <a
                        href="{{ url('/') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('/') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                    >
                        Home
                    </a>
                    <a
                        href="{{ route('product.index') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('product.index', 'product.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                    >
                        Products
                    </a>
                    <a
                        href="{{ route('product.create') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('product.create') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                    >
                        Add Product
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('product.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-medium text-white shadow-xs hover:bg-indigo-700 transition"
                >
                    <span>+ New Product</span>
                </a>
            </div>
        </div>
    </div>
</nav>