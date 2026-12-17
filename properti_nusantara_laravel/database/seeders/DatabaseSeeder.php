<?php

namespace Database\Seeders;

use App\Domain\Property\PropertyCode;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Inquiry;
use App\Models\Location;
use App\Models\Property;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@properti.test'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@properti.test'],
            [
                'name' => 'Pengguna Demo',
                'password' => bcrypt('password'),
                'role' => 'user',
                'phone' => '081298765432',
            ]
        );

        $agent2 = User::firstOrCreate(
            ['email' => 'agen@properti.test'],
            [
                'name' => 'Budi Santoso',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '081355551234',
            ]
        );

        $house = Category::firstOrCreate(['name' => 'Rumah'], ['description' => 'Hunian keluarga nyaman dan strategis']);
        $villa = Category::firstOrCreate(['name' => 'Villa'], ['description' => 'Properti villa asri dan privat']);
        $apartment = Category::firstOrCreate(['name' => 'Apartemen'], ['description' => 'Hunian vertikal modern di pusat kota']);
        $shophouse = Category::firstOrCreate(['name' => 'Ruko'], ['description' => 'Rumah toko untuk usaha dan kantor']);

        $bandar = Location::firstOrCreate(['city' => 'Bandar Lampung', 'province' => 'Lampung'], ['address' => 'Jl. Jend. Sudirman, Pusat Kota']);
        $metro = Location::firstOrCreate(['city' => 'Metro', 'province' => 'Lampung'], ['address' => 'Kawasan Metro Pusat']);
        $jakarta = Location::firstOrCreate(['city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta'], ['address' => 'Kemang Raya']);
        $bandung = Location::firstOrCreate(['city' => 'Bandung', 'province' => 'Jawa Barat'], ['address' => 'Dago Atas']);

        $seedProperties = [
            [
                'title' => 'Rumah Minimalis Modern',
                'price' => 850000000,
                'type' => 'dijual',
                'status' => 'tersedia',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 120,
                'category' => $house,
                'location' => $bandar,
                'agent' => $admin,
                'description' => 'Rumah minimalis dua lantai dengan pencahayaan alami, carport 2 mobil, dan akses mudah ke pusat perbelanjaan serta sekolah.',
            ],
            [
                'title' => 'Villa Asri Dekat Kota',
                'price' => 1250000000,
                'type' => 'dijual',
                'status' => 'tersedia',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area' => 240,
                'category' => $villa,
                'location' => $metro,
                'agent' => $admin,
                'description' => 'Villa asri dengan halaman luas, taman hijau, dan udara sejuk yang cocok untuk hunian keluarga maupun investasi jangka panjang.',
            ],
            [
                'title' => 'Rumah Keluarga Nyaman',
                'price' => 4500000,
                'type' => 'disewa',
                'status' => 'tersedia',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area' => 110,
                'category' => $house,
                'location' => $bandar,
                'agent' => $agent2,
                'description' => 'Rumah siap huni untuk sewa bulanan atau tahunan di kawasan tenang, dekat fasilitas kesehatan dan akses transportasi utama.',
            ],
            [
                'title' => 'Apartemen Skyview Kemang',
                'price' => 1450000000,
                'type' => 'dijual',
                'status' => 'tersedia',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 78,
                'category' => $apartment,
                'location' => $jakarta,
                'agent' => $agent2,
                'description' => 'Unit apartemen premium full furnished dengan kolam renang, pusat kebugaran, keamanan 24 jam, dan pemandangan kota.',
            ],
            [
                'title' => 'Villa Panorama Dago',
                'price' => 2100000000,
                'type' => 'dijual',
                'status' => 'tersedia',
                'bedrooms' => 5,
                'bathrooms' => 4,
                'area' => 320,
                'category' => $villa,
                'location' => $bandung,
                'agent' => $admin,
                'description' => 'Villa eksklusif di perbukitan Dago dengan balkon pemandangan lembah, ruang keluarga luas, dan garasi tertutup.',
            ],
            [
                'title' => 'Ruko Strategis Sudirman',
                'price' => 9500000,
                'type' => 'disewa',
                'status' => 'tersedia',
                'bedrooms' => 2,
                'bathrooms' => 2,
                'area' => 160,
                'category' => $shophouse,
                'location' => $bandar,
                'agent' => $agent2,
                'description' => 'Ruko 3 lantai di jalan protokol dengan area parkir luas, sangat ideal untuk kantor, klinik, atau usaha ritel.',
            ],
        ];

        $createdProperties = [];
        foreach ($seedProperties as $item) {
            $property = Property::firstOrCreate(
                ['title' => $item['title']],
                [
                    'code' => PropertyCode::generate('PRP'),
                    'slug' => Str::slug($item['title']),
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'type' => $item['type'],
                    'status' => $item['status'],
                    'bedrooms' => $item['bedrooms'],
                    'bathrooms' => $item['bathrooms'],
                    'area' => $item['area'],
                    'category_id' => $item['category']->id,
                    'location_id' => $item['location']->id,
                    'agent_id' => $item['agent']->id,
                ]
            );

            if (empty($property->code)) {
                $property->update(['code' => PropertyCode::generate('PRP')]);
            }

            $createdProperties[] = $property;
        }

        if (!empty($createdProperties[0])) {
            Favorite::firstOrCreate([
                'user_id' => $user->id,
                'property_id' => $createdProperties[0]->id,
            ]);

            Inquiry::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'property_id' => $createdProperties[0]->id,
                ],
                [
                    'visit_date' => now()->addDays(3)->toDateString(),
                    'message' => 'Mohon info jadwal survei pagi hari.',
                    'status' => 'menunggu',
                ]
            );

            Transaction::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'property_id' => $createdProperties[0]->id,
                ],
                [
                    'transaction_code' => PropertyCode::generate('TRX'),
                    'amount' => 25000000,
                    'transaction_date' => now()->toDateString(),
                    'status' => 'proses',
                    'notes' => 'Booking fee unit rumah minimalis.',
                ]
            );
        }
    }
}
