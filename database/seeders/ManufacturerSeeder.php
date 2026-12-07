<?php

namespace Database\Seeders;

use App\Models\Manufacturer;
use Illuminate\Database\Seeder;

class ManufacturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Yageo',
            'Panasonic',
            'Texas Instruments',
            'Infineon',
            'Microchip',
            'Aosong',
            'Espressif',
            'Arduino',
            'Proskit',
            'Samsung Electro-Mechanics',
            'STMicroelectronics',
            'Waveshare',
            'Songle',
            'Raspberry Pi',
            'Hakko',
            'Generic',
            'Vishay',
        ] as $name) {
            Manufacturer::query()->firstOrCreate(['name' => $name], ['is_active' => true]);
        }
    }
}
