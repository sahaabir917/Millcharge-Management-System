<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->string("credit_date");
            $table->Integer("credit_amount");
            $table->string("credit_description");
            $table->string("notes")->nullable();
            $table->string("credit_month");
            $table->string("credit_year");
            $table->unsignedBigInteger("creditedBy");
            $table->string("credit_image");
            $table->foreign('creditedBy')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger("credit_hostel_id");
            $table->foreign('credit_hostel_id')->references('id')->on('allhostels')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('credits');
    }
}
