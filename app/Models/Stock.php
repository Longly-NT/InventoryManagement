<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * stock_price = the ORIGINAL / COST price of this stock batch
 * (what it cost to acquire). Compared against transaction_value
 * on a sale to calculate profit.
 */
class Stock extends Model
{
    protected $table = 'tbl_stock';
    protected $primaryKey = 'stock_id';
    public $timestamps = false;

    const CREATED_AT = 'stock_createat';
    const UPDATED_AT = 'stock_lastupdate';

    protected $fillable = [
        'product_id', 'stock_status', 'stock_price',
        'stock_quantity', 'admin_id', 'supplier_id',
    ];

    protected $casts = [
        'stock_createat' => 'datetime',
        'stock_lastupdate' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class, 'stock_id', 'stock_id');
    }

    /**
     * Low-stock threshold used across the app since there is no
     * per-product threshold column in tbl_product.
     */
    public const LOW_STOCK_THRESHOLD = 10;

    /**
     * Work out In-stock / Low-stock / Out-of-stock from a raw quantity.
     */
    public static function statusForQuantity(int $quantity): string
    {
        if ($quantity <= 0) {
            return 'Out-of-stock';
        }

        if ($quantity <= self::LOW_STOCK_THRESHOLD) {
            return 'Low-stock';
        }

        return 'In-stock';
    }
}
