<?php

namespace App\Http\Controllers;

use App\Models\{Category, Supplier};
use Illuminate\Http\Request;

class SupplierWebController extends Controller
{
    public function index(Request $r)
    {
        $suppliers = Supplier::with('category')
            ->when($r->search, fn ($q, $s) => $q->where('supplier_name', 'like', "%$s%"))
            ->when($r->category, fn ($q, $c) => $q->whereIn('category_id', (array) $c))
            ->when($r->supplier, fn ($q, $s) => $q->where('supplier_id', $s))
            ->paginate(9)->withQueryString();

        return view('suppliers.index', array_merge($this->base(), compact('suppliers')) + ['categories' => Category::all()]);
    }

    public function create()
    {
        return view('suppliers.form', array_merge($this->base(), ['supplier' => new Supplier, 'categories' => Category::all()]));
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['category', 'products']);
        return view('suppliers.show', array_merge($this->base(), compact('supplier')));
    }

    public function store(Request $r)
    {
        $d = $this->validated($r);
        $d['supplier_img'] = $this->imageDataUri($r, 'supplier_img') ?? '';
        Supplier::create($d);
        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.form', array_merge($this->base(), compact('supplier')) + ['categories' => Category::all()]);
    }

    public function update(Request $r, Supplier $supplier)
    {
        $d = $this->validated($r);
        $d['supplier_img'] = $this->imageDataUri($r, 'supplier_img') ?? $supplier->supplier_img;
        $supplier->update($d);
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->products()->exists() || $supplier->stocks()->exists() || $supplier->transactions()->exists()) {
            return back()->with('error', 'This supplier has associated products or stock history and cannot be deleted.');
        }
        $supplier->delete();
        return back()->with('success', 'Supplier deleted.');
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'supplier_name' => 'required|max:50',
            'supplier_phone' => 'required|max:20',
            'supplier_email' => 'required|email|max:150',
            'category_id' => 'required|exists:tbl_categories,category_id',
        ]);
    }
}
