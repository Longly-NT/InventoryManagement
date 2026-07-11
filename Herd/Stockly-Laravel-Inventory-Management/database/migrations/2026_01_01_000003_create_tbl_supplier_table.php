<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_supplier', function (Blueprint $table) {
            $table->increments('supplier_id');
            $table->string('supplier_name', 50);
            $table->string('supplier_img', 255)->default('');
            $table->string('supplier_phone', 20);
            $table->string('supplier_email', 150);
            $table->unsignedInteger('category_id');

            $table->foreign('category_id')
                ->references('category_id')->on('tbl_categories')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_supplier');
    }
};
