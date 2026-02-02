<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessHolidayOpeningHoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_holiday_opening_hours', function (Blueprint $table) {
            $table->id();
            $table->integer('business_id')->unsigned()->nullable();
            $table->integer('business_address_id')->unsigned()->nullable();
            $table->integer('holiday_id')->unsigned()->nullable();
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
        Schema::dropIfExists('business_holiday_opening_hours');
    }
}
