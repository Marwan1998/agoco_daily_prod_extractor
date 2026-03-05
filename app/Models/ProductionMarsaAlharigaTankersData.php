<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionMarsaAlharigaTankersData extends Model
{
    use HasFactory;

    public $table = 'production_marsa_alhariga_tankers_data';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';


    public $fillable = [
        'report_date',
        'tanker_name',
        'description',
        'load_bbls',
        'from',
        'to',
    ];

    protected $casts = [
        'report_date' => 'date',
        'tanker_name' => 'string',
        'description' => 'string',
        'load_bbls' => 'float',
        'from' => 'date',
        'to' => 'date',
    ];


}
