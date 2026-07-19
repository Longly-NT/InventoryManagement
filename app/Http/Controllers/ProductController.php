<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product, Stock, StockTransaction, Supplier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with(['category', 'supplier'])
            ->when($request->search, fn ($q, $s) => $q->where('product_name', 'like', "%$s%"))
            ->when($request->category, fn ($q, $c) => $q->whereIn('category_id', (array) $c))
            ->when($request->status, fn ($q, $s) => $q->whereIn('product_status', (array) $s))
            ->when($request->supplier, fn ($q, $s) => $q->where('supplier_id', $s))
            ->when($request->min_price !== null && $request->min_price !== '', fn ($q) => $q->where('product_price', '>=', $request->min_price))
            ->when($request->max_price !== null && $request->max_price !== '', fn ($q) => $q->where('product_price', '<=', $request->max_price))
            ->when($request->date_from, fn ($q, $d) => $q->whereDate('product_createat', '>=', $d))
            ->when($request->date_to, fn ($q, $d) => $q->whereDate('product_createat', '<=', $d))
            ->when($request->sort === 'top_selling', function ($q) {
                $q->select('tbl_product.*')->selectSub(function ($sub) {
                    $sub->from('tbl_stock_transaction')
                        ->join('tbl_stock', 'tbl_stock.stock_id', '=', 'tbl_stock_transaction.stock_id')
                        ->whereColumn('tbl_stock.product_id', 'tbl_product.product_id')
                        ->where('tbl_stock_transaction.transaction_status', 'Out-of-stock')
                        ->selectRaw('COALESCE(SUM(tbl_stock_transaction.transaction_quantity),0)');
                }, 'sold_quantity')->orderByDesc('sold_quantity')->orderByDesc('product_quantity');
            }, function ($q) {
                $q->orderByDesc('product_createat')->orderByDesc('product_id');
            })
            ->paginate(9)->withQueryString();

        return view('products.index', array_merge($this->base(), compact('products')) + ['categories' => Category::all(), 'suppliers' => Supplier::all()]);
    }

    public function create()
    {
        return view('products.form', array_merge($this->base(), ['product' => new Product, 'categories' => Category::all(), 'suppliers' => Supplier::all()]));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'supplier']);
        return view('products.show', array_merge($this->base(), compact('product')));
    }

    public function store(Request $r)
    {
        $d = $this->productData($r);
        $d['product_status'] = Stock::statusForQuantity($d['product_quantity']);
        $d['product_img'] = $this->imageDataUri($r, 'product_img') ?? '';

        DB::transaction(function () use ($d) {
            $product = Product::create($d);
            if ($d['product_quantity'] > 0) {
                $stock = Stock::create([
                    'product_id' => $product->product_id,
                    'stock_status' => Stock::statusForQuantity($d['product_quantity']),
                    'stock_price' => $d['product_price'],
                    'stock_quantity' => $d['product_quantity'],
                    'admin_id' => session('admin_id'),
                    'supplier_id' => $d['supplier_id'],
                ]);
                StockTransaction::create([
                    'stock_id' => $stock->stock_id,
                    'transaction_status' => 'In-stock',
                    'transaction_value' => $d['product_price'],
                    'transaction_quantity' => $d['product_quantity'],
                    'admin_id' => session('admin_id'),
                    'supplier_id' => $d['supplier_id'],
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function edit(Product $product)
    {
        return view('products.form', array_merge($this->base(), compact('product')) + ['categories' => Category::all(), 'suppliers' => Supplier::all()]);
    }

    public function update(Request $r, Product $product)
    {
        $d = $this->productData($r);
        $oldQuantity = $product->product_quantity;
        $d['product_status'] = Stock::statusForQuantity($d['product_quantity']);
        $d['product_img'] = $this->imageDataUri($r, 'product_img') ?? $product->product_img;

        DB::transaction(function () use ($product, $d, $oldQuantity) {
            $product->update($d);
            $delta = $d['product_quantity'] - $oldQuantity;
            if ($delta !== 0) {
                $stock = Stock::create([
                    'product_id' => $product->product_id,
                    'stock_status' => Stock::statusForQuantity(abs($delta)),
                    'stock_price' => $d['product_price'],
                    'stock_quantity' => $delta,
                    'admin_id' => session('admin_id'),
                    'supplier_id' => $d['supplier_id'],
                ]);
                StockTransaction::create([
                    'stock_id' => $stock->stock_id,
                    'transaction_status' => 'Adjustment',
                    'transaction_value' => $d['product_price'],
                    'transaction_quantity' => $delta,
                    'admin_id' => session('admin_id'),
                    'supplier_id' => $d['supplier_id'],
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->stocks()->exists()) {
            return back()->with('error', 'This product has stock history and cannot be deleted.');
        }
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    private function productData(Request $r): array
    {
        return $r->validate([
            'product_name' => 'required|max:50',
            'product_price' => 'required|numeric|min:0',
            'product_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:tbl_categories,category_id',
            'supplier_id' => 'required|exists:tbl_supplier,supplier_id',
        ]);
    }
}
