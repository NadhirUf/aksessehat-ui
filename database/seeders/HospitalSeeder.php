<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $hospitals = [
            [
                'name' => 'RS Contoh Sentosa',
                'address' => 'Jl. Contoh No. 1',
                'city' => 'Surakarta',
                'latitude' => -7.5755000,
                'longitude' => 110.8243000,
                'phone' => '0271-000001',
                'facilities' => [
                    'Jalur landai (ramp)' => true,
                    'Toilet ramah disabilitas' => true,
                    'Juru bahasa isyarat tersedia' => true,
                    'Loket prioritas' => true,
                ],
            ],
            [
                'name' => 'RS Contoh Harapan',
                'address' => 'Jl. Contoh No. 2',
                'city' => 'Semarang',
                'latitude' => -6.9667000,
                'longitude' => 110.4167000,
                'phone' => '024-000002',
                'facilities' => [
                    'Jalur landai (ramp)' => true,
                    'Lift dengan petunjuk suara' => true,
                    'Papan petunjuk huruf timbul (braille)' => false,
                    'Juru bahasa isyarat tersedia' => false,
                ],
            ],
            [
                'name' => 'RS Contoh Medika',
                'address' => 'Jl. Contoh No. 3',
                'city' => 'Yogyakarta',
                'latitude' => -7.7956000,
                'longitude' => 110.3695000,
                'phone' => '0274-000003',
                'facilities' => [
                    'Toilet ramah disabilitas' => true,
                    'Loket prioritas' => true,
                    'Papan petunjuk huruf timbul (braille)' => true,
                ],
            ],
        ];

        foreach ($hospitals as $data) {
            $facilities = $data['facilities'];
            unset($data['facilities']);

            $hospital = Hospital::updateOrCreate(['name' => $data['name']], $data);

            foreach ($facilities as $name => $available) {
                $hospital->facilities()->updateOrCreate(
                    ['name' => $name],
                    ['is_available' => $available]
                );
            }
        }
    }
}