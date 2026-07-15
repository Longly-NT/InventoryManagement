@extends('layouts.app')
@section('title','Product')
@section('content')
<h1>Overall Inventory</h1>
<div class="stat-grid">
    <article class="blue"><b>Categories</b><strong>{{ $categories->count() }}</strong></article>
    <article class="orange"><b>Total Products</b><strong>{{ $products->total() }}</strong></article>
    <article class="green"><b>In-Stock</b><strong>{{ \App\Models\Product::where('product_status','In-stock')->count() }}</strong></article>
    <article class="red"><b>Low-Stock</b><strong>{{ \App\Models\Product::whereIn('product_status',['Low-stock','Out-of-stock'])->count() }}</strong></article>
</div>
<div class="title-row actions">
    <h2>Products</h2>
    <div><a class="primary" href="{{ route('products.create') }}">Add Product</a><button class="secondary filter-button" type="button" onclick="toggleFilters()"><span>≡</span> Filters</button></div>
</div>
<form class="filters" id="filters">
    <select name="category"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->category_id }}" @selected(request('category')==$c->category_id)>{{ $c->category_name }}</option>@endforeach</select>
    <button class="primary">Apply</button><a class="secondary" href="{{ route('products.index') }}">Clear</a>
</form>
<div class="table-wrap">
<table>
    <thead><tr><th>Products</th><th>Quantity</th><th>Price</th><th>Category</th><th>Supplier</th><th>Availability</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr>
            <td>{{ $p->product_name }}</td><td>{{ $p->product_quantity }}</td><td>₹{{ number_format($p->product_price,0) }}</td><td>{{ $p->category?->category_name }}</td><td>{{ $p->supplier?->supplier_name }}</td>
            <td><span class="status {{ strtolower(substr($p->product_status,0,3)) }}">{{ $p->product_status }}</span></td>
            <td class="row-actions">
                <a title="View" href="{{ route('products.show',$p) }}"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.5"/></svg></a>
                <a title="Edit" href="{{ route('products.edit',$p) }}"><svg viewBox="0 0 24 24"><path d="M4 20l4.2-1 10.7-10.7-3.2-3.2L5 15.8zM14.7 6.1l3.2 3.2"/></svg></a>
                <button type="button" title="Delete" class="delete-trigger" data-action="{{ route('products.destroy',$p) }}" data-name="{{ $p->product_name }}"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></svg></button>
            </td>
        </tr>
    @empty<tr><td colspan="7" class="empty">No matching products found.</td></tr>@endforelse
    </tbody>
</table>
</div>
{{ $products->links('partials.pagination') }}
<dialog id="delete-dialog" class="confirm-dialog"><form id="delete-form" method="POST">@csrf @method('DELETE')<div class="warning-icon">!</div><h2>Delete Product?</h2><p>Are you sure you want to delete <b id="delete-name"></b>? This action cannot be undone.</p><div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button class="danger">Delete Product</button></div></form></dialog>
@endsection
