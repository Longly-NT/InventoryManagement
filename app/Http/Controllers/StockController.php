<?php

namespace App\Http\Controllers;

use App\Models\{Product, Stock, StockTransaction, Supplier};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $r)
    {
        $stocks = Stock::with(['product', 'supplier', 'admin'])
            ->when($r->search, fn ($q, $s) => $q->whereHas('product', fn ($p) => $p->where('product_name', 'like', "%$s%")))
            ->orderByDesc('stock_id')->paginate(9)->withQueryString();

        $stockValue = Stock::query()->selectRaw('COALESCE(SUM(stock_price * stock_quantity),0) total')->value('total');
        $availableStocks = Stock::with(['product', 'supplier'])->where('stock_quantity', '>', 0)->orderBy('product_id')->get();

        return view('stock.index', array_merge($this->base(), compact('stocks', 'stockValue', 'availableStocks')) + ['products' => Product::all(), 'suppliers' => Supplier::all()]);
    }

    public function stockIn(Request $r)
    {
        $d = $r->validate([
            'product_id' => 'required|exists:tbl_product,product_id',
            'quantity' => 'required|integer|min:1',
            'stock_price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:tbl_supplier,supplier_id',
        ]);

        DB::transaction(function () use ($d) {
            $p = Product::lockForUpdate()->findOrFail($d['product_id']);
            $p->increment('product_quantity', $d['quantity']);
            $p->update(['product_status' => Stock::statusForQuantity($p->product_quantity)]);

            $s = Stock::create([
                'product_id' => $p->product_id,
                'stock_status' => Stock::statusForQuantity($d['quantity']),
                'stock_price' => $d['stock_price'],
                'stock_quantity' => $d['quantity'],
                'admin_id' => session('admin_id'),
                'supplier_id' => $d['supplier_id'],
            ]);
            StockTransaction::create([
                'stock_id' => $s->stock_id,
                'transaction_status' => 'In-stock',
                'transaction_value' => $d['stock_price'],
                'transaction_quantity' => $d['quantity'],
                'admin_id' => session('admin_id'),
                'supplier_id' => $d['supplier_id'],
            ]);
        });

        return back()->with('success', 'Stock added successfully.');
    }

    public function stockOut(Request $r)
    {
        $d = $r->validate([
            'stock_id' => 'required|exists:tbl_stock,stock_id',
            'quantity' => 'required|integer|min:1',
            'sale_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($d) {
                $s = Stock::lockForUpdate()->findOrFail($d['stock_id']);
                if ($s->stock_quantity < $d['quantity']) {
                    throw new \RuntimeException('Insufficient stock quantity.');
                }
                $s->decrement('stock_quantity', $d['quantity']);
                $s->update(['stock_status' => Stock::statusForQuantity($s->stock_quantity)]);

                $p = Product::lockForUpdate()->findOrFail($s->product_id);
                $p->decrement('product_quantity', $d['quantity']);
                $p->update(['product_status' => Stock::statusForQuantity($p->product_quantity)]);

                StockTransaction::create([
                    'stock_id' => $s->stock_id,
                    'transaction_status' => 'Out-of-stock',
                    'transaction_value' => $d['sale_price'],
                    'transaction_quantity' => $d['quantity'],
                    'admin_id' => session('admin_id'),
                    'supplier_id' => $s->supplier_id,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Stock removed successfully.');
    }
}
