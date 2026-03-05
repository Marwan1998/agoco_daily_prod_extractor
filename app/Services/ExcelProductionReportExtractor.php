<?php

namespace App\Services;

use Maatwebsite\Excel\Facades\Excel;

class ExcelProductionReportExtractor
{
    protected array $mapping;

    public function __construct()
    {
        $this->mapping = require app_path('Services/Mapping/AgocoReportKeysMapping.php');
    }

    public function extract($file): array
    {
        $rows = Excel::toArray([], $file)[0];

        $data = [];
        $currentSection = null;

        foreach ($rows as $row) {

            // logger($row);

            $row = array_map(fn ($v) => trim((string)$v), $row);

            if (empty(array_filter($row))) {
                continue;
            }

            $firstCell = strtoupper($row[0] ?? '');

            // Detect section
            if (isset($this->mapping[$firstCell])) {

                $currentSection = $firstCell;

                // Initialize FULL mapping with nulls
                $data[$currentSection] = $this->initializeSection($firstCell);

                // Extract inline values (like GAS on same row)
                $this->extractRowValues($row, $currentSection, $data);

                continue;
            }

            if (!$currentSection) {
                continue;
            }

            $this->extractRowValues($row, $currentSection, $data);
        }

        return $data;
    }

    protected function initializeSection(string $section): array
    {
        $result = [];

        foreach ($this->mapping[$section] as $reportKey => $dbKey) {

            if (is_array($dbKey)) {
                continue; // skip tanker nested
            }

            $result[$dbKey] = null;
        }

        return $result;
    }

    protected function extractRowValues(array $row, string $section, array &$data): void
    {
        $sectionMap = $this->mapping[$section];

        foreach ($row as $index => $cell) {

            $normalizedCell = strtoupper(
                preg_replace('/\s+/', ' ', trim($cell))
            );

            if (!isset($sectionMap[$normalizedCell])) {
                continue;
            }

            $dbKey = $sectionMap[$normalizedCell];

            if (is_array($dbKey)) {
                continue; // skip tanker block for now
            }

            $value = $this->findNextNumericValue($row, $index);

            $data[$section][$dbKey] = $value;
        }
    }

    protected function findNextNumericValue(array $row, int $startIndex)
    {
        for ($i = $startIndex + 1; $i < count($row); $i++) {

            $cell = str_replace(',', '', $row[$i]);

            if (is_numeric($cell)) {
                return $cell + 0;
            }
        }

        return null;
    }
}