<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * Feature/Function: Stock Management
 * Related tables: tbl_stock, tbl_stock_transaction, tbl_product, tbl_supplier, tbl_admin
 *
 * stock_price (tbl_stock) = ORIGINAL / COST price of the batch.
 * transaction_value (tbl_stock_transaction) = price at the moment of
 * that specific stock-in or stock-out event.
 */
class StockController extends Controller
{
    /**
     * 4.1 View Overall Stock Summary Cards
     * GET /api/stock/summary
     */
    public function summary()
    {
        $totalStockValue = DB::table('tbl_stock')
            ->selectRaw('SUM(stock_price * stock_quantity) AS total')
            ->value('total');

        $totalProducts = DB::table('tbl_product')->count();

        $inStock = DB::table('tbl_stock')
            ->where('stock_status', 'In-stock')
            ->sum('stock_quantity');

        $lowStock = DB::table('tbl_stock')
            ->where('stock_status', 'Low-stock')
            ->count();

        return response()->json([
            'Total Stock Value' => (float) $totalStockValue,
            'Total Products'    => $totalProducts,
            'In-Stock'          => (int) $inStock,
            'Low-Stock'         => $lowStock,
        ]);
    }

    /**
     * 4.2 View Stock Table
     * GET /api/stock
     */
    public function index()
    {
        $stock = Stock::with(['product', 'supplier', 'admin'])
            ->orderByDesc('stock_lastupdate')
            ->get()
            ->map(function ($s) {
                return [
                    'stock_id'     => $s->stock_id,
                    'Products'     => $s->product->product_name ?? null,
                    'Price'        => $s->stock_price,
                    'Quantity'     => $s->stock_quantity,
                    'Date'         => $s->stock_lastupdate,
                    'Availability' => $s->stock_status,
                    'Supplier'     => $s->supplier->supplier_name ?? null,
                    'Added by'     => $s->admin->admin_name ?? null,
                ];
            });

        return response()->json($stock);
    }

    /**
     * 4.3 Stock In (Restocking)
     * POST /api/stock/in
     * Body: { product_id, supplier_id, quantity, price, admin_id }
     */
    public function stockIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id'  => 'required|exists:tbl_product,product_id',
            'supplier_id' => 'required|exists:tbl_supplier,supplier_id',
            'quantity'    => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
            'admin_id'    => 'required|exists:tbl_admin,admin_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        return DB::transaction(function () use ($request) {
            $stock = Stock::where('product_id', $request->product_id)
                ->where('supplier_id', $request->supplier_id)
                ->lockForUpdate()
                ->first();

            if (!$stock) {
                // First time this product/supplier combination is stocked
                $stock = Stock::create([
                    'product_id'   => $request->product_id,
                    'supplier_id'  => $request->supplier_id,
                    'stock_status' => Stock::statusForQuantity($request->quantity),
                    'stock_price'  => $request->price,
                    'stock_quantity' => $request->quantity,
                    'admin_id'     => $request->admin_id,
                ]);
            } else {
                $newQuantity = $stock->stock_quantity + $request->quantity;

                $stock->update([
                    'stock_quantity' => $newQuantity,
                    'stock_status'   => Stock::statusForQuantity($newQuantity),
                    'admin_id'       => $request->admin_id,
                ]);
            }

            $transaction = StockTransaction::create([
                'stock_id'             => $stock->stock_id,
                'transaction_status'   => 'In-stock',
                'transaction_value'    => $request->price,
                'transaction_quantity' => $request->quantity,
                'admin_id'             => $request->admin_id,
                'supplier_id'          => $request->supplier_id,
            ]);

            return response()->json([
                'message'     => 'Stock in recorded',
                'stock'       => $stock->fresh(),
                'transaction' => $transaction,
            ], 201);
        });
    }

    /**
     * 4.4 Stock Out (Sale / Removal)
     * POST /api/stock/out
     * Body: { stock_id, quantity, sale_price, admin_id }
     */
    public function stockOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'stock_id'   => 'required|exists:tbl_stock,stock_id',
            'quantity'   => 'required|integer|min:1',
            'sale_price' => 'required|numeric|min:0',
            'admin_id'   => 'required|exists:tbl_admin,admin_id',
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()], 422);
        }

        return DB::transaction(function () use ($request) {
            $stock = Stock::lockForUpdate()->findOrFail($request->stock_id);

            if ($stock->stock_quantity < $request->quantity) {
                return response()->json(['message' => 'Not enough stock available'], 422);
            }

            $newQuantity = $stock->stock_quantity - $request->quantity;

            $stock->update([
                'stock_quantity' => $newQuantity,
                'stock_status'   => Stock::statusForQuantity($newQuantity),
                'admin_id'       => $request->admin_id,
            ]);

            $transaction = StockTransaction::create([
                'stock_id'             => $stock->stock_id,
                'transaction_status'   => 'Out-of-stock',
                'transaction_value'    => $request->sale_price,
                'transaction_quantity' => $request->quantity,
                'admin_id'             => $request->admin_id,
                'supplier_id'          => $stock->supplier_id,
            ]);

            return response()->json([
                'message'     => 'Stock out recorded',
                'stock'       => $stock->fresh(),
                'transaction' => $transaction,
            ], 201);
        });
    }
}
