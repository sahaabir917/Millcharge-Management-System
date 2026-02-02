<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsermillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('usermills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("milluser");
            $table->foreign('milluser')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger("hostel_id");
            $table->foreign('hostel_id')->references('id')->on('allhostels')->onDelete('cascade')->onUpdate('cascade');
            $table->Integer("millamount");
            $table->string("mill_date");
            $table->string("mill_month");
            $table->string("mill_year");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('usermills');
    }
}
