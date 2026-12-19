<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("company_id");
            $table->foreign('company_id')->references('id')->on('company');
            $table->unsignedBigInteger("kategori_id");
            $table->foreign('kategori_id')->references('id')->on('produk_kategori');
            $table->string('sku', 100);
            $table->decimal("hpp", 14, 2)->nullable();
            $table->decimal("base_price", 14, 2)->nullable();
            $table->decimal("sale_price_min", 14, 2)->nullable();   
            $table->decimal("sale_price_max", 14, 2)->nullable();      
            $table->integer("min_stock")->nullable();   
            $table->enum("unit", ["pcs", "porsi", "gram", "kg", "paket", "stel"]);
            $table->string("photo1", 225)->nullable();      
            $table->string("photo2", 225)->nullable();      
            $table->string("photo3", 225)->nullable();      
            $table->string("photo4", 225)->nullable();      
            $table->string("photo5", 225)->nullable();      
            $table->text("deskripsi")->nullable();               
            $table->tinyInteger("status")->default(1);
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
        Schema::dropIfExists('produk');
    }
}
