<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockMovementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_movement', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("company_id");
            $table->foreign('company_id')->references('id')->on('company');           
            $table->unsignedBigInteger("outlet_id");
            $table->foreign('outlet_id')->references('id')->on('outlet');            
            $table->unsignedBigInteger("produk_id");
            $table->foreign('produk_id')->references('id')->on('produk');           
            $table->double('stock_in', 10)->default(0);         
            $table->double('stock_out', 10)->default(0);
            $table->string('transaction_type', 150)->nullable();
            $table->string('refference_number', 20)->nullable();
            $table->dateTime("trans_date")->nullable();
            $table->dateTime("add_date")->nullable();
            $table->dateTime("modified_date")->nullable();
            $table->string("add_user", 100)->nullable();
            $table->string("modified_user", 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_movement');
    }
}
