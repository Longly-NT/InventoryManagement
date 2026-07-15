@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h1>Sales Overview</h1>
<div class="sales-strip">
    <article class="sales"><i><span>▤</span><small>%</small></i><div><b>$ {{ number_format($sales) }}</b><span>Sales</span></div></article>
    <article class="revenue"><i>▥</i><div><b>$ {{ number_format($revenue,0) }}</b><span>Revenue</span></div></article>
    <article class="profit"><i>▧</i><div><b>$ {{ number_format($revenue-$cost,0) }}</b><span>Profit</span></div></article>
    <article class="cost"><i>⌂</i><div><b>$ {{ number_format($cost,0) }}</b><span>Cost</span></div></article>
</div>
<div class="dashboard-grid">
    <section><div class="title-row"><h2>Top Selling Stock</h2><a href="{{ route('products.index') }}">See All</a></div>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>Sold Quantity</th><th>Remaining Quantity</th><th>Price</th></tr></thead><tbody>
        @forelse($top as $p)<tr><td>{{ $p->product_name }}</td><td>{{ $p->sold_quantity }}</td><td>{{ $p->product_quantity }}</td><td>$ {{ number_format($p->product_price,0) }}</td></tr>@empty<tr><td colspan="4">No products yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section><div class="title-row"><h2>Low Quantity Stock</h2><a href="{{ route('products.index') }}">See All</a></div>
        <div class="low-list">@forelse($low as $p)<article><span class="delivery-thumb"><small>FAST</small><i>DELIVERY</i></span><div><b>{{ $p->product_name }}</b><small>Remaining Quantity : {{ $p->product_quantity }}</small></div><em>Low</em></article>@empty<p class="muted">No low-stock products.</p>@endforelse</div>
    </section>
</div>
@endsection
