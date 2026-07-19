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
@if(request('sort') === 'top_selling')
<div class="view-banner">Showing products sorted by best-selling. <a href="{{ route('products.index') }}">Clear</a></div>
@elseif(collect((array) request('status', []))->intersect(['Low-stock','Out-of-stock'])->isNotEmpty() && count(array_diff((array) request('status', []), ['Low-stock','Out-of-stock'])) === 0 && !request('search') && !request('category') && !request('supplier'))
<div class="view-banner">Showing low & out-of-stock products only. <a href="{{ route('products.index') }}">Clear</a></div>
@endif
<div class="title-row actions">
    <h2>Products</h2>
    <div>
        <a class="primary" href="{{ route('products.create') }}">Add Product</a>
        <div class="filter-panel-wrap">
            <button class="primary filter-button" type="button" onclick="toggleFilters()"><span>≡</span> Filters</button>
            <form class="filter-panel" id="filters" method="GET" action="{{ route('products.index') }}">
                @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
                @if(request('sort'))<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

                <div class="filter-section">
                    <label class="filter-heading">Category</label>
                    @foreach($categories as $c)
                        <label class="filter-check">
                            <input type="checkbox" name="category[]" value="{{ $c->category_id }}" @checked(in_array($c->category_id, (array) request('category', [])))>
                            {{ $c->category_name }}
                        </label>
                    @endforeach
                </div>
                <hr>
                <div class="filter-section">
                    <label class="filter-heading">Stock Status</label>
                    @foreach(['In-stock' => 'In stock', 'Low-stock' => 'Low stock', 'Out-of-stock' => 'Out of Stock'] as $value => $label)
                        <label class="filter-check">
                            <input type="checkbox" name="status[]" value="{{ $value }}" @checked(in_array($value, (array) request('status', [])))>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                <hr>
                <div class="filter-section">
                    <label class="filter-heading">Supplier</label>
                    <select name="supplier">
                        <option value="">All suppliers</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->supplier_id }}" @selected(request('supplier') == $s->supplier_id)>{{ $s->supplier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <hr>
                <div class="filter-section">
                    <label class="filter-heading">Price Range</label>
                    <div class="range-row">
                        <input type="number" step="0.01" min="0" name="min_price" value="{{ request('min_price') }}" placeholder="0.00$">
                        <span>→</span>
                        <input type="number" step="0.01" min="0" name="max_price" value="{{ request('max_price') }}" placeholder="0.00$">
                    </div>
                </div>
                <hr>
                <div class="filter-section">
                    <label class="filter-heading">Date Added</label>
                    <div class="range-row">
                        <input type="date" name="date_from" value="{{ request('date_from') }}">
                        <span>→</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}">
                    </div>
                </div>

                <div class="filter-actions">
                    <a class="danger" href="{{ route('products.index') }}">Cancel</a>
                    <button class="primary" type="submit">Apply Filter</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="table-wrap">
<table>
    <thead><tr><th>Products</th><th>Price</th><th>Quantity</th><th>Category</th><th>Supplier</th><th>Dated Added</th><th>Availability</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($products as $p)
        <tr>
            <td>{{ $p->product_name }}</td><td>${{ number_format($p->product_price,0) }}</td><td>{{ $p->product_quantity }}</td><td>{{ $p->category?->category_name }}</td><td>{{ $p->supplier?->supplier_name }}</td><td>{{ $p->product_createat?->format('d M Y') }}</td>
            <td><span class="status {{ strtolower(substr($p->product_status,0,3)) }}">{{ $p->product_status }}</span></td>
            <td class="row-actions">
                <a title="View" href="{{ route('products.show',$p) }}"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.5"/></svg></a>
                <a title="Edit" href="{{ route('products.edit',$p) }}"><svg viewBox="0 0 24 24"><path d="M4 20l4.2-1 10.7-10.7-3.2-3.2L5 15.8zM14.7 6.1l3.2 3.2"/></svg></a>
                <button type="button" title="Delete" class="delete-trigger" data-action="{{ route('products.destroy',$p) }}" data-name="{{ $p->product_name }}"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></svg></button>
            </td>
        </tr>
    @empty<tr><td colspan="8" class="empty">No matching products found.</td></tr>@endforelse
    </tbody>
</table>
</div>
{{ $products->links('partials.pagination') }}
<dialog id="delete-dialog" class="confirm-dialog"><form id="delete-form" method="POST">@csrf @method('DELETE')<div class="warning-icon">!</div><h2>Delete Product?</h2><p>Are you sure you want to delete <b id="delete-name"></b>? This action cannot be undone.</p><div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button class="danger">Delete Product</button></div></form></dialog>
@endsection
