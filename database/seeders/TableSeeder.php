<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Table;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 15 meja
        for ($i = 1; $i <= 15; $i++) {
            Table::create([
                'table_number' => 'T' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'capacity' => rand(2, 6),
                'qr_code' => 'qr-table-' . $i . '.png',
                'status' => 'available',
                'notes' => $i <= 5 ? 'Dekat jendela' : ($i <= 10 ? 'Area tengah' : 'Dekat pintu'),
            ]);
        }
    }
}