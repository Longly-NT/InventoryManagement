<?php

namespace App\Http\Controllers;

use App\Models\StockTransaction;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $r)
    {
        $transactions = StockTransaction::with(['stock.product', 'supplier', 'admin'])
            ->when($r->type, fn ($q, $t) => $q->where('transaction_status', $t))
            ->orderByDesc('transaction_id')->paginate(10)->withQueryString();

        return view('tracking', array_merge($this->base(), compact('transactions')));
    }
}
