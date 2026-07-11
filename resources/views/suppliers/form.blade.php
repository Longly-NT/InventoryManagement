@extends('layouts.app') @section('title', $supplier->exists ? 'Edit Supplier' : 'Add Supplier') @section('content')<div
        class="page-head">
        <div><span class="eyebrow">SUPPLIER MANAGEMENT</span>
            <h1>{{ $supplier->exists ? 'Edit supplier' : 'Add new supplier' }}</h1>
        </div><a class="secondary" href="{{ route('suppliers.index') }}">← Back</a>
    </div>
    <form class="card form-grid" method="POST"
        action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}">@csrf
        @if($supplier->exists)@method('PUT')@endif<label>Supplier name<input name="supplier_name"
                value="{{ old('supplier_name', $supplier->supplier_name) }}" required></label><label>Category<select
                name="category_id" required>@foreach($categories as $c)<option value="{{ $c->category_id }}"
                    @selected(old('category_id', $supplier->category_id) == $c->category_id)>{{ $c->category_name }}</option>
                @endforeach</select></label><label>Contact number<input name="supplier_phone"
                value="{{ old('supplier_phone', $supplier->supplier_phone) }}" required></label><label>Email<input
                type="email" name="supplier_email" value="{{ old('supplier_email', $supplier->supplier_email) }}"
                required></label><label>Image URL (optional)<input name="supplier_img"
                value="{{ old('supplier_img', $supplier->supplier_img) }}"></label>
        <div class="form-actions"><a class="secondary" href="{{ route('suppliers.index') }}">Cancel</a><button
                class="primary">Save supplier</button></div>
</form>@endsection