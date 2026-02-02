<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessOperatingHoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_operating_hours', function (Blueprint $table) {
            $table->id();
            $table->integer('business_id')->unsigned()->nullable();
            $table->integer('business_address_id')->unsigned()->nullable();
            $table->integer('day_of_week_id')->unsigned()->nullable();
            $table->time('opening_hours')->nullable();
            $table->time('closing_hours')->nullable();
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
        Schema::dropIfExists('business_operating_hours');
    }
}
