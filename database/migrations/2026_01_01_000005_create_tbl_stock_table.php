<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // stock_price = the ORIGINAL / COST price of this stock batch
        // (what it cost to acquire). Compared against transaction_value
        // on a sale to calculate profit.
        Schema::create('tbl_stock', function (Blueprint $table) {
            $table->increments('stock_id');
            $table->timestamp('stock_createat')->nullable()->useCurrent();
            $table->unsignedInteger('product_id');
            $table->enum('stock_status', ['In-stock', 'Low-stock', 'Out-of-stock']);
            $table->decimal('stock_price', 10, 2)->comment('Original/cost price of this stock batch');
            $table->integer('stock_quantity');
            $table->timestamp('stock_lastupdate')->nullable()->useCurrentOnUpdate();
            $table->unsignedInteger('admin_id');
            $table->unsignedInteger('supplier_id');

            $table->foreign('product_id')
                ->references('product_id')->on('tbl_product')
                ->onUpdate('cascade');

            $table->foreign('admin_id')
                ->references('admin_id')->on('tbl_admin')
                ->onUpdate('cascade');

            $table->foreign('supplier_id')
                ->references('supplier_id')->on('tbl_supplier')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_stock');
    }
};
