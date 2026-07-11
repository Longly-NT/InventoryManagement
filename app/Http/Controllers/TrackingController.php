<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Feature/Function: Tracking & History
 * Related tables: tbl_stock_transaction, tbl_stock, tbl_product, tbl_admin
 */
class TrackingController extends Controller
{
    /**
     * 6.1 View Summary Cards (This Month)
     * GET /api/tracking/summary
     */
    public function summary()
    {
        $totalIn = DB::table('tbl_stock_transaction')
            ->where('transaction_status', 'In-stock')
            ->whereMonth('transaction_updateat', now()->month)
            ->whereYear('transaction_updateat', now()->year)
            ->sum('transaction_quantity');

        $totalOut = DB::table('tbl_stock_transaction')
            ->where('transaction_status', 'Out-of-stock')
            ->whereMonth('transaction_updateat', now()->month)
            ->whereYear('transaction_updateat', now()->year)
            ->sum('transaction_quantity');

        return response()->json([
            'Total In'  => (int) $totalIn,
            'Total Out' => (int) $totalOut,
        ]);
    }

    /**
     * 6.2 View Transaction Table
     * 6.3 Filter Transactions -> ?type=Out-of-stock&product=Laptop HP 15&staff=Bunlong&date=2026-07-05
     * GET /api/tracking
     */
    public function index(Request $request)
    {
        $query = StockTransaction::with(['stock.product', 'admin']);

        // 6.3 Filters -- only applied if the Admin actually selected them
        if ($request->filled('type')) {
            $query->where('transaction_status', $request->type);
        }

        if ($request->filled('product')) {
            $query->whereHas('stock.product', function ($q) use ($request) {
                $q->where('product_name', $request->product);
            });
        }

        if ($request->filled('staff')) {
            $query->whereHas('admin', function ($q) use ($request) {
                $q->where('admin_name', $request->staff);
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('transaction_updateat', $request->date);
        }

        $transactions = $query->orderByDesc('transaction_updateat')->get()->map(function ($t) {
            return [
                'Date'     => $t->transaction_updateat,
                'Products' => $t->stock->product->product_name ?? null,
                'Type'     => $t->transaction_status,
                'Quantity' => $t->transaction_quantity,
                'Value'    => $t->transaction_value,
                'Staff'    => $t->admin->admin_name ?? null,
            ];
        });

        return response()->json($transactions);
    }
}
