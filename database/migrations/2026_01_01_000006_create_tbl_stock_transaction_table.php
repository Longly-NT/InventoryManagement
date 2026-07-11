<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // transaction_value = the price this stock was actually bought-in
        // or sold-out at, in THIS specific transaction. On an
        // 'Out-of-stock' (sale) transaction, comparing transaction_value
        // against the related tbl_stock.stock_price gives the profit:
        // (transaction_value - stock_price) * transaction_quantity
        Schema::create('tbl_stock_transaction', function (Blueprint $table) {
            $table->increments('transaction_id');
            $table->unsignedInteger('stock_id');
            $table->enum('transaction_status', ['In-stock', 'Adjustment', 'Out-of-stock']);
            $table->decimal('transaction_value', 10, 2)->comment('Price this stock was bought-in or sold-out at');
            $table->integer('transaction_quantity')->default(0)->comment('Quantity of units moved in this transaction');
            $table->timestamp('transaction_updateat')->nullable()->useCurrentOnUpdate();
            $table->unsignedInteger('admin_id');
            $table->unsignedInteger('supplier_id');

            $table->foreign('stock_id')
                ->references('stock_id')->on('tbl_stock')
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
        Schema::dropIfExists('tbl_stock_transaction');
    }
};
