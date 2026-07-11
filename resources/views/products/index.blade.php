@extends('layouts.app') @section('title', 'Products') @section('content')
    <h1>Overall Inventory</h1>
    <div class="stat-grid">
        <article class="blue"><b>Categories</b><strong>{{ $categories->count() }}</strong></article>
        <article class="orange"><b>Total Products</b><strong>{{ $products->total() }}</strong></article>
        <article class="green">
            <b>In-Stock</b><strong>{{ \App\Models\Product::where('product_status', 'In-stock')->count() }}</strong></article>
        <article class="red">
            <b>Low-Stock</b><strong>{{ \App\Models\Product::whereIn('product_status', ['Low-stock', 'Out-of-stock'])->count() }}</strong>
        </article>
    </div>
    <div class="title-row actions">
        <h2>Products</h2>
        <div><a class="primary" href="{{ route('products.create') }}">Add Product</a><button class="secondary"
                onclick="toggleFilters()">☷ Filters</button></div>
    </div>
    <form class="filters" id="filters"><select name="category">
            <option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->category_id }}"
            @selected(request('category') == $c->category_id)>{{ $c->category_name }}</option>@endforeach
        </select><button class="primary">Apply</button><a class="secondary" href="{{ route('products.index') }}">Clear</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Products</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Availability</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>@forelse($products as $p)<tr>
                <td><b>{{ $p->product_name }}</b></td>
                <td>{{ $p->product_quantity }}</td>
                <td>${{ number_format($p->product_price, 2) }}</td>
                <td>{{ $p->category?->category_name }}</td>
                <td>{{ $p->supplier?->supplier_name }}</td>
                <td><span
                        class="status {{ strtolower(substr($p->product_status, 0, 3)) }}">{{ $p->product_status }}</span>
                </td>
                <td class="row-actions"><a href="{{ route('products.edit', $p) }}">✎</a>
                    <form method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirmDelete()">
                        @csrf @method('DELETE')<button>⌫</button></form>
                </td>
            </tr>@empty<tr>
                    <td colspan="7" class="empty">No matching products found.</td>
                </tr>@endforelse</tbody>
        </table>
</div>{{ $products->links('partials.pagination') }}@endsection