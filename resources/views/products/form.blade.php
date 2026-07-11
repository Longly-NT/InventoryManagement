@extends('layouts.app') @section('title', $product->exists ? 'Edit Product' : 'Add Product') @section('content')
    <div class="page-head">
        <div><span class="eyebrow">PRODUCT MANAGEMENT</span>
            <h1>{{ $product->exists ? 'Edit product' : 'Add new product' }}</h1>
            <p class="muted">Complete the product information below.</p>
        </div><a class="secondary" href="{{ route('products.index') }}">← Back</a>
    </div>
    <form class="card form-grid" method="POST"
        action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">@csrf
        @if($product->exists)@method('PUT')@endif
        <label>Product name<input name="product_name" value="{{ old('product_name', $product->product_name) }}"
                required></label><label>Price ($)<input type="number" step="0.01" min="0" name="product_price"
                value="{{ old('product_price', $product->product_price) }}" required></label><label>Quantity<input
                type="number" min="0" name="product_quantity"
                value="{{ old('product_quantity', $product->product_quantity ?? 0) }}" required></label><label>Category<select
                name="category_id" required>
                <option value="">Choose category</option>@foreach($categories as $c)<option value="{{ $c->category_id }}"
                    @selected(old('category_id', $product->category_id) == $c->category_id)>{{ $c->category_name }}</option>
                @endforeach
            </select></label><label>Supplier<select name="supplier_id" required>
                <option value="">Choose supplier</option>@foreach($suppliers as $s)<option value="{{ $s->supplier_id }}"
                    @selected(old('supplier_id', $product->supplier_id) == $s->supplier_id)>{{ $s->supplier_name }}</option>
                @endforeach
            </select></label><label>Image URL (optional)<input name="product_img"
                value="{{ old('product_img', $product->product_img) }}"></label>
        <div class="form-actions"><a class="secondary" href="{{ route('products.index') }}">Cancel</a><button
                class="primary">{{ $product->exists ? 'Save changes' : 'Add product' }}</button></div>
</form>@endsection