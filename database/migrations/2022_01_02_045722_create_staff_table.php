<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("company_id");
            $table->foreign('company_id')->references('id')->on('company');
            $table->string('nama_depan')->nullable();
            $table->string('nama_belakang')->nullable();
            $table->string('email')->uniqid();
            $table->string('password');
            $table->string('outlet_access')->nullable();
            $table->string('profile_photo')->nullable();
            $table->enum("user_type", ["admin", "supervisor", "kasir", "waiter", "staff_gudang"]);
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
        Schema::dropIfExists('staff');
    }
}
