<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductionFieldsDataTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('production_fields_data', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->string('field_name');

            // Shared
            $table->double('gas')->nullable();
            $table->double('no_of_wells')->nullable();
            $table->double('production')->nullable();
            $table->double('pumped')->nullable();
            $table->double('temp')->nullable();
            $table->double('pressure')->nullable();
            $table->double('salt')->nullable();
            $table->double('api')->nullable();
            $table->double('bsw')->nullable();
            $table->double('chem_consump')->nullable();


            // MARSA AL HARIGA
            $table->double('shutdown_figure')->nullable();
            $table->double('total_stock')->nullable();
            $table->double('received_from_sarir')->nullable();
            $table->double('deliv_to_tobruk_ref')->nullable();
            $table->double('ready_for_shipment')->nullable();
            $table->double('available_stock')->nullable();
            $table->double('ullage_days')->nullable();
            $table->double('drained_water')->nullable();
            $table->double('unavailable_stock')->nullable();
            $table->double('no_of_tanks')->nullable();


            // SARIR
            $table->double('production_cond')->nullable();
            $table->double('condensate')->nullable();
            $table->double('production_oil')->nullable();
            $table->double('sarir_crud_pumped')->nullable();
            $table->double('pumped_to_rasco')->nullable();
            $table->double('sarir_crud_to_ref')->nullable();
            $table->double('production_share')->nullable();
            $table->double('total_oil_pumped_sarir_messla_to_tobruk')->nullable();
            $table->double('total_sarir_crud_and_cond_pumped_to_tobruk')->nullable();
            $table->double('total_oil_pumped_sarir_messla_to_rasco')->nullable();
            $table->double('blend')->nullable();
            $table->double('tobruk_press')->nullable();
            $table->double('rasco_press')->nullable();
            $table->double('gas_to_gmra')->nullable();
            $table->double('sarir_api')->nullable();


            // MESSLA
            $table->double('prod_and_recover')->nullable();
            $table->double('recover_new_oil')->nullable();
            $table->double('rc_api')->nullable();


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
        Schema::dropIfExists('production_fields_data');
    }
}
