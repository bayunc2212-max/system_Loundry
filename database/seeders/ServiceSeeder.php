<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Cuci Kering', 'unit_type' => 'kg', 'price' => 5000, 'estimated_days' => 1],
            ['name' => 'Setrika Saja', 'unit_type' => 'kg', 'price' => 4000, 'estimated_days' => 1],
            ['name' => 'Cuci + Setrika', 'unit_type' => 'kg', 'price' => 8000, 'estimated_days' => 2],
            ['name' => 'Bed Cover', 'unit_type' => 'satuan', 'price' => 15000, 'estimated_days' => 2],
            ['name' => 'Selimut', 'unit_type' => 'satuan', 'price' => 12000, 'estimated_days' => 2],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                [...$service, 'is_active' => true]
            );
        }
    }
}
