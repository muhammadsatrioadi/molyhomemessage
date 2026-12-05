<?php

namespace Database\Seeders;

use App\Models\ServiceArea;
use Illuminate\Database\Seeder;

class ServiceAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['name' => 'Georgetown', 'sort_order' => 1],
            ['name' => 'Gurney Drive', 'sort_order' => 2],
            ['name' => 'Air Itam', 'sort_order' => 3],
            ['name' => 'Bayan Lepas', 'sort_order' => 4],
            ['name' => 'Sungai Ara', 'sort_order' => 5],
            ['name' => 'Gelugor', 'sort_order' => 6],
            ['name' => 'Jelutong', 'sort_order' => 7],
            ['name' => 'Tanjung Tokong', 'sort_order' => 8],
            ['name' => 'Tanjung Bungah', 'sort_order' => 9],
            ['name' => 'Batu Ferringhi', 'sort_order' => 10],
        ];

        $areaNames = array_column($areas, 'name');

        ServiceArea::query()
            ->whereNotIn('name', $areaNames)
            ->update(['is_active' => false]);

        foreach ($areas as $area) {
            ServiceArea::updateOrCreate(
                ['name' => $area['name']],
                [...$area, 'is_active' => true]
            );
        }
    }
}
