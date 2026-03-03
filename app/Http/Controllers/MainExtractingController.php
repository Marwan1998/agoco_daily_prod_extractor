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

class MainExtractingController extends Controller
{
    public function run()
    {



    


        $path = storage_path('app/DAILY_PRODUCTION_20260217.xlsx');
        $data = (new ExcelProductionReportExtractor())->extract($path);
        return($data);
    }

}


