@extends('layouts.app') @section('title', 'Tracking & History') @section('content')<div class="page-head">
        <div><span class="eyebrow">REPORTS</span>
            <h1>Tracking & History</h1>
            <p class="muted">Review every inventory movement and account activity.</p>
        </div><button class="secondary" onclick="window.print()">⇩ Export report</button>
    </div>
    <form class="filter-tabs"><a class="{{ !request('type') ? 'active' : '' }}" href="{{ route('tracking') }}">All
            activity</a><a class="{{ request('type') === 'In-stock' ? 'active' : '' }}"
            href="{{ route('tracking', ['type' => 'In-stock']) }}">Stock in</a><a
            class="{{ request('type') === 'Out-of-stock' ? 'active' : '' }}"
            href="{{ route('tracking', ['type' => 'Out-of-stock']) }}">Stock out</a><a
            class="{{ request('type') === 'Adjustment' ? 'active' : '' }}"
            href="{{ route('tracking', ['type' => 'Adjustment']) }}">Adjustments</a></form>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Product</th>
                    <th>Activity</th>
                    <th>Quantity</th>
                    <th>Value</th>
                    <th>User</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>@forelse($transactions as $t)<tr>
                <td>STK-{{ str_pad($t->transaction_id, 5, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $t->stock?->product?->product_name }}</td>
                <td><span class="activity">{{ $t->transaction_status }}</span></td>
                <td>{{ $t->transaction_quantity }}</td>
                <td>${{ number_format($t->transaction_value, 2) }}</td>
                <td>{{ $t->admin?->admin_name }}</td>
                <td>{{ optional($t->transaction_updateat)->format('d M Y, h:i A') ?? '—' }}</td>
            </tr>@empty<tr>
                    <td colspan="7" class="empty">No transactions yet.</td>
                </tr>@endforelse</tbody>
        </table>
</div>{{ $transactions->links('partials.pagination') }}@endsection