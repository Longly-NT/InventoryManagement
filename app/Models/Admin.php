<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;
    protected $table = 'tbl_admin';
    protected $primaryKey = 'admin_id';
    public $timestamps = false;

    const CREATED_AT = 'admin_createat';
    const UPDATED_AT = 'admin_updateat';

    protected $fillable = [
        'admin_name', 'admin_img', 'admin_email',
        'admin_password', 'admin_phone',
    ];

    protected $hidden = ['admin_password'];

    public function getAuthPasswordName(): string { return 'admin_password'; }
    public function getAuthPassword(): string { return $this->admin_password; }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'admin_id', 'admin_id');
    }

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class, 'admin_id', 'admin_id');
    }

    public function profileImage()
    {
        return $this->hasOne(AdminProfileImage::class, 'admin_id', 'admin_id');
    }
}
