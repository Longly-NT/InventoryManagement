@extends('layouts.app')
@section('title','Supplier Info')
@section('content')
<div class="detail-header">
    <h1>{{ $supplier->supplier_name }}</h1>
    <div class="actions">
        <a class="secondary" href="{{ route('suppliers.edit',$supplier) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 20l4.2-1 10.7-10.7-3.2-3.2L5 15.8zM14.7 6.1l3.2 3.2"/></svg> Edit</a>
        <button type="button" class="danger delete-trigger" data-action="{{ route('suppliers.destroy',$supplier) }}" data-name="{{ $supplier->supplier_name }}">Delete</button>
    </div>
</div>
<div class="detail-card">
    <div class="detail-tabs"><span class="active">Overview</span></div>
    <div class="detail-body">
        <div class="detail-main">
            <h4>Primary Details</h4>
            <div class="detail-grid">
                <div><span>Supplier name</span><b>{{ $supplier->supplier_name }}</b></div>
                <div><span>Product category</span><b>{{ $supplier->category?->category_name }}</b></div>
                <div><span>Contact Number</span><b>{{ $supplier->supplier_phone }}</b></div>
                <div><span>Email Address</span><b>{{ $supplier->supplier_email }}</b></div>
            </div>
        </div>
        <div class="detail-photo person">
            @if($supplier->supplier_img)
                <img src="{{ $supplier->supplier_img }}" alt="{{ $supplier->supplier_name }}">
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.5-7 8-7s8 3 8 7"/></svg>
            @endif
        </div>
    </div>
</div>
<dialog id="delete-dialog" class="confirm-dialog"><form id="delete-form" method="POST">@csrf @method('DELETE')<div class="warning-icon">!</div><h2>Delete Supplier?</h2><p>Are you sure you want to delete <b id="delete-name"></b>? This action cannot be undone.</p><div class="form-actions"><button type="button" class="secondary close-dialog">Cancel</button><button class="danger">Delete Supplier</button></div></form></dialog>
@endsection
