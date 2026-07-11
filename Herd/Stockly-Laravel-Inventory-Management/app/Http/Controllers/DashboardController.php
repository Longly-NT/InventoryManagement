<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * Feature/Function: Dashboard (Sales Overview)
 * Related tables: tbl_stock_transaction, tbl_stock, tbl_product, tbl_admin
 *
 * Sales / Cost / Revenue are derived entirely from tbl_stock (original
 * cost, stock_price) and tbl_stock_transaction (actual sale price,
 * transaction_value) -- no separate cost column on tbl_product is needed.
 *
 * Example: stock cost $5 (stock_price), sold for $7 (transaction_value)
 *          -> profit of $2 per unit.
 */
class DashboardController extends Controller
{
    /**
     * 7.1 Sales Overview KPI Cards
     * GET /api/dashboard/overview
     */
    public function overview()
    {
        $sales = DB::table('tbl_stock_transaction as t')
            ->where('t.transaction_status', 'Out-of-stock')
            ->selectRaw('SUM(t.transaction_value * t.transaction_quantity) AS total')
            ->value('total');

        $cost = DB::table('tbl_stock_transaction as t')
            ->join('tbl_stock as s', 't.stock_id', '=', 's.stock_id')
            ->where('t.transaction_status', 'Out-of-stock')
            ->selectRaw('SUM(s.stock_price * t.transaction_quantity) AS total')
            ->value('total');

        $revenue = DB::table('tbl_stock_transaction as t')
            ->join('tbl_stock as s', 't.stock_id', '=', 's.stock_id')
            ->where('t.transaction_status', 'Out-of-stock')
            ->selectRaw('SUM((t.transaction_value - s.stock_price) * t.transaction_quantity) AS total')
            ->value('total');

        return response()->json([
            'Sales'   => (float) ($sales ?? 0),
            'Cost'    => (float) ($cost ?? 0),
            'Revenue' => (float) ($revenue ?? 0),
        ]);
    }

    /**
     * 7.2 Top Selling Stock
     * GET /api/dashboard/top-selling
     */
    public function topSelling()
    {
        $rows = DB::table('tbl_stock_transaction as t')
            ->join('tbl_stock as s', 't.stock_id', '=', 's.stock_id')
            ->join('tbl_product as p', 's.product_id', '=', 'p.product_id')
            ->where('t.transaction_status', 'Out-of-stock')
            ->groupBy('p.product_id', 'p.product_name', 's.stock_quantity', 'p.product_price')
            ->orderByDesc('Sold Quantity')
            ->select([
                'p.product_name as Name',
                DB::raw('SUM(t.transaction_quantity) as `Sold Quantity`'),
                's.stock_quantity as `Remaining Quantity`',
                'p.product_price as Price',
            ])
            ->get();

        return response()->json($rows);
    }

    /**
     * 7.3 Low Quantity Stock
     * GET /api/dashboard/low-stock
     */
    public function lowStock()
    {
        $rows = DB::table('tbl_stock as s')
            ->join('tbl_product as p', 's.product_id', '=', 'p.product_id')
            ->join('tbl_admin as a', 's.admin_id', '=', 'a.admin_id')
            ->whereIn('s.stock_status', ['Low-stock', 'Out-of-stock'])
            ->orderBy('s.stock_quantity')
            ->select([
                'p.product_img as Image',
                'p.product_name as `Item name`',
                's.stock_quantity as `Remaining Quantity`',
                's.stock_status as Status',
                'a.admin_name as `Added by`',
            ])
            ->get();

        return response()->json($rows);
    }
}
