@extends('layouts.app') @section('title', 'Stock') @section('content')
    <h1>Overall Stock</h1>
    <div class="stat-grid">
        <article class="blue"><b>Total Stock
                Value</b><strong>${{ number_format(\App\Models\Stock::sum(\DB::raw('stock_price*stock_quantity')), 2) }}</strong>
        </article>
        <article class="orange"><b>Stock Batches</b><strong>{{ $stocks->total() }}</strong></article>
        <article class="green">
            <b>In-Stock</b><strong>{{ \App\Models\Stock::where('stock_status', 'In-stock')->count() }}</strong></article>
        <article class="red">
            <b>Low-Stock</b><strong>{{ \App\Models\Stock::whereIn('stock_status', ['Low-stock', 'Out-of-stock'])->count() }}</strong>
        </article>
    </div>
    <div class="title-row actions">
        <h2>Stock</h2>
        <div><button class="secondary" data-modal="stock-in">⊞ Stock In</button><button class="secondary"
                data-modal="stock-out">⊟ Stock Out</button></div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Cost Price</th>
                    <th>Quantity</th>
                    <th>Availability</th>
                    <th>Supplier</th>
                    <th>Added by</th>
                </tr>
            </thead>
            <tbody>@forelse($stocks as $s)<tr>
                <td>{{ $s->product?->product_name }}</td>
                <td>${{ number_format($s->stock_price, 2) }}</td>
                <td>{{ $s->stock_quantity }}</td>
                <td><span class="status {{ strtolower(substr($s->stock_status, 0, 3)) }}">{{ $s->stock_status }}</span>
                </td>
                <td>{{ $s->supplier?->supplier_name }}</td>
                <td>◯ {{ $s->admin?->admin_name }}</td>
            </tr>@empty<tr>
                    <td colspan="6" class="empty">No stock batches found.</td>
                </tr>@endforelse</tbody>
        </table>
    </div>{{ $stocks->links('partials.pagination') }}
    <dialog id="stock-in">
        <form method="POST" action="{{ route('stock.in') }}">@csrf<h2>Stock In</h2><label>Product<select name="product_id"
                    required>@foreach($products as $p)<option value="{{ $p->product_id }}">{{ $p->product_name }}</option>
                    @endforeach</select></label><label>Supplier<select name="supplier_id"
                    required>@foreach($suppliers as $s)<option value="{{ $s->supplier_id }}">{{ $s->supplier_name }}
                    </option>@endforeach</select></label><label>Quantity<input type="number" name="quantity" min="1"
                    required></label><label>Cost per unit<input type="number" step=".01" name="stock_price" min="0"
                    required></label>
            <div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button
                    class="primary">Save stock</button></div>
        </form>
    </dialog>
    <dialog id="stock-out">
        <form method="POST" action="{{ route('stock.out') }}">@csrf<h2>Stock Out</h2><label>Stock batch<select
                    name="stock_id" required>@foreach($stocks as $s)<option value="{{ $s->stock_id }}">
                        {{ $s->product?->product_name }} ({{ $s->stock_quantity }} available)</option>
                    @endforeach</select></label><label>Quantity<input type="number" name="quantity" min="1"
                    required></label><label>Sale price per unit<input type="number" step=".01" name="sale_price" min="0"
                    required></label>
            <div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button
                    class="primary">Confirm stock out</button></div>
        </form>
</dialog>@endsection