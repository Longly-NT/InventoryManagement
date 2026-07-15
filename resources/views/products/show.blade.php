@extends('layouts.app')
@section('title','Product Info')
@section('content')
<div class="info-page-header"><div><h1>Product Info</h1><p>View complete product details</p></div><div><a class="secondary" href="{{ route('products.index') }}">Back</a><a class="primary" href="{{ route('products.edit',$product) }}">Edit Product</a></div></div>
<section class="info-panel">
    <div class="info-image"><div class="image-placeholder">{{ strtoupper(substr($product->product_name,0,2)) }}</div><h2>{{ $product->product_name }}</h2><span class="status-pill {{ strtolower(substr($product->product_status,0,3)) }}">{{ $product->product_status }}</span></div>
    <div class="info-details"><h3>Product Details</h3>
        <div><span>Product ID</span><b>{{ str_pad($product->product_id,3,'0',STR_PAD_LEFT) }}</b></div>
        <div><span>Product Name</span><b>{{ $product->product_name }}</b></div>
        <div><span>Category</span><b>{{ $product->category?->category_name }}</b></div>
        <div><span>Quantity</span><b>{{ $product->product_quantity }}</b></div>
        <div><span>Price</span><b>${{ number_format($product->product_price,2) }}</b></div>
        <div><span>Supplier</span><b>{{ $product->supplier?->supplier_name }}</b></div>
        <div><span>Contact Number</span><b>{{ $product->supplier?->supplier_phone }}</b></div>
    </div>
</section>
@endsection
