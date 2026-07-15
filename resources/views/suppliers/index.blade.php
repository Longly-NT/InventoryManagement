@extends('layouts.app')
@section('title','Supplier')
@section('content')
<div class="title-row actions supplier-title"><h1>Suppliers</h1><div><a class="primary" href="{{ route('suppliers.create') }}">Add Supplier</a><button class="secondary filter-button" type="button"><span>≡</span> Filters</button></div></div>
<div class="table-wrap"><table><thead><tr><th>Supplier Name</th><th>Category</th><th>Contact Number</th><th>Email</th><th>Action</th></tr></thead><tbody>
@forelse($suppliers as $s)<tr><td>{{ $s->supplier_name }}</td><td>{{ $s->category?->category_name }}</td><td>{{ $s->supplier_phone }}</td><td>{{ $s->supplier_email }}</td><td class="row-actions"><a title="View" href="{{ route('suppliers.show',$s) }}"><svg viewBox="0 0 24 24"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12z"/><circle cx="12" cy="12" r="2.5"/></svg></a><a title="Edit" href="{{ route('suppliers.edit',$s) }}"><svg viewBox="0 0 24 24"><path d="M4 20l4.2-1 10.7-10.7-3.2-3.2L5 15.8zM14.7 6.1l3.2 3.2"/></svg></a><button type="button" title="Delete" class="delete-trigger" data-action="{{ route('suppliers.destroy',$s) }}" data-name="{{ $s->supplier_name }}"><svg viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M7 7l1 13h8l1-13M10 11v5M14 11v5"/></svg></button></td></tr>
@empty<tr><td colspan="5" class="empty">No suppliers found.</td></tr>@endforelse
</tbody></table></div>
{{ $suppliers->links('partials.pagination') }}
<dialog id="delete-dialog" class="confirm-dialog"><form id="delete-form" method="POST">@csrf @method('DELETE')<div class="warning-icon">!</div><h2>Delete Supplier?</h2><p>Are you sure you want to delete <b id="delete-name"></b>? This action cannot be undone.</p><div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button class="danger">Delete Supplier</button></div></form></dialog>
@endsection
