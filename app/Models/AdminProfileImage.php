<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminProfileImage extends Model
{
    protected $table = 'tbl_admin_profile_images';
    protected $primaryKey = 'image_id';

    protected $fillable = [
        'admin_id',
        'mime_type',
        'image_data',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }
}
