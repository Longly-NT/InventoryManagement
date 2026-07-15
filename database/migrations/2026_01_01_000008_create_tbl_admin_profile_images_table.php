<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_admin_profile_images', function (Blueprint $table) {
            $table->increments('image_id');
            $table->unsignedInteger('admin_id')->unique();
            $table->string('mime_type', 100);
            $table->longText('image_data');
            $table->timestamps();

            $table->foreign('admin_id')
                ->references('admin_id')
                ->on('tbl_admin')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_admin_profile_images');
    }
};
