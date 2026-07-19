<?php

namespace App\Http\Controllers;

use App\Models\{Product, Stock, StockTransaction};

class DashboardController extends Controller
{
    public function index()
    {
        $out = StockTransaction::where('transaction_status', 'Out-of-stock');

        $sales = (clone $out)->sum('transaction_quantity');
        $revenue = (clone $out)->selectRaw('COALESCE(SUM(transaction_quantity*transaction_value),0) total')->value('total');
        $cost = (clone $out)->join('tbl_stock', 'tbl_stock.stock_id', '=', 'tbl_stock_transaction.stock_id')
            ->selectRaw('COALESCE(SUM(transaction_quantity*stock_price),0) total')->value('total');

        $top = Product::query()->select('tbl_product.*')->selectSub(function ($query) {
            $query->from('tbl_stock_transaction')
                ->join('tbl_stock', 'tbl_stock.stock_id', '=', 'tbl_stock_transaction.stock_id')
                ->whereColumn('tbl_stock.product_id', 'tbl_product.product_id')
                ->where('tbl_stock_transaction.transaction_status', 'Out-of-stock')
                ->selectRaw('COALESCE(SUM(tbl_stock_transaction.transaction_quantity),0)');
        }, 'sold_quantity')->orderByDesc('sold_quantity')->orderByDesc('product_quantity')->limit(8)->get();

        $low = Product::where('product_quantity', '<=', Stock::LOW_STOCK_THRESHOLD)->orderBy('product_quantity')->limit(6)->get();

        return view('dashboard', array_merge($this->base(), compact('sales', 'revenue', 'cost', 'top', 'low')));
    }
}
