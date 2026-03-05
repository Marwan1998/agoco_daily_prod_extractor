<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionTotalsDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('production_totals_data', function (Blueprint $table) {
            $table->id();

            $table->date('report_date');
            $table->string('name');

            $table->double('total_wells')->nullable();
            $table->double('total_production')->nullable();
            $table->double('total_pumped')->nullable();
            $table->double('total_gas_produced')->nullable();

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
        Schema::dropIfExists('production_totals_data');
    }
}
