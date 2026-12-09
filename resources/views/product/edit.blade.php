@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-semibold tracking-tight">Edit Product</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Update product details.</p>
    </div>

    @include('product.form', [
        'action' => route('product.update', $product),
        'method' => 'PUT',
        'product' => $product,
        'submitLabel' => 'Save Changes',
    ])
@endsection
