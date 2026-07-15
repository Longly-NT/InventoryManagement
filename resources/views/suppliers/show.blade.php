@extends('layouts.app')
@section('title','Supplier Info')
@section('content')
<div class="info-page-header"><div><h1>Supplier Info</h1><p>View complete supplier details</p></div><div><a class="secondary" href="{{ route('suppliers.index') }}">Back</a><a class="primary" href="{{ route('suppliers.edit',$supplier) }}">Edit Supplier</a></div></div>
<section class="info-panel supplier-info">
    <div class="info-image"><div class="person-placeholder"><span></span></div><h2>{{ $supplier->supplier_name }}</h2><small>Supplier</small></div>
    <div class="info-details"><h3>Supplier Details</h3>
        <div><span>Supplier ID</span><b>{{ str_pad($supplier->supplier_id,3,'0',STR_PAD_LEFT) }}</b></div>
        <div><span>Full Name</span><b>{{ $supplier->supplier_name }}</b></div>
        <div><span>Category</span><b>{{ $supplier->category?->category_name }}</b></div>
        <div><span>Contact Number</span><b>{{ $supplier->supplier_phone }}</b></div>
        <div><span>Email Address</span><b>{{ $supplier->supplier_email }}</b></div>
        <div><span>Products Supplied</span><b>{{ $supplier->products->count() }}</b></div>
    </div>
</section>
@endsection
