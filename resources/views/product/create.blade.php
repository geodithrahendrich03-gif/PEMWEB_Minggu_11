@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-semibold tracking-tight">Add Product</h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Create a new product in your database.</p>
    </div>

    @include('product.form', [
        'action' => route('product.store'),
        'method' => 'POST',
        'product' => null,
        'submitLabel' => 'Create Product',
    ])
@endsection
