@extends('layouts.app') @section('title', 'Suppliers') @section('content')<div class="title-row actions">
        <h1>Suppliers</h1>
        <div><a class="primary" href="{{ route('suppliers.create') }}">Add Supplier</a></div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Supplier Name</th>
                    <th>Category</th>
                    <th>Contact Number</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>@forelse($suppliers as $s)<tr>
                <td><b>{{ $s->supplier_name }}</b></td>
                <td>{{ $s->category?->category_name }}</td>
                <td>{{ $s->supplier_phone }}</td>
                <td>{{ $s->supplier_email }}</td>
                <td class="row-actions"><a href="{{ route('suppliers.edit', $s) }}">✎</a>
                    <form method="POST" action="{{ route('suppliers.destroy', $s) }}" onsubmit="return confirmDelete()">
                        @csrf @method('DELETE')<button>⌫</button></form>
                </td>
            </tr>@empty<tr>
                    <td colspan="5" class="empty">No suppliers found.</td>
                </tr>@endforelse</tbody>
        </table>
</div>{{ $suppliers->links('partials.pagination') }}@endsection