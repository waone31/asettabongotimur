<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Attribute;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            // Kondisi
            ['type' => 'kondisi', 'value' => 'Baik'],
            ['type' => 'kondisi', 'value' => 'Rusak Ringan'],
            ['type' => 'kondisi', 'value' => 'Rusak Berat'],

            // Satuan
            ['type' => 'satuan', 'value' => 'Unit'],
            ['type' => 'satuan', 'value' => 'Buah'],
            ['type' => 'satuan', 'value' => 'Set'],
            ['type' => 'satuan', 'value' => 'Meter'],
            ['type' => 'satuan', 'value' => 'Lembar'],

            // Sumber Pembiayaan
            ['type' => 'sumber_pembiayaan', 'value' => 'Dana Desa'],
            ['type' => 'sumber_pembiayaan', 'value' => 'Alokasi Dana Desa'],
            ['type' => 'sumber_pembiayaan', 'value' => 'Hibah'],
            ['type' => 'sumber_pembiayaan', 'value' => 'Swadaya Masyarakat'],
        ];

        foreach ($attributes as $attribute) {
            Attribute::updateOrInsert($attribute);
        }
    }
}