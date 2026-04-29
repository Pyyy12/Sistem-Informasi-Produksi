<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Production;

class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'item_code' => 'ENG-001-V6',
                'item_name' => 'Engine Block V6',
                'batch_number' => 'BCH-2026-001',
                'quantity' => 10,
                'production_date' => '2026-04-20',
            ],
            [
                'item_code' => 'BRK-XP-09',
                'item_name' => 'Brake Pad X-Power',
                'batch_number' => 'BCH-2026-045',
                'quantity' => 200,
                'production_date' => '2026-04-25',
            ],
            [
                'item_code' => 'TRM-GT-22',
                'item_name' => 'Transmission Gear GT',
                'batch_number' => 'BCH-2026-012',
                'quantity' => 50,
                'production_date' => '2026-04-26',
            ],
        ];

        foreach ($data as $item) {
            Production::create($item);
        }
    }
}