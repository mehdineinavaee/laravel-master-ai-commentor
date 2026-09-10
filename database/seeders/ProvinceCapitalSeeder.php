<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceCapitalSeeder extends Seeder
{
    public function run(): void
    {
        $capitals = [
            1 => 13,
            2 => 163,
            3 => 312,
            4 => 377,
            5 => 613,
            6 => 632,
            7 => 698,
            8 => 745,
            9 => 864,
            10 => 903,
            11 => 991,
            12 => 1113,
            13 => 1145,
            14 => 1268,
            15 => 1321,
            16 => 1412,
            17 => 1559,
            18 => 1688,
            19 => 1725,
            20 => 1752,
            21 => 1840,
            22 => 1928,
            23 => 1987,
            24 => 2019,
            25 => 2056,
            26 => 2163,
            27 => 2250,
            28 => 2364,
            29 => 2466,
            30 => 2559,
            31 => 2620,
        ];

        foreach ($capitals as $provinceId => $cityId) {
            Province::where('id', $provinceId)->update([
                'capital_city_id' => $cityId,
            ]);
        }
    }
}
