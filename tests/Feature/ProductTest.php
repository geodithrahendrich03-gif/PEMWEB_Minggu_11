<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('lists products', function () {
    Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Sample description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $response = $this->get(route('product.index'));

    $response->assertOk();
    $response->assertSee('Sample Product');
    $response->assertSee('sample-product');
});

it('renders the create and edit forms', function () {
    $product = Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Sample description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $this->get(route('product.create'))->assertOk();
    $this->get(route('product.edit', $product))->assertOk()->assertSee('Sample Product');
});

it('creates a product with a generated unique slug', function () {
    Product::query()->create([
        'name' => 'Existing Product',
        'slug' => 'sample-product',
        'price' => 10,
        'stock' => 1,
    ]);

    $response = $this->post(route('product.store'), [
        'name' => 'Sample Product',
        'description' => 'Sample description',
        'price' => '19.99',
        'stock' => '5',
    ]);

    $product = Product::query()->where('name', 'Sample Product')->firstOrFail();

    $response->assertRedirect(route('product.show', $product));
    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Sample Product',
        'slug' => 'sample-product-2',
        'description' => 'Sample description',
        'price' => '19.99',
        'stock' => 5,
    ]);
});

it('rejects invalid product input', function () {
    $response = $this->post(route('product.store'), [
        'name' => '',
        'description' => null,
        'price' => '-1',
        'stock' => '-1',
    ]);

    $response->assertSessionHasErrors(['name', 'price', 'stock']);
    $this->assertDatabaseCount('products', 0);
});

it('shows a product', function () {
    $product = Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Sample description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $response = $this->get(route('product.show', $product));

    $response->assertOk();
    $response->assertSee('Sample Product');
    $response->assertSee('Sample description');
});

it('updates a product', function () {
    $product = Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Old description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $response = $this->put(route('product.update', $product), [
        'name' => 'Updated Product',
        'description' => 'Updated description',
        'price' => '29.99',
        'stock' => '10',
    ]);

    $response->assertRedirect(route('product.show', $product));
    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Product',
        'slug' => 'sample-product',
        'description' => 'Updated description',
        'price' => '29.99',
        'stock' => 10,
    ]);
});

it('rejects invalid product updates', function () {
    $product = Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Sample description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $response = $this->put(route('product.update', $product), [
        'name' => '',
        'description' => 'Updated description',
        'price' => 'invalid',
        'stock' => 'invalid',
    ]);

    $response->assertSessionHasErrors(['name', 'price', 'stock']);
    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Sample Product',
        'price' => '19.99',
        'stock' => 5,
    ]);
});

it('deletes a product', function () {
    $product = Product::query()->create([
        'name' => 'Sample Product',
        'slug' => 'sample-product',
        'description' => 'Sample description',
        'price' => 19.99,
        'stock' => 5,
    ]);

    $response = $this->delete(route('product.destroy', $product));

    $response->assertRedirect(route('product.index'));
    $this->assertDatabaseMissing('products', ['id' => $product->id]);
});
