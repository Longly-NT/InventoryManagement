<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Feature/Function: Product Management
 * Related tables: tbl_product, tbl_categories, tbl_supplier
 */
class ProductController extends Controller
{
    /**
     * 3.2 View / Display All Products
     * 3.3 Search Products        -> ?search=laptop
     * 3.4 Filter Products        -> ?category=Electronics&supplier=Tech World Co.&status=In-stock&min_price=0&max_price=2000
     * GET /api/products
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'supplier']);

        // 3.3 Search
        if ($request->filled('search')) {
            $query->where('product_name', 'like', '%' . $request->search . '%');
        }

        // 3.4 Filters -- only applied if the Admin actually selected them
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('category_name', $request->category);
            });
        }

        if ($request->filled('supplier')) {
            $query->whereHas('supplier', function ($q) use ($request) {
                $q->where('supplier_name', $request->supplier);
            });
        }

        if ($request->filled('status')) {
            $query->where('product_status', $request->status);
        }

        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('product_price', [$request->min_price, $request->max_price]);
        }

        $products = $query->orderBy('product_id')->get()->map(function ($p) {
            return [
                'product_id'      => $p->product_id,
                'Products'        => $p->product_name,
                'Quantity'        => $p->product_quantity,
                'Price'           => $p->product_price,
                'Category'        => $p->category->category_name ?? null,
                'Supplier'        => $p->supplier->supplier_name ?? null,
                'Availability'    => $p->product_status,
            ];
        });

        return response()->json($products);
    }

    /**
     * 3.1 Add New Product
     * POST /api/products
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_name'     => 'required|string|max:50',
            'product_price'    => 'required|numeric|min:0',
            'category_id'      => 'required|exists:tbl_categories,category_id',
            'product_quantity' => 'required|integer|min:0',
            'supplier_id'      => 'required|exists:tbl_supplier,supplier_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $product = Product::create([
            'product_name'     => $request->product_name,
            'product_price'    => $request->product_price,
            'product_img'      => $request->product_img ?? '',
            'category_id'      => $request->category_id,
            'product_quantity' => $request->product_quantity,
            'product_status'   => \App\Models\Stock::statusForQuantity($request->product_quantity),
            'supplier_id'      => $request->supplier_id,
        ]);

        return response()->json(['message' => 'Product created', 'product' => $product], 201);
    }

    /**
     * 3.5 View Single Product Details
     * GET /api/products/{product}
     */
    public function show(Product $product)
    {
        $product->load(['category', 'supplier']);

        return response()->json([
            'Product ID'       => $product->product_id,
            'Product name'     => $product->product_name,
            'Product category' => $product->category->category_name ?? null,
            'Product Quantity' => $product->product_quantity,
            'Availability'     => $product->product_status,
            'Supplier name'    => $product->supplier->supplier_name ?? null,
            'Contact Number'   => $product->supplier->supplier_phone ?? null,
            'Image'            => $product->product_img,
        ]);
    }

    /**
     * 3.6 Edit Product
     * PUT /api/products/{product}
     */
    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_name'  => 'sometimes|string|max:50',
            'product_price' => 'sometimes|numeric|min:0',
            'category_id'   => 'sometimes|exists:tbl_categories,category_id',
            'supplier_id'   => 'sometimes|exists:tbl_supplier,supplier_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        $product->update($request->only([
            'product_name', 'product_price', 'category_id', 'supplier_id',
        ]));

        return response()->json(['message' => 'Product updated', 'product' => $product]);
    }

    /**
     * 3.7 Delete Product
     * DELETE /api/products/{product}
     */
    public function destroy(Product $product)
    {
        // tbl_stock references product_id via foreign key, so this will
        // throw a QueryException if the product still has stock history.
        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }
}
