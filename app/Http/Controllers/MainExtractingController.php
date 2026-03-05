<?php

namespace App\Http\Controllers;

use App\Services\PdfProductionReportExtractor;
use App\Services\PdfProductionReportExtractorv2;
use App\Services\PdfProductionReportExtractorv3;
use App\Services\ExcelProductionReportExtractor;
use Smalot\PdfParser\Parser;
use Spatie\PdfToText\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DailyProductionImport;
use ConvertApi\ConvertApi;
use Illuminate\Support\Facades\Http;
use Aspose\PDF\Api\PdfApi;
use Aspose\PDF\Configuration;

use App\Models\ProductionFieldData;
use App\Models\ProductionTotalsData;
use App\Models\ProductionMarsaAlharifaTankersData;

class MainExtractingController extends Controller
{
    public function run()
    {

        // ConvertApi::setApiSecret('D1VOQEfoxgdri7cDeHHJh6C6uEL1iVWB');
        // $result = ConvertApi::convert('xlsx', [
        //     'File' => storage_path('app/DAILY_PRODUCTION_20260216.pdf'),
        // ], 'pdf');
        // $result->getFile()->save(storage_path('app/text-converted.xlsx'));




        // $path = storage_path('app/DAILY_PRODUCTION_20260216.xlsx');
        $path = storage_path('app/DAILY_PRODUCTION_20260216_test.xlsx');

        // $path = storage_path('app/DAILY_PRODUCTION_20260217.xlsx');
        // $path = storage_path('app/DAILY_PRODUCTION_20260217_test.xlsx');
        
        $data = (new ExcelProductionReportExtractor())->extract($path);

        $this->saveData($data);

        return([$path, $data]);
    }


    public function saveData($data)
    {
        $reportDate = now();

        // MARSA AL HARIGA
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'MARSA AL HARIGA',

            'shutdown_figure' => $data['MARSA AL HARIGA']['shutdown_figure']??null,
            'total_stock' => $data['MARSA AL HARIGA']['total_stock']??null,
            'received_from_sarir' => $data['MARSA AL HARIGA']['received_from_sarir']??null,
            'deliv_to_tobruk_ref' => $data['MARSA AL HARIGA']['deliv_to_tobruk_ref']??null,
            'ready_for_shipment' => $data['MARSA AL HARIGA']['ready_for_shipment']??null,
            'available_stock' => $data['MARSA AL HARIGA']['available_stock']??null,
            'ullage_days' => $data['MARSA AL HARIGA']['ullage_days']??null,
            'drained_water' => $data['MARSA AL HARIGA']['drained_water']??null,
            'unavailable_stock' => $data['MARSA AL HARIGA']['unavailable_stock']??null,
            'temp' => $data['MARSA AL HARIGA']['temp']??null,
            'pressure' => $data['MARSA AL HARIGA']['pressure']??null,
            'salt' => $data['MARSA AL HARIGA']['salt']??null,
            'no_of_tanks' => $data['MARSA AL HARIGA']['no_of_tanks']??null,
            'api' => $data['MARSA AL HARIGA']['api'],
            'bsw' => $data['MARSA AL HARIGA']['bsw']??null,
        ]);

        // SARIR
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'SARIR',

            'gas'=> $data['SARIR']['gas']??null,
            'no_of_wells'=> $data['SARIR']['no_of_wells']??null,
            'production_cond'=> $data['SARIR']['production_cond']??null,
            'condensate'=> $data['SARIR']['condensate']??null,
            'production_oil'=> $data['SARIR']['production_oil']??null,
            'sarir_crud_pumped'=> $data['SARIR']['sarir_crud_pumped']??null,
            'pumped_to_rasco'=> $data['SARIR']['pumped_to_rasco']??null,
            'sarir_crud_to_ref'=> $data['SARIR']['sarir_crud_to_ref']??null,
            'production_share'=> $data['SARIR']['production_share']??null,
            'total_oil_pumped_sarir_messla_to_tobruk'=> $data['SARIR']['total_oil_pumped_sarir_messla_to_tobruk']??null,
            'total_sarir_crud_and_cond_pumped_to_tobruk'=> $data['SARIR']['total_sarir_crud_and_cond_pumped_to_tobruk']??null,
            'total_oil_pumped_sarir_messla_to_rasco'=> $data['SARIR']['total_oil_pumped_sarir_messla_to_rasco']??null,
            'blend'=> $data['SARIR']['blend']??null,
            'salt'=> $data['SARIR']['salt']??null,
            'temp'=> $data['SARIR']['temp']??null,
            'tobruk_press'=> $data['SARIR']['tobruk_press']??null,
            'rasco_press'=> $data['SARIR']['rasco_press']??null,
            'gas_to_gmra'=> $data['SARIR']['gas_to_gmra']??null,
            'mol_api'=> $data['SARIR']['mol_api']??null,
            'sarir_api'=> $data['SARIR']['sarir_api']??null,
            'bsw'=> $data['SARIR']['bsw']??null,
            'chem_consump'=> $data['SARIR']['chem_consump']??null,
        ]);

        // MESSLA
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'MESSLA',

            'gas'=> $data['MESSLA']['gas']??null,
            'no_of_wells'=> $data['MESSLA']['no_of_wells']??null,
            'prod_and_recover'=> $data['MESSLA']['prod_and_recover']??null,
            'recover_new_oil'=> $data['MESSLA']['recover_new_oil']??null,
            'production'=> $data['MESSLA']['production']??null,
            'pumped'=> $data['MESSLA']['pumped']??null,
            'production_share'=> $data['MESSLA']['production_share']??null,
            'temp'=> $data['MESSLA']['temp']??null,
            'pressure'=> $data['MESSLA']['pressure']??null,
            'salt'=> $data['MESSLA']['salt']??null,
            'rc_api'=> $data['MESSLA']['rc_api']??null,
            'api'=> $data['MESSLA']['api']??null,
            'bsw'=> $data['MESSLA']['bsw']??null,
            'chem_consump'=> $data['MESSLA']['chem_consump']??null,
        ]);

        // MAGID
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'MAGID',

            'gas'=> $data['MAGID']['gas']??null,
            'no_of_wells'=> $data['MAGID']['no_of_wells']??null,
            'production'=> $data['MAGID']['production']??null,
            'pumped'=> $data['MAGID']['pumped']??null,
            'temp'=> $data['MAGID']['temp']??null,
            'pressure'=> $data['MAGID']['pressure']??null,
            'salt'=> $data['MAGID']['salt']??null,
            'api'=> $data['MAGID']['api']??null,
            'bsw'=> $data['MAGID']['bsw']??null,
            'chem_consump'=> $data['MAGID']['chem_consump']??null,
        ]);

        // NNU-51
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'NNU-51',

            'gas'=> $data['NNU-51']['gas']??null,
            'no_of_wells'=> $data['NNU-51']['no_of_wells']??null,
            'production'=> $data['NNU-51']['production']??null,
            'pumped'=> $data['NNU-51']['pumped']??null,
            'temp'=> $data['NNU-51']['temp']??null,
            'pressure'=> $data['NNU-51']['pressure']??null,
            'salt'=> $data['NNU-51']['salt']??null,
            'api'=> $data['NNU-51']['api']??null,
            'bsw'=> $data['NNU-51']['bsw']??null,
            'chem_consump'=> $data['NNU-51']['chem_consump']??null,
        ]);

        // NA-91
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'NA-91',

            'gas'=> $data['NA-91']['gas']??null,
            'no_of_wells'=> $data['NA-91']['no_of_wells']??null,
            'production'=> $data['NA-91']['production']??null,
            'pumped'=> $data['NA-91']['pumped']??null,
            'temp'=> $data['NA-91']['temp']??null,
            'pressure'=> $data['NA-91']['pressure']??null,
            'salt'=> $data['NA-91']['salt']??null,
            'api'=> $data['NA-91']['api']??null,
            'bsw'=> $data['NA-91']['bsw']??null,
            'chem_consump'=> $data['NA-91']['chem_consump']??null,
        ]);

        // LATEEF
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'LATEEF',

            'gas'=> $data['LATEEF']['gas']??null,
            'no_of_wells'=> $data['LATEEF']['no_of_wells']??null,
            'production'=> $data['LATEEF']['production']??null,
            'pumped'=> $data['LATEEF']['pumped']??null,
            'temp'=> $data['LATEEF']['temp']??null,
            'pressure'=> $data['LATEEF']['pressure']??null,
            'salt'=> $data['LATEEF']['salt']??null,
            'api'=> $data['LATEEF']['api']??null,
            'bsw'=> $data['LATEEF']['bsw']??null,
            'chem_consump'=> $data['LATEEF']['chem_consump']??null,
        ]);

        // BEDA
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'BEDA',

            'gas'=> $data['BEDA']['gas']??null,
            'no_of_wells'=> $data['BEDA']['no_of_wells']??null,
            'production'=> $data['BEDA']['production']??null,
            'pumped'=> $data['BEDA']['pumped']??null,
            'temp'=> $data['BEDA']['temp']??null,
            'pressure'=> $data['BEDA']['pressure']??null,
            'salt'=> $data['BEDA']['salt']??null,
            'api'=> $data['BEDA']['api']??null,
            'bsw'=> $data['BEDA']['bsw']??null,
            'chem_consump'=> $data['BEDA']['chem_consump']??null,
        ]);

        // HAMADA
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'HAMADA',

            'gas'=> $data['HAMADA']['gas']??null,
            'no_of_wells'=> $data['HAMADA']['no_of_wells']??null,
            'production'=> $data['HAMADA']['production']??null,
            'pumped'=> $data['HAMADA']['pumped']??null,
            'temp'=> $data['HAMADA']['temp']??null,
            'pressure'=> $data['HAMADA']['pressure']??null,
            'salt'=> $data['HAMADA']['salt']??null,
            'api'=> $data['HAMADA']['api']??null,
            'bsw'=> $data['HAMADA']['bsw']??null,
            'chem_consump'=> $data['HAMADA']['chem_consump']??null,
        ]);

        // TAHARA
        ProductionFieldData::create([
            'report_date' => $reportDate,
            'field_name' => 'TAHARA',

            'gas'=> $data['TAHARA']['gas']??null,
            'no_of_wells'=> $data['TAHARA']['no_of_wells']??null,
            'production'=> $data['TAHARA']['production']??null,
            'pumped'=> $data['TAHARA']['pumped']??null,
            'temp'=> $data['TAHARA']['temp']??null,
            'pressure'=> $data['TAHARA']['pressure']??null,
            'salt'=> $data['TAHARA']['salt']??null,
            'api'=> $data['TAHARA']['api']??null,
            'bsw'=> $data['TAHARA']['bsw']??null,
            'chem_consump'=> $data['TAHARA']['chem_consump']??null,
        ]);


        // ALL AGOCO FIELDS
        ProductionTotalsData::create([
            'report_date' => $reportDate,
            'name' => 'ALL AGOCO FIELDS',

            'total_wells'=> $data['ALL AGOCO FIELDS']['total_wells']??null,
            'total_production'=> $data['ALL AGOCO FIELDS']['total_production']??null,
            'total_pumped'=> $data['ALL AGOCO FIELDS']['total_pumped']??null,
            'total_gas_produced'=> $data['ALL AGOCO FIELDS']['total_gas_produced']??null,
        ]);


        // // TANKERS
        // ProductionMarsaAlharifaTankersData::create([
        //     'report_date' => $reportDate,
        //     'tanker_name' => $data['TANKERS']['tanker_name']??null,
        //     'description' => $data['TANKERS']['description']??null,
        //     'load_bbls' => $data['TANKERS']['load_bbls']??null,
        //     'from' => $data['TANKERS']['from']??null,
        //     'to' => $data['TANKERS']['to']??null,
        // ]);


    }


}


