<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_admin', function (Blueprint $table) {
            $table->increments('admin_id');
            $table->string('admin_name', 50);
            $table->string('admin_img', 255)->default('');
            $table->string('admin_email', 150)->unique();
            $table->string('admin_password', 255);
            $table->string('admin_phone', 20);
            $table->timestamp('admin_createat')->useCurrent();
            $table->timestamp('admin_updateat')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_admin');
    }
};
