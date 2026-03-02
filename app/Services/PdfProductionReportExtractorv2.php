<?php

namespace App\Services;

class PdfProductionReportExtractorv2
{
    protected array $lines = [];
    protected array $sections = [];

    /**
     * Main entry
     */
    public function extract(array $rawLines): array
    {
        $this->prepareLines($rawLines);
        $this->detectSections();

        if (empty($this->sections)) {
            return [];
        }

        return $this->rebuildColumnTable();
    }

    /**
     * Clean and normalize lines
     */
    protected function prepareLines(array $rawLines): void
    {
        $this->lines = array_values(
            array_filter(
                array_map(function ($line) {
                    return trim($line);
                }, $rawLines)
            )
        );
    }

    /**
     * Detect available sections dynamically
     */
    protected function detectSections(): void
    {
        // $knownSections = config('agoco_sections');
        $knownSections = config('pdf_mapping', []);


        foreach ($this->lines as $line) {
            if (in_array($line, $knownSections)) {
                $this->sections[] = $line;
            }
        }

        $this->sections = array_values(array_unique($this->sections));
    }

    /**
     * Core logic — rebuild vertical columns into structured table
     */
    protected function rebuildColumnTable(): array
    {
        $result = [];
        $sectionCount = count($this->sections);

        foreach ($this->sections as $section) {
            $result[$section] = [];
        }

        $totalLines = count($this->lines);

        for ($i = 0; $i < $totalLines; $i++) {

            $currentLine = $this->lines[$i];

            // find repeated key block
            $keyIndexes = array_keys($this->lines, $currentLine);

            if (count($keyIndexes) === $sectionCount && $sectionCount > 0) {

                $firstKeyIndex = $keyIndexes[0];

                // values block is located BEFORE key block
                $valueStartIndex = $firstKeyIndex - $sectionCount;

                if ($valueStartIndex < 0) {
                    continue;
                }

                for ($j = 0; $j < $sectionCount; $j++) {

                    $sectionName = $this->sections[$j];

                    $valueIndex = $valueStartIndex + $j;

                    if (!isset($this->lines[$valueIndex])) {
                        continue;
                    }

                    $valueRaw = str_replace(',', '', $this->lines[$valueIndex]);

                    if (!is_numeric($valueRaw)) {
                        continue;
                    }

                    $result[$sectionName][$currentLine] = [
                        'value' => (float) $valueRaw,
                        'unit'  => $this->detectUnitBlock($firstKeyIndex + $sectionCount, $j)
                    ];
                }

                // skip processed block
                $i = $firstKeyIndex + $sectionCount;
            }
        }

        return $result;
    }

    /**
     * Try to detect unit after key block
     */
    protected function detectUnitBlock(int $startIndex, int $offset): ?string
    {
        $unitIndex = $startIndex + $offset;

        if (!isset($this->lines[$unitIndex])) {
            return null;
        }

        $unit = trim($this->lines[$unitIndex]);

        if (preg_match('/^[A-Za-z\/]+$/', $unit)) {
            return $unit;
        }

        return null;
    }
}