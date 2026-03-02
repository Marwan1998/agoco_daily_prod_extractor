<?php

namespace App\Services;

use Smalot\PdfParser\Parser;

class PdfProductionReportExtractor
{
    protected Parser $parser;

    // Row clustering threshold
    protected float $rowTolerance = 4.0;

    public function __construct()
    {
        $this->parser = new Parser();
    }

    public function extract(string $filePath): array
    {
        $items = $this->extractWithCoordinates($filePath);

        $rows = $this->buildRows($items);

        $structured = $this->parseRows($rows);

        return $structured;
    }

    protected function extractWithCoordinates(string $filePath): array
    {
        $pdf = $this->parser->parseFile($filePath);

        $allItems = [];

        foreach ($pdf->getPages() as $page) {
            $data = $page->getDataTm();

            foreach ($data as $item) {

                if (!isset($item[0][4], $item[0][5], $item[1])) {
                    continue;
                }

                $text = trim($item[1]);

                if ($text === '') {
                    continue;
                }

                $allItems[] = [
                    'text' => $text,
                    'x'    => round($item[0][4], 2),
                    'y'    => round($item[0][5], 2),
                ];
            }
        }

        return $allItems;
    }

    protected function buildRows(array $items): array
    {
        $rows = [];

        foreach ($items as $entry) {

            $found = false;

            foreach ($rows as &$row) {

                if (abs($row['y'] - $entry['y']) < $this->rowTolerance) {
                    $row['items'][] = $entry;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $rows[] = [
                    'y' => $entry['y'],
                    'items' => [$entry]
                ];
            }
        }

        // Sort rows top → bottom
        usort($rows, fn($a, $b) => $b['y'] <=> $a['y']);

        // Sort columns left → right
        foreach ($rows as &$row) {
            usort($row['items'], fn($a, $b) => $a['x'] <=> $b['x']);
        }

        return $rows;
    }

    protected function parseRows(array $rows): array
    {
        $result = [];
        $currentCompany = null;

        for ($i = 0; $i < count($rows); $i++) {

            $columns = collect($rows[$i]['items'])->pluck('text')->values()->toArray();

            if (count($columns) === 0) {
                continue;
            }

            // Detect company header
            if ($this->isCompanyHeader($columns)) {

                $currentCompany = $columns[0];

                if (!isset($result[$currentCompany])) {
                    $result[$currentCompany] = [
                        'metrics' => [],
                        'table'   => []
                    ];
                }

                continue;
            }

            if (!$currentCompany) {
                continue;
            }

            // 🔥 Detect split key/value row
            if ($this->isLikelyHeaderRow($columns) && isset($rows[$i + 1])) {

                $nextColumns = collect($rows[$i + 1]['items'])
                    ->pluck('text')
                    ->values()
                    ->toArray();

                if ($this->isLikelyValueRow($nextColumns)) {

                    $paired = $this->pairHeaderWithValues($columns, $nextColumns);

                    foreach ($paired as $metric) {
                        $result[$currentCompany]['metrics'][] = $metric;
                    }

                    $i++; // Skip next row (already used)
                    continue;
                }
            }

            // Normal metric row
            if ($this->isMetricRow($columns)) {

                $parsed = $this->parseMetricRow($columns);

                foreach ($parsed as $metric) {
                    $result[$currentCompany]['metrics'][] = $metric;
                }
            }
        }

        return $result;
    }

    protected function isCompanyHeader(array $columns): bool
    {
        // Company header usually first column and short row
        return count($columns) <= 4 && strlen($columns[0]) > 3;
    }

    protected function isMetricRow(array $columns): bool
    {
        return count($columns) >= 3;
    }

    protected function isTableRow(array $columns): bool
    {
        return count($columns) >= 6;
    }

    protected function parseMetricRow(array $columns): array
    {
        $metrics = [];

        for ($i = 0; $i < count($columns); $i += 3) {

            if (!isset($columns[$i + 1])) {
                continue;
            }

            $key = $columns[$i];
            $value = $this->cleanNumber($columns[$i + 1]);
            $unit = $columns[$i + 2] ?? null;

            $metrics[] = [
                'key' => $key,
                'value' => $value,
                'unit' => $unit
            ];
        }

        return $metrics;
    }

    protected function cleanNumber($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $value = str_replace(',', '', trim($value));

        if (is_numeric($value)) {
            return $value + 0;
        }

        return $value;
    }

    protected function isLikelyHeaderRow(array $columns): bool
    {
        // Mostly strings, not numbers
        $numericCount = 0;

        foreach ($columns as $col) {
            if (is_numeric(str_replace(',', '', $col))) {
                $numericCount++;
            }
        }

        return $numericCount === 0;
    }

    protected function isLikelyValueRow(array $columns): bool
    {
        // Mostly numbers
        $numericCount = 0;

        foreach ($columns as $col) {
            if (is_numeric(str_replace(',', '', $col))) {
                $numericCount++;
            }
        }

        return $numericCount > 0;
    }

    protected function pairHeaderWithValues(array $headers, array $values): array
    {
        $metrics = [];

        for ($i = 0; $i < count($headers); $i++) {

            $key = $headers[$i] ?? null;
            $value = $values[$i] ?? null;

            if (!$key || !$value) {
                continue;
            }

            $metrics[] = [
                'key'   => $key,
                'value' => $this->cleanNumber($value),
                'unit'  => null
            ];
        }

        return $metrics;
    }


}
