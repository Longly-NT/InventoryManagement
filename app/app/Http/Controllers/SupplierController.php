<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Feature/Function: Supplier Management
 * Related tables: tbl_supplier, tbl_categories
 */
class SupplierController extends Controller
{
    /**
     * 5.2 View All Suppliers
     * GET /api/suppliers
     */
    public function index()
    {
        $suppliers = Supplier::with('category')
            ->orderBy('supplier_id')
            ->get()
            ->map(function ($s) {
                return [
                    'supplier_id'     => $s->supplier_id,
                    'Supplier Name'   => $s->supplier_name,
                    'Category'        => $s->category->category_name ?? null,
                    'Contact Number'  => $s->supplier_phone,
                    'Email'           => $s->supplier_email,
                ];
            });

        return response()->json($suppliers);
    }

    /**
     * 5.1 Add New Supplier
     * POST /api/suppliers
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'supplier_name'  => 'required|string|max:50',
            'supplier_phone' => 'required|string|max:20',
            'supplier_email' => 'required|email',
            'category_id'    => 'required|exists:tbl_categories,category_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $supplier = Supplier::create([
            'supplier_name'  => $request->supplier_name,
            'supplier_img'   => $request->supplier_img ?? '',
            'supplier_phone' => $request->supplier_phone,
            'supplier_email' => $request->supplier_email,
            'category_id'    => $request->category_id,
        ]);

        return response()->json(['message' => 'Supplier created', 'supplier' => $supplier], 201);
    }

    /**
     * 5.3 View Single Supplier Details
     * GET /api/suppliers/{supplier}
     */
    public function show(Supplier $supplier)
    {
        $supplier->load('category');

        return response()->json([
            'Supplier name'   => $supplier->supplier_name,
            'Product category' => $supplier->category->category_name ?? null,
            'Contact Number'  => $supplier->supplier_phone,
            'Gmail Address'   => $supplier->supplier_email,
        ]);
    }

    /**
     * 5.4 Edit Supplier
     * PUT /api/suppliers/{supplier}
     */
    public function update(Request $request, Supplier $supplier)
    {
        $validator = Validator::make($request->all(), [
            'supplier_name'  => 'sometimes|string|max:50',
            'supplier_phone' => 'sometimes|string|max:20',
            'supplier_email' => 'sometimes|email',
            'category_id'    => 'sometimes|exists:tbl_categories,category_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $supplier->update($request->only([
            'supplier_name', 'supplier_phone', 'supplier_email', 'category_id',
        ]));

        return response()->json(['message' => 'Supplier updated', 'supplier' => $supplier]);
    }

    /**
     * 5.5 Delete Supplier
     * DELETE /api/suppliers/{supplier}
     */
    public function destroy(Supplier $supplier)
    {
        // tbl_product, tbl_stock, tbl_stock_transaction all reference
        // supplier_id via foreign key, so this throws a QueryException
        // if the supplier still has related records.
        $supplier->delete();

        return response()->json(['message' => 'Supplier deleted']);
    }
}
