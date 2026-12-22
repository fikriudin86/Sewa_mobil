<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $mpv = Category::where('name', 'MPV')->firstOrFail();
        $cityCar = Category::where('name', 'City Car')->firstOrFail();
        $suv = Category::where('name', 'SUV')->firstOrFail();

        $cars = [
            [
                'category_id' => $mpv->id,
                'name' => 'Toyota Avanza',
                'plate_number' => 'D 1420 AVD',
                'transmission' => 'automatic',
                'seats' => 7,
                'price_per_day' => 400000,
                'image' => null,
                'description' => 'Mobil keluarga nyaman untuk perjalanan harian dan liburan.',
                'status' => 'available',
            ],
            [
                'category_id' => $cityCar->id,
                'name' => 'Honda Brio',
                'plate_number' => 'D 1631 BRI',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 300000,
                'image' => null,
                'description' => 'Mobil praktis untuk perjalanan dalam kota.',
                'status' => 'available',
            ],
            [
                'category_id' => $suv->id,
                'name' => 'Toyota Raize',
                'plate_number' => 'D 1782 RAZ',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 425000,
                'image' => null,
                'description' => 'SUV modern untuk berbagai kebutuhan perjalanan.',
                'status' => 'available',
            ],
            [
                'category_id' => $suv->id,
                'name' => 'Daihatsu Terios',
                'plate_number' => 'D 1943 TER',
                'transmission' => 'manual',
                'seats' => 7,
                'price_per_day' => 450000,
                'image' => null,
                'description' => 'SUV keluarga dengan kapasitas tujuh penumpang.',
                'status' => 'available',
            ],
            [
                'category_id' => $mpv->id,
                'name' => 'Suzuki Ertiga',
                'plate_number' => 'D 2074 ERT',
                'transmission' => 'manual',
                'seats' => 7,
                'price_per_day' => 375000,
                'image' => null,
                'description' => 'Mobil keluarga yang nyaman dan ekonomis.',
                'status' => 'maintenance',
            ],
            [
                'category_id' => $cityCar->id,
                'name' => 'Toyota Agya',
                'plate_number' => 'D 2315 AGY',
                'transmission' => 'automatic',
                'seats' => 5,
                'price_per_day' => 285000,
                'image' => null,
                'description' => 'Mobil kompak untuk aktivitas sehari-hari.',
                'status' => 'available',
            ],
        ];

        foreach ($cars as $car) {
            Car::firstOrCreate(
                ['plate_number' => $car['plate_number']],
                $car
            );
        }
    }
}