<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("company_id");
            $table->foreign('company_id')->references('id')->on('company');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');            
            $table->tinyInteger("user_level");
            $table->tinyInteger("status");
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
        Schema::dropIfExists('users');
    }
}
