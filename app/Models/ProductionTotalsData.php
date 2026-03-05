<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTotalsData extends Model
{
    use HasFactory;


    public $table = 'production_totals_data';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    
    public $fillable = [
        'report_date',
        'name',
        'total_wells',
        'total_production',
        'total_pumped',
        'total_gas_produced',
    ];

    protected $casts = [
        'report_date' => 'date',
        'name' => 'string',
        'total_wells' => 'float',
        'total_production' => 'float',
        'total_pumped' => 'float',
        'total_gas_produced' => 'float',
    ];


}
