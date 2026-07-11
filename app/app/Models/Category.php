<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'tbl_categories';
    protected $primaryKey = 'category_id';
    public $timestamps = false;

    const CREATED_AT = 'category_createat';

    protected $fillable = ['category_name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'category_id');
    }

    public function suppliers()
    {
        return $this->hasMany(Supplier::class, 'category_id', 'category_id');
    }
}
