<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * transaction_value = the price this stock was actually bought-in
 * or sold-out at, in THIS specific transaction. On an 'Out-of-stock'
 * (sale) transaction, comparing transaction_value against the related
 * tbl_stock.stock_price gives the profit:
 *   (transaction_value - stock_price) * transaction_quantity
 */
class StockTransaction extends Model
{
    protected $table = 'tbl_stock_transaction';
    protected $primaryKey = 'transaction_id';
    public $timestamps = false;

    const UPDATED_AT = 'transaction_updateat';

    protected $fillable = [
        'stock_id', 'transaction_status', 'transaction_value',
        'transaction_quantity', 'admin_id', 'supplier_id',
    ];

    protected $casts = ['transaction_updateat' => 'datetime'];

    public function stock()
    {
        return $this->belongsTo(Stock::class, 'stock_id', 'stock_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }
}
