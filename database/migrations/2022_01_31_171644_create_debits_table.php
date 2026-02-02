<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDebitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('debits', function (Blueprint $table) {
            $table->id();
            $table->string("debit_date");
            $table->Integer("debit_amount");
            $table->string("debit_description");
            $table->string("debit_notes")->nullable();
            $table->string("debit_month");
            $table->string("debit_year");
            $table->string("debit_image");
            $table->unsignedBigInteger("debit_hostel_id");
            $table->foreign('debit_hostel_id')->references('id')->on('allhostels')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedBigInteger("debitedBy");
            $table->foreign('debitedby')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('debits');
    }
}
