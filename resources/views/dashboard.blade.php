@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<h1>Sales Overview</h1>
<div class="sales-strip">
    <article class="sales">
        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 7v10l9 4 9-4V7"/><path d="M12 11v10"/></svg></i>
        <div><b>{{ number_format($sales) }}</b><span>Units Sold</span></div>
    </article>
    <article class="revenue">
        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></i>
        <div><b>${{ number_format($revenue,0) }}</b><span>Revenue</span></div>
    </article>
    <article class="profit">
        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 7-8"/><path d="M14 7h6v6"/></svg></i>
        <div><b>${{ number_format($revenue-$cost,0) }}</b><span>Profit</span></div>
    </article>
    <article class="cost">
        <i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18"/><circle cx="16" cy="14" r="1.3" fill="currentColor" stroke="none"/></svg></i>
        <div><b>${{ number_format($cost,0) }}</b><span>Cost</span></div>
    </article>
</div>
<div class="dashboard-grid">
    <section><div class="title-row"><h2>Top Selling Stock</h2><a href="{{ route('products.index', ['sort' => 'top_selling']) }}">See All</a></div>
        <div class="table-wrap"><table><thead><tr><th>Name</th><th>Sold Quantity</th><th>Remaining Quantity</th><th>Price</th></tr></thead><tbody>
        @forelse($top as $p)<tr><td>{{ $p->product_name }}</td><td>{{ $p->sold_quantity }}</td><td>{{ $p->product_quantity }}</td><td>${{ number_format($p->product_price,0) }}</td></tr>@empty<tr><td colspan="4">No products yet.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section><div class="title-row"><h2>Low Quantity Stock</h2><a href="{{ route('products.index', ['status' => ['Low-stock','Out-of-stock']]) }}">See All</a></div>
        <div class="low-list">@forelse($low as $p)<article><span class="delivery-thumb"><small>FAST</small><i>DELIVERY</i></span><div><b>{{ $p->product_name }}</b><small>Remaining Quantity : {{ $p->product_quantity }}</small></div><em>Low</em></article>@empty<p class="muted">No low-stock products.</p>@endforelse</div>
    </section>
</div>
@endsection
