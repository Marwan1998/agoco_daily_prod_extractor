<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToArray;

class DailyProductionImport implements ToArray
{
    public function array(array $rows)
    {
        // Helper function
        $get = function ($row, $col) use ($rows) {
            return $rows[$row][$col] ?? null;
        };

        // Extract data by index (0-based)

        $data = [

            'shutdown_figure' => $get(2,1),
            'total_stock' => $get(3,1),
            'received_from_sarir' => $get(4,1),
            'deliv_to_tobruk' => $get(5,1),
            'ready_for_shipment' => $get(6,1),
            'available_stock' => $get(7,1),
            'ullage_days' => $get(8,1),
            'drained_water' => $get(9,1),
            'unavailable_stock' => $get(10,1),

            // SARIR section
            'sarir_gas' => $get(11,2),
            'sarir_no_of_wells' => $get(12,1),
            'sarir_production' => $get(13,1),
            'sarir_condensate' => $get(14,1),

            // MESSLA
            'messla_gas' => $get(20,2),
            'messla_wells' => $get(21,1),
            'messla_production' => $get(22,1),

        ];

        // Store or return
        dd($data); // test first
    }
}