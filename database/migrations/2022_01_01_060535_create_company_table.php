<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company', function (Blueprint $table) {
            $table->id();
            $table->string("name", 100)->nullable();
            $table->string("logo", 100)->nullable();
            $table->text("alamat")->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('phone')->nullable();
            $table->double("tax")->nullable();
            $table->double("service_charge")->nullable();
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
        Schema::dropIfExists('company');
    }
}
