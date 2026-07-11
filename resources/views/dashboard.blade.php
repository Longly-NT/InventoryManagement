@extends('layouts.app') @section('title', 'Dashboard') @section('content')
    <h1>Sales Overview</h1>
    <div class="sales-strip">
        <article><i>▤</i>
            <div><b>{{ number_format($sales) }}</b><span>Sales</span></div>
        </article>
        <article><i>▥</i>
            <div><b>${{ number_format($revenue, 2) }}</b><span>Revenue</span></div>
        </article>
        <article><i>▧</i>
            <div><b>${{ number_format($revenue - $cost, 2) }}</b><span>Profit</span></div>
        </article>
        <article><i>⌂</i>
            <div><b>${{ number_format($cost, 2) }}</b><span>Cost</span></div>
        </article>
    </div>
    <div class="dashboard-grid">
        <section>
            <div class="title-row">
                <h2>Top Selling Stock</h2><a href="{{ route('products.index') }}">See All</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>@forelse($top as $p)<tr>
                        <td>{{ $p->product_name }}</td>
                        <td>{{ $p->product_quantity }}</td>
                        <td><span
                                class="status {{ strtolower(substr($p->product_status, 0, 3)) }}">{{ $p->product_status }}</span>
                        </td>
                        <td>${{ number_format($p->product_price, 2) }}</td>
                    </tr>@empty<tr>
                            <td colspan="4">No products yet.</td>
                        </tr>@endforelse</tbody>
                </table>
            </div>
        </section>
        <section>
            <div class="title-row">
                <h2>Low Quantity Stock</h2><a href="{{ route('products.index') }}">See All</a>
            </div>
            <div class="low-list">@forelse($low as $p)<article><span>{{ strtoupper(substr($p->product_name, 0, 2)) }}</span>
                <div><b>{{ $p->product_name }}</b><small>Remaining Quantity: {{ $p->product_quantity }}</small></div>
                <em>Low</em>
            </article>@empty<p class="muted">No low-stock products.</p>@endforelse</div>
        </section>
</div>@endsection