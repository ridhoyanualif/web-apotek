<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Obat Bebas',
                'photo' => 'Obat-Bebas.png'
            ],
            [
                'name' => 'Obat Bebas Terbatas',
                'photo' => 'Obat-Bebas-Terbatas.png'
            ],
            [
                'name' => 'Obat Keras',
                'photo' => 'Obat-Keras.png'
            ],
            [
                'name' => 'Obat Jamu',
                'photo' => 'Obat-Jamu.png'
            ],
        ];

        Storage::disk('public')->makeDirectory('photos/categories');

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'name' => $category['name'],
                'photo' => $category['photo'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $sampleImage = database_path('seeders/category_images/' . $category['photo']);
            $destination = 'photos/categories/' . $category['photo'];

            if (File::exists($sampleImage)) {
                Storage::disk('public')->put(
                    $destination,
                    File::get($sampleImage)
                );
            }
        }
    }
}
