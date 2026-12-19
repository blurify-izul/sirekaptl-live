<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('member', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("company_id");
            $table->foreign('company_id')->references('id')->on('company');
            $table->string('member_id', 20)->nullable();
            $table->string('nama')->nullable();
            $table->enum('kelamin',["laki-laki", "perempuan"]);
            $table->date('tanggal_lahir')->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('kode_pos', 10)->nullable();
            $table->text('deskripsi')->nullable();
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
        Schema::dropIfExists('member');
    }
}
