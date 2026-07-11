<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_product', function (Blueprint $table) {
            $table->increments('product_id');
            $table->string('product_name', 50);
            $table->decimal('product_price', 10, 2);
            $table->string('product_img', 255)->default('');
            $table->unsignedInteger('category_id');
            $table->timestamp('product_createat')->useCurrent();
            $table->timestamp('product_updateat')->nullable()->useCurrentOnUpdate();
            $table->integer('product_quantity');
            $table->enum('product_status', ['In-stock', 'Low-stock', 'Out-of-stock']);
            $table->unsignedInteger('supplier_id');

            $table->foreign('category_id')
                ->references('category_id')->on('tbl_categories')
                ->onUpdate('cascade');

            $table->foreign('supplier_id')
                ->references('supplier_id')->on('tbl_supplier')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_product');
    }
};
