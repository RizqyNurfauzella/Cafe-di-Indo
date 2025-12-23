<?php

namespace Database\Seeders;

use App\Models\Cafe;
use Illuminate\Database\Seeder;

class CafeSeeder extends Seeder
{
    public function run(): void
    {
        $cafes = [
            [
                'osm_id' => '1001',
                'name' => 'Starbucks Sudirman',
                'latitude' => -6.2088,
                'longitude' => 106.8227,
                'address' => 'Jl. Jend. Sudirman No. 1, Jakarta Pusat',
                'city' => 'Jakarta',
                'kategori' => 'Coffee Shop',
                'rating' => 4.5,
                'harga' => 'Rp 25.000 - Rp 50.000',
                'slug' => 'starbucks-sudirman',
            ],
            [
                'osm_id' => '1002',
                'name' => 'Kopi Kenangan',
                'latitude' => -6.2000,
                'longitude' => 106.8167,
                'address' => 'Jl. Thamrin No. 10, Jakarta Pusat',
                'city' => 'Jakarta',
                'kategori' => 'Coffee Shop',
                'rating' => 4.2,
                'harga' => 'Rp 20.000 - Rp 40.000',
                'slug' => 'kopi-kenangan',
            ],
            [
                'osm_id' => '1003',
                'name' => 'Janji Jiwa',
                'latitude' => -6.1950,
                'longitude' => 106.8233,
                'address' => 'Jl. Senopati No. 25, Jakarta Selatan',
                'city' => 'Jakarta',
                'kategori' => 'Coffee Shop',
                'rating' => 4.7,
                'harga' => 'Rp 30.000 - Rp 60.000',
                'slug' => 'janji-jiwa',
            ],
            [
                'osm_id' => '1004',
                'name' => 'Excelso',
                'latitude' => -6.1850,
                'longitude' => 106.8292,
                'address' => 'Jl. Asia Afrika No. 8, Jakarta Pusat',
                'city' => 'Jakarta',
                'kategori' => 'Coffee Shop',
                'rating' => 4.3,
                'harga' => 'Rp 25.000 - Rp 45.000',
                'slug' => 'excelso',
            ],
            [
                'osm_id' => '1005',
                'name' => 'Fore Coffee',
                'latitude' => -6.2100,
                'longitude' => 106.8100,
                'address' => 'Jl. Malioboro No. 15, Yogyakarta',
                'city' => 'Yogyakarta',
                'kategori' => 'Coffee Shop',
                'rating' => 4.4,
                'harga' => 'Rp 20.000 - Rp 35.000',
                'slug' => 'fore-coffee',
            ],
            [
                'osm_id' => '1006',
                'name' => 'Kopi Nako',
                'latitude' => -6.9175,
                'longitude' => 107.6098,
                'address' => 'Jl. Braga No. 58, Bandung',
                'city' => 'Bandung',
                'kategori' => 'Coffee Shop',
                'rating' => 4.1,
                'harga' => 'Rp 15.000 - Rp 30.000',
                'slug' => 'kopi-nako',
            ],
            [
                'osm_id' => '1007',
                'name' => 'Kopi Tuku',
                'latitude' => -7.2627,
                'longitude' => 112.7398,
                'address' => 'Jl. Tunjungan No. 1, Surabaya',
                'city' => 'Surabaya',
                'kategori' => 'Coffee Shop',
                'rating' => 4.0,
                'harga' => 'Rp 18.000 - Rp 35.000',
                'slug' => 'kopi-tuku',
            ],
            [
                'osm_id' => '1008',
                'name' => 'Warunk Upnormal',
                'latitude' => -8.6833,
                'longitude' => 115.1617,
                'address' => 'Jl. Kayu Aya No. 56, Seminyak, Bali',
                'city' => 'Bali',
                'kategori' => 'Coffee Shop',
                'rating' => 4.6,
                'harga' => 'Rp 25.000 - Rp 50.000',
                'slug' => 'warunk-upnormal',
            ],
        ];

        foreach ($cafes as $cafe) {
            Cafe::updateOrCreate(['osm_id' => $cafe['osm_id']], $cafe);
        }
    }
}