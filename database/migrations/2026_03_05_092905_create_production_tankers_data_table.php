<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionTankersDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('production_marsa_alhariga_tankers_data', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');

            $table->string('tanker_name')->nullable();
            $table->string('description')->nullable();
            $table->string('load_bbls')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();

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
        Schema::dropIfExists('production_tankers_data');
    }
}
