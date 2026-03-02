<?php

namespace App\Services;

class PdfProductionReportExtractorv3
{
    protected array $sections = [
        'MESSLA',
        'MAGID',
        'NNU-51',
        'NA-91',
        'LATEEF',
        'BEDA',
        'HAMADA',
        'TAHARA',
        'ALL AGOCO FIELDS',
        'SARIR OIL COMPANY',
        'MARSA AL HARIGA',
        'SARIR',
    ];

    public function extract(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text);

        $data = [];
        $currentSection = null;

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '') {
                continue;
            }

            // 1️⃣ Detect section header
            if (in_array($line, $this->sections)) {

                $currentSection = $line;
                $data[$currentSection] = [];
                continue;
            }

            if (!$currentSection) {
                continue;
            }

            // 2️⃣ Extract metric + value + unit
            if (preg_match('/^(.+?)\s+([\d,\.]+)\s+([A-Za-z%\.]+)$/', $line, $matches)) {

                $metric = trim($matches[1]);
                $value  = str_replace(',', '', $matches[2]);
                $unit   = trim($matches[3]);

                $data[$currentSection][$metric] = [
                    'value' => (float) $value,
                    'unit'  => $unit
                ];
            }
        }

        return $data;
    }
}