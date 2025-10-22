<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpecialitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $specialities = [
            'Cardiología',
            'Dermatología',
            'Neurología',
            'Pediatría',
            'Psiquiatría',
            'Ginecología',
            'Oncología',
            'Endocrinología',
            'Oftalmología',
            'Ortopedia'
        ];
        
        foreach ($specialities as $speciality) {
            \App\Models\Speciality::create(['name' => $speciality]);
        }
    }
}
