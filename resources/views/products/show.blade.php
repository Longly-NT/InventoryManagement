@extends('layouts.app')
@section('title','Product Info')
@section('content')
<div class="detail-header">
    <h1>{{ $product->product_name }}</h1>
    <div class="actions">
        <a class="secondary" href="{{ route('products.edit',$product) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20l4.2-1 10.7-10.7-3.2-3.2L5 15.8zM14.7 6.1l3.2 3.2"/></svg> Edit</a>
        <button type="button" class="danger delete-trigger" data-action="{{ route('products.destroy',$product) }}" data-name="{{ $product->product_name }}">Delete</button>
    </div>
</div>
<div class="detail-card">
    <div class="detail-tabs"><span class="active">Overview</span></div>
    <div class="detail-body">
        <div class="detail-main">
            <h4>Primary Details</h4>
            <div class="detail-grid">
                <div><span>Product name</span><b>{{ $product->product_name }}</b></div>
                <div><span>Product ID</span><b>{{ $product->product_id }}</b></div>
                <div><span>Product category</span><b>{{ $product->category?->category_name }}</b></div>
                <div><span>Product Price</span><b>${{ number_format($product->product_price,2) }}</b></div>
                <div><span>Product Quantity</span><b>{{ $product->product_quantity }}</b></div>
                <div><span>Availability</span><b>{{ $product->product_status }}</b></div>
            </div>
            <h4>Supplier Details</h4>
            <div class="detail-grid">
                <div><span>Supplier name</span><b>{{ $product->supplier?->supplier_name }}</b></div>
                <div><span>Contact Number</span><b>{{ $product->supplier?->supplier_phone }}</b></div>
            </div>
        </div>
        <div class="detail-photo">
            @if($product->product_img)
                <img src="{{ $product->product_img }}" alt="{{ $product->product_name }}">
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10" r="1.5"/><path d="M21 16l-5-5-4 4-3-3-5 5"/></svg>
            @endif
        </div>
    </div>
</div>
<dialog id="delete-dialog" class="confirm-dialog"><form id="delete-form" method="POST">@csrf @method('DELETE')<div class="warning-icon">!</div><h2>Delete Product?</h2><p>Are you sure you want to delete <b id="delete-name"></b>? This action cannot be undone.</p><div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button class="danger">Delete Product</button></div></form></dialog>
@endsection
