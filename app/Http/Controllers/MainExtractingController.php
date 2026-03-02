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

        // Excel::import(new DailyProductionImport, $path);
        // return back()->with('success', 'Imported successfully');
        
        $data = (new ExcelProductionReportExtractor())->extract($path);
        return($data);
        
        // $extractor = new ExcelProductionReportExtractor();
        // $data = $extractor->extract($path);
        // return ($data);



        // $text = (new Pdf())
        //     ->setPdf($path)
        //     ->setOptions(['layout'])
        //     ->text();
        // $extractor = new PdfProductionReportExtractorv3();
        // $data = $extractor->extract($text);
        // dd($data);

        // $text = (new Pdf())->setPdf($path)->setOptions(['layout'])->text();
        // $extractor = new PdfProductionReportExtractorv3();
        // $data = $extractor->extract($text);
        // return ($data);


        // $extractor = new PdfProductionReportExtractorv2();
        // $data = $extractor->extract(storage_path('app/DAILY_PRODUCTION_20260216.pdf'));
        // return ($data);

        // $extractor = new ExcelProductionReportExtractor();
        // $data = $extractor->extract(storage_path('app/DAILY_PRODUCTION_20260216.xlsx'));
        // return ($data);
    }

}


