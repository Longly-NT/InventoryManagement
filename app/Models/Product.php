<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'tbl_product';
    protected $primaryKey = 'product_id';
    public $timestamps = false;

    const CREATED_AT = 'product_createat';
    const UPDATED_AT = 'product_updateat';

    protected $fillable = [
        'product_name', 'product_price', 'product_img', 'category_id',
        'product_quantity', 'product_status', 'supplier_id',
    ];

    protected $casts = [
        'product_createat' => 'datetime',
        'product_updateat' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'product_id', 'product_id');
    }
}