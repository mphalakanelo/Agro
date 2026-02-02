<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupportCasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('support_cases', function (Blueprint $table) {
            $table->id();
            $table->integer('assigned_by')->unsigned()->nullable();
            $table->integer('user_id')->unsigned()->nullable();
            $table->integer('agent_id')->unsigned()->nullable();
            $table->integer('case_type_id')->unsigned()->nullable();
            $table->integer('case_priority_id')->unsigned()->nullable();
            $table->integer('case_status_id')->unsigned()->nullable();
            $table->string('subject')->nullable();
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
        Schema::dropIfExists('support_cases');
    }
}
