<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionFieldData extends Model
{
    use HasFactory;

    public $table = 'production_fields_data';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    public $fillable = [
        'report_date',
        'field_name',

        // Shared
        'gas',
        'no_of_wells',
        'production',
        'pumped',
        'temp',
        'pressure',
        'salt',
        'api',
        'bsw',
        'chem_consump',

        // MARSA AL HARIGA
        'shutdown_figure',
        'total_stock',
        'received_from_sarir',
        'deliv_to_tobruk_ref',
        'ready_for_shipment',
        'available_stock',
        'ullage_days',
        'drained_water',
        'unavailable_stock',
        'no_of_tanks',

        // SARIR
        'production_cond',
        'condensate',
        'production_oil',
        'sarir_crud_pumped',
        'pumped_to_rasco',
        'sarir_crud_to_ref',
        'production_share',
        'total_oil_pumped_sarir_messla_to_tobruk',
        'total_sarir_crud_and_cond_pumped_to_tobruk',
        'total_oil_pumped_sarir_messla_to_rasco',
        'blend',
        'tobruk_press',
        'rasco_press',
        'gas_to_gmra',
        'sarir_api',

        // MESSLA
        'prod_and_recover',
        'recover_new_oil',
        'rc_api',
    ];

    protected $casts = [
        'report_date' => 'date',
        'field_name' => 'string',

        // Shared
        'gas' => 'float',
        'no_of_wells' => 'float',
        'production' => 'float',
        'pumped' => 'float',
        'temp' => 'float',
        'pressure' => 'float',
        'salt' => 'float',
        'api' => 'float',
        'bsw' => 'float',
        'chem_consump' => 'float',

        // MARSA AL HARIGA
        'shutdown_figure' => 'float',
        'total_stock' => 'float',
        'received_from_sarir' => 'float',
        'deliv_to_tobruk_ref' => 'float',
        'ready_for_shipment' => 'float',
        'available_stock' => 'float',
        'ullage_days' => 'float',
        'drained_water' => 'float',
        'unavailable_stock' => 'float',
        'no_of_tanks' => 'float',

        // SARIR
        'production_cond' => 'float',
        'condensate' => 'float',
        'production_oil' => 'float',
        'sarir_crud_pumped' => 'float',
        'pumped_to_rasco' => 'float',
        'sarir_crud_to_ref' => 'float',
        'production_share' => 'float',
        'total_oil_pumped_sarir_messla_to_tobruk' => 'float',
        'total_sarir_crud_and_cond_pumped_to_tobruk' => 'float',
        'total_oil_pumped_sarir_messla_to_rasco' => 'float',
        'blend' => 'float',
        'tobruk_press' => 'float',
        'rasco_press' => 'float',
        'gas_to_gmra' => 'float',
        'sarir_api' => 'float',

        // MESSLA
        'prod_and_recover' => 'float',
        'recover_new_oil' => 'float',
        'rc_api' => 'float',
    ];


}
