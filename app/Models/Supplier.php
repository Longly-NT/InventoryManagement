<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'tbl_supplier';
    protected $primaryKey = 'supplier_id';
    public $timestamps = false;

    protected $fillable = [
        'supplier_name', 'supplier_img', 'supplier_phone',
        'supplier_email', 'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'supplier_id', 'supplier_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'supplier_id', 'supplier_id');
    }

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class, 'supplier_id', 'supplier_id');
    }
}
